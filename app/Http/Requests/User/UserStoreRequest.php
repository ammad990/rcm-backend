<?php

namespace App\Http\Requests\User;

use App\Models\CompanyRolePosition;
use App\Models\Role;
use App\Models\FacilityUser;
use App\Models\Facility;
use App\Models\User;
use App\Models\Company;

use App\Rules\UserEmailValidator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Rules\CompanyRoleRule;
use Gate;
use Illuminate\Support\Facades\Auth;

class UserStoreRequest extends FormRequest
{

    /**
     * @var
     */
    private $role;

    /**
     * UserStoreRequest constructor.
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
        $response = Gate::inspect('create', User::class);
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
            'email' => ['required','email', new UserEmailValidator],
            'phone' => 'required|string|min:10',
            'password' => 'required|string|min:6|confirmed',
            'email_notifications' => 'required|boolean',
            'role_id' => ['required', 'integer', 'exists:roles,id', new CompanyRoleRule],
            'create_user_relations_confirmed' => 'nullable|boolean'
        ];

        $this->role = isset(request()->role_id) && !empty(request()->role_id) ? Role::find($this->role_id) : null;

        if ($this->role && $this->role->positions->isNotEmpty() && $this->positions) {

            $validFacilityIds = Facility::where('company_id', auth()->user()->company_id)->where('enabled', 1)->pluck('id')->toArray();
            $validPositionIds = CompanyRolePosition::where('role_id', $this->role->id)->where('company_id', auth()->user()->company_id)->pluck('position_id')->toArray();


            $rules['positions'] = 'required|array';
            $rules['positions.*.position_id'] = ['distinct', 'integer', function ($attribute, $value, $fail) use ($validPositionIds) {
                if (!in_array($value, $validPositionIds)) {
                    $fail("The selected $attribute is invalid");
                }
            }];
            $rules['positions.*.facilities'] = 'array';
            $rules['positions.*.facilities.*'] = ['integer', function ($attribute, $value, $fail) use ($validFacilityIds) {
                if (!in_array($value, $validFacilityIds)) {
                    $fail("The selected $attribute is invalid");
                }
            }];
        }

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
//            'phone' =>  preg_replace("/[^A-Za-z0-9()-+_]/", "", $this->phone),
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

    /**
     * @param $validator
     */
    private function userExistInSameCompany($validator): void
    {
        $authUser = Auth()->user();
        $existUser = User::where('email', $this->email)->with('child_users.company', 'parent_users.child_users.company')->first();

        //if user already exist and have the same company id
        if ($existUser && $existUser->company_id == $authUser->company_id) {
            $validator->after(function ($validator) {
                $validator->errors()->add('email', __('validation.user_exist_in_company'));
            });
        }

        //if user exist  is parent and one of the children already belongs to this company
        if ($existUser && $existUser->child_users->count()) {
            $childUsersCompanyIds = $existUser->child_users->pluck('company_id')->toArray();
            $search = array_search($authUser->company_id, $childUsersCompanyIds) == false ? null : array_search($authUser->company_id, $childUsersCompanyIds);
            if (array_key_exists($search, $childUsersCompanyIds)) {
                $validator->after(function ($validator) {
                    $validator->errors()->add('email', __('validation.user_exist_in_company'));
                });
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
        if ($this->role && $this->role->positions->isNotEmpty() && $this->positions) {
            foreach ($this->positions as $p_key => $positionData) {
                if (Arr::has($positionData, 'facilities') && count($positionData['facilities'])) {
                    $assignFacility = true;
                    $position = Auth::user()->company->companyPositions()->firstWhere(['position_id' => $positionData['position_id']]);
                    if ($position->one_per_facility) {
                        foreach ($positionData['facilities'] as $f_key => $facility) {
                            $usersWithPositionInFacility = FacilityUser::where(['position_id' => $position->id, 'facility_id' => $facility])->get();
                            if ($usersWithPositionInFacility->isNotEmpty()) {
                                $validator->after(function ($validator) use ($p_key, $f_key, $usersWithPositionInFacility, $facility, $position) {
                                    $facility = Facility::find($usersWithPositionInFacility->first()->facility_id);
                                    $user = User::find($usersWithPositionInFacility->first()->user_id);
                                    $validator->errors()->add(
                                        'positions.' . $p_key . '.facilities.' . $f_key, __('validation.facility_already_has_position',
                                        ['facility' => $facility->name,
                                            'user' => $user->first_name . ' ' . $user->last_name,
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
     * @return void
     */
    private function isPositionsAssignedWithAnyFacility($validator, $assignFacility)
    {

        if (!$assignFacility && $this->staffRoleId == $this->role_id) {
            $validator->after(function ($validator) {
                $validator->errors()->add('positions.*', __('validation.position_must_be_associated_with_facility'));
            });
        }
    }

}
