<?php

namespace App\Http\Requests\User;

use App\Models\User;
use App\Models\Facility;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Http\Exceptions\HttpResponseException;
use Auth;
use Gate;

class UserIndexRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $response = Gate::inspect('viewAny', User::class);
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
        return [
            'facility_id' => ['integer',  Rule::exists('facilities', 'id')],
            'with_deleted' => 'boolean',
            'workflow_templates_editor' => 'boolean',
            'inbox_bulk_delete' => 'boolean',
            'all' => 'boolean',
        ];
    }

    /**
     * @param $validator
     */
    public function withValidator($validator)
    {
        $authUser = Auth::user();

        if($this->facility_id && $authUser->isAdmin()){
            $this->isUserAndFacilityBelongToOneCompany($validator, $authUser);
        }
        elseif($this->facility_id && $authUser->isStaff()){
            $this->isUserBelongToThisFacility($validator, $authUser);
        }
    }

    /**
     * @param $validator
     * @param $authUser
     */
    private function isUserAndFacilityBelongToOneCompany($validator, $authUser)
    {
        $facility = Facility::find($this->facility_id);
        if($facility && $authUser->company_id != $facility->company_id){
            $validator->after(function ($validator) {
                $validator->errors()->add('facility_id',  __('validation.cant_get_of_other', ['get' => 'users', 'from' => 'company']));
            });
        }
    }

    /**
     * @param $validator
     * @param $authUser
     */
    private function isUserBelongToThisFacility($validator, $authUser)
    {
        $facilityIds = $authUser->facilities()->get()->pluck('id')->toArray();
        if(!in_array($this->facility_id, $facilityIds)){
            $validator->after(function ($validator) {
                $validator->errors()->add('facility_id', __('validation.cant_get_of_other', ['get' => 'users', 'from' => 'facility']));
            });
        }
    }
}
