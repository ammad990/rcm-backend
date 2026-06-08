<?php

namespace App\Http\Requests\User;

use App\Models\Company;
use App\Models\Role;
use App\Models\FacilityUser;
use App\Models\Facility;
use App\Models\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Rules\CompanyRoleRule;
use Gate;

class UserUpdateRequest extends FormRequest
{
    /**
     * @var
     */
    private $role;

    /**
     * UserUpdateRequest constructor.
     */
    public function __construct()
    {
        $this->staffRoleId = App('App\ARP\Role\Repositories\RoleRepository')->getBy('name', Role::ROLE_STAFF)->id;
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $response = Gate::inspect('update', $this->user);
        if (!$response->allowed()) {
            throw new HttpResponseException(response()->json(['message' => $response->message()], $response->code()));
        }
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string|min:10',
            'role_id' => ['required', 'integer', 'exists:roles,id'],
            'email_notifications' => 'required|boolean',
            'create_user_relations_confirmed' => 'nullable|boolean'
        ];

        $this->role = isset(request()->role_id) && !empty(request()->role_id) ? Role::find($this->role_id) : null;

        /*
        From AW-1969 We don't need to check for the company when we update
        if($this->role && $this->role->positions->isNotEmpty() && $this->positions){
            $rules['positions'] = 'required|array';
            $rules['positions.*.position_id'] = 'distinct|integer|exists:company_role_position,position_id,role_id,'.$this->role->id.',company_id,'.$this->user->company->id;
            $rules['positions.*.facilities'] = 'array';
            $rules['positions.*.facilities.*'] = 'integer|exists:facilities,id,enabled,1,company_id,'.$this->user->company->id;
        }
        */

        return $rules;
    }

//    /**
//     * Prepare the data for validation.
//     *
//     * @return void
//     */
//    protected function prepareForValidation()
//    {
//        $this->merge([
//            'phone' =>  preg_replace("/[^0-9]/", "", $this->phone),
//        ]);
//    }

    /**
     * @param $validator
     */
    public function withValidator($validator)
    {
        $assignFacility = $this->isFacilitiesAlreadyHasPosition($validator);
        $this->isPositionsAssignedWithAnyFacility($validator, $assignFacility);
    }

    private function userExistInSameCompany($validator)
    {
        $authUser = Auth()->user();

        $existUser = User::withTrashed()
            ->where('email', $this->email)
            ->where('id', '!=', $this->user->id)
            ->with('child_users.company', 'parent_users.child_users.company')
            ->first();

        //if email is parent email
        $searchUser = array_search($existUser->id, $this->user->parent_users->pluck('id')->toArray()) == false
            ? null
            : array_search($existUser->id, $this->user->parent_users->pluck('id')->toArray());

        if ($existUser && array_key_exists($searchUser, $this->user->parent_users->pluck('id')->toArray())) {
            $existUser     = null;
        }

        if ($existUser) {
            //if user already exist and have the same company id
            if ($existUser->company_id == $authUser->company_id) {
                return $validator->after(function ($validator) {
                    $validator->errors()->add('email', __('validation.user_exist_in_company'));
                });
            }

            //if user exist  is parent and one of the children already belongs to this company
            if ($existUser->child_users->count()) {
                $childUsersCompanyIds = $existUser->child_users->pluck('company_id')->toArray();
                $search = array_search($authUser->company_id, $childUsersCompanyIds) == false ? null : array_search($authUser->company_id, $childUsersCompanyIds);
                if(array_key_exists($search, $childUsersCompanyIds)) {
                    return $validator->after(function ($validator) {
                        $validator->errors()->add('email', __('validation.user_exist_in_company'));
                    });
                }
            }
        }
    }

    /**
     * @param $validator
     * @return bool
     */
    private function isFacilitiesAlreadyHasPosition($validator)
    {
        $assignFacility = false;
        if($this->role && $this->role->positions->isNotEmpty() && $this->positions) {
            foreach ($this->positions as $p_key => $positionData){
                if(Arr::has($positionData,'facilities') && count($positionData['facilities'])){
                    $assignFacility = true;
                    $position = $this->user->company->companyPositions()->firstWhere(['position_id' => $positionData['position_id']]);
                    if($position->one_per_facility){
                        foreach ($positionData['facilities'] as $f_key => $facility) {
                            $usersWithPositionInFacility = FacilityUser::where(['position_id' => $position->id, 'facility_id' => $facility])->get();
                            if($usersWithPositionInFacility->isNotEmpty() && $usersWithPositionInFacility->where('user_id', $this->user->id)->isEmpty()){
                                $validator->after(function ($validator) use($p_key, $f_key, $usersWithPositionInFacility, $facility, $position) {
                                    $facility = Facility::find($usersWithPositionInFacility->first()->facility_id);
                                    $user = User::find($usersWithPositionInFacility->first()->user_id);
                                    $validator->errors()->add(
                                        'positions.'.$p_key.'.facilities.'.$f_key, __('validation.facility_already_has_position',
                                        ['facility' => $facility->name,
                                            'user' =>  $user->first_name.' '.$user->last_name,
                                            'position_name' => $position->name
                                        ]));
                                });
                            }
                        }
                    }
                }
            }
        }
        return $assignFacility;
    }

    /**
     * @param $validator
     * @param $assignFacility
     */
    private function isPositionsAssignedWithAnyFacility($validator, $assignFacility)
    {
        if(!$assignFacility && $this->staffRoleId == $this->role_id){
            $validator->after(function ($validator) {
                $validator->errors()->add('positions.*', __('validation.position_must_be_associated_with_facility'));
            });
        }
    }
}
