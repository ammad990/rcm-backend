<?php

namespace App\Http\Requests\Report;

use App\Models\Facility;
use Auth;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReportTasksCompletedByPeriodRequest extends FormRequest
{
    private $rolesIdWhichHavePosition;

    protected $taskStatusesCode;

    /**
     * UserStoreRequest constructor.
     */
    public function __construct()
    {
        $this->rolesIdWhichHavePosition = App('App\ARP\Role\Services\RoleService')->getRolesWhichHavePosition()->pluck('name')->toArray();
        $this->taskStatusesCode = auth()->check() ? App('App\ARP\Task\Services\TaskStatusesService')->getStatuses()->pluck('status.code')->toArray() : [];
    }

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
            'facilities' => 'array',
            'facilities.*' => 'integer|exists:facilities,id',
            'roles' => 'array',
            'roles.*' => 'string|in:'.implode(',', $this->rolesIdWhichHavePosition),
            'period' => 'string|in:week,month',
            'statuses' => 'array',
            'statuses.*' => ['integer',  Rule::in($this->taskStatusesCode)],
            'file_extension' => 'in:xlsx,csv',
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
