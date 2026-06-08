<?php

namespace App\Http\Requests\Task;

use App\Models\User;
use App\Models\Resident;

use Auth;
use Illuminate\Foundation\Http\FormRequest;

class TaskStoreRequest extends FormRequest
{
    protected $userFacilities;
    protected $ownerFacilities;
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
        $rules = [
            'resident_id' => 'exists:residents,id',
            'balance_id' => 'exists:balances,id',
            'facility_id' => 'required|string',
            'company_id' => 'required|string',
            'name' => 'required|string',
            'description' => 'nullable|string',
            'due_date' => 'required|date|after_or_equal:today',
        ];

        return $rules;
    }

    protected function prepareForValidation()
    {
        $input = $this->all();

        if (!isset($input['facility_id'])) {
            $this->merge(['facility_id' => '-1']);
        }
        if (!isset($input['company_id'])) {
            $this->merge(['company_id' => '-1']);
        }
    }

    /**
     * @param $validator
     */
    public function withValidator($validator)
    {
        $authUser = Auth::user();
        $resident = Resident::where('id',$this->resident_id)->get()->first();
        $owner = User::where('id',$this->owner_id)->get()->first();
        $this->userFacilities = Auth::user()->facilities()->get()->pluck('id')->toArray();
        $this->ownerFacilities = $owner ? $owner->facilities()->get()->pluck('id')->toArray() : [];
        if(!$resident) {
            $resident = new Resident();
            $resident->facility_id = -1;
            $this->userFacilities[] = $this->ownerFacilities[] = $this->checkNoFacility($resident);
        }
        if($resident){
            $this->isUserAndResidentBelongToOneFacility($validator, $authUser, $resident);
            $this->balance_id ? $this->isBalanceBelongToResident($validator, $resident) : null;
        }
        if($owner){
            $this->isUserAndOwnerBelongToOneCompany($validator, $authUser, $owner);
            $this->isUserAndOwnerBelongToOneFacility($validator, $authUser, $owner, $resident);
            if ($resident) {
                $this->isResidentAndOwnerBelongToOneFacility($validator, $owner, $resident);
            }
        }
    }

    /**
     * @param $validator
     * @param $authUser
     * @param $facilityIds
     * @param $resident
     */
    private function isUserAndResidentBelongToOneFacility($validator, $authUser, $resident)
    {
        if(!$authUser->isAdmin() && $authUser->isStaff()) {
            if(!in_array($resident->facility_id, $this->userFacilities)){
                $validator->after(function ($validator) {
                    $validator->errors()->add('resident_id', __('validation.resident_belong_other_facility'));
                });
            }
        }
    }

    /**
     * @param $validator
     * @param $owner
     * @param $resident
     */
    private function isResidentAndOwnerBelongToOneFacility($validator, $owner, $resident)
    {
        if(!$owner->isAdmin() && $owner->isStaff()) {
            if(!in_array($resident->facility_id, $this->userFacilities)){
                $validator->after(function ($validator) {
                    $validator->errors()->add('resident_id', __('validation.task_resident_and_owner_belong_different_facility'));
                });
            }
        }
    }

    /**
     * @param $validator
     * @param $resident
     */
    private function isBalanceBelongToResident($validator, $resident)
    {
        $residentBalances = $resident->balances()->pluck('id')->toArray();
        if(!in_array($this->balance_id, $residentBalances)){
            $validator->after(function ($validator) {
                $validator->errors()->add('balance_id', __('validation.balance_belong_other_resident'));
            });
        }
    }

    /**
     * @param $validator
     * @param $authUser
     * @param $owner
     */
    private function isUserAndOwnerBelongToOneCompany($validator, $authUser, $owner)
    {
        if($owner->company_id != $authUser->company_id){
            $validator->after(function ($validator) {
                $validator->errors()->add('owner_id', __('validation.owner_belong_other_company'));
            });
        }
    }

    /**
     * @param $validator
     * @param $authUser
     * @param $owner
     * @param $facilityIds
     */
    private function isUserAndOwnerBelongToOneFacility($validator, $authUser, $owner, $resident)
    {
        if(!count(array_intersect($this->userFacilities, $this->ownerFacilities)) && !$owner->isAdmin() && !$authUser->isAdmin()){
            $validator->after(function ($validator) {
                $validator->errors()->add('owner_id', __('validation.owner_belong_other_facility'));
            });
        }
    }
    /**
     * @param $resident
     * For No facility types
     * Facility_id set to -1 in tasks table
     */
    private function checkNoFacility($resident) {
        if($resident->facility_id < 0) {
             return App('App\ARP\Task\Services\TaskService')->getNoFacility();
        }
    }
}
