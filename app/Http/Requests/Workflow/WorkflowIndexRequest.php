<?php

namespace App\Http\Requests\Workflow;

use App\Http\Resources\Task\Task;
use App\Models\Facility;
use App\Models\TaskStatuses;
use Auth;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WorkflowIndexRequest extends FormRequest
{
    /**
     * TaskIndexRequest constructor.
     */
    public function __construct()
    {
        $codes = auth()->check() ? App('App\ARP\Task\Services\TaskStatusesService')->getStatuses()->pluck('status.code')->toArray() : [];
        $codes[] = TaskStatuses::STATUS_DELETED['id'] ?? "-1";
        $codes[] = TaskStatuses::STATUS_NOT_YET_TRIGGERED['id'] ?? "-2";
        $this->taskStatusesCode = $codes;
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
            'page' => 'numeric',
            'per_page' => 'numeric',
            'workflow_name' => 'string',
            'resident' => 'string',
            'tasks.*.order'  => 'integer',
            'tasks.*.statuses'  => 'array',
            'tasks.*.statuses.*'  => ['integer',  Rule::in($this->taskStatusesCode)],
            'statuses' => 'array',
            'statuses.*' => ['integer',  Rule::in($this->taskStatusesCode)],
            'resident_id' => 'integer',
            'facilities.*' => 'integer|exists:facilities,id',
            'assigned_me' => 'boolean',
        ];
    }

//    /**
//     * Prepare the data for validation.
//     *
//     * @return void
//     */
//    protected function prepareForValidation()
//    {
//        if($this->tasks){
//            $tasks = $this->tasks;
//            foreach ($this->tasks as $key => $task){
//                foreach($task['statuses'] as $key2 => $status){
//                    $tasks[$key]['statuses'][$key2] = ucfirst($status);
//                }
//            }
//            $this->merge([
//                'tasks' => $tasks,
//            ]);
//        }
//    }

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
