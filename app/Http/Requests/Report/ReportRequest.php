<?php

namespace App\Http\Requests\Report;

use App\Models\Facility;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Auth;

class ReportRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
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
            'facilities.*' => ['integer'],
            'file_extension' => 'in:xlsx,csv',
            'date_from' => 'nullable|date_format:Y-m-d',
            'date_to' => 'nullable|date_format:Y-m-d',
        ];
    }

    /**
     * @param $validator
     */
    public function withValidator($validator)
    {
        $authUser = Auth::user();

        if($this->facilities && $authUser->isAdmin()){
            $this->isUserAndFacilityBelongToOneCompany($validator, $authUser);
        }
        elseif($this->facilities && $authUser->isStaff()){
            $this->isUserBelongToThisFacility($validator, $authUser);
        }
    }

    /**
     * @param $validator
     * @param $authUser
     */
    private function isUserAndFacilityBelongToOneCompany($validator, $authUser)
    {
        foreach ($this->facilities as $key => $facilityId) {
            $facility = Facility::find($facilityId);
            if($facility && $authUser->company_id != $facility->company_id){
                $validator->after(function ($validator) use($key) {
                    $validator->errors()->add('facility['.$key.']', __('validation.cant_get_of_other', ['get' => 'data', 'from' => 'company']));
                });
            }
        }
    }

    /**
     * @param $validator
     * @param $authUser
     */
    private function isUserBelongToThisFacility($validator, $authUser)
    {
        foreach ($this->facilities as $key => $facilityId) {
            $facilityIds = $authUser->facilities()->get()->pluck('id')->toArray();
            if(!in_array($facilityId, $facilityIds)){
                $validator->after(function ($validator)  use($key) {
                    $validator->errors()->add('facility['.$key.']', __('validation.cant_get_of_other', ['get' => 'data', 'from' => 'facility']));
                });
            }
        }
    }
}
