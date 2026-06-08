<?php

namespace App\Http\Requests\Task;

use App\Models\User;
use App\Models\Facility;
use App\Models\Setting;
use App\Models\Task;
use App\Models\TaskStatuses;
use App\Models\UserPermission;

use Illuminate\Foundation\Http\FormRequest;
use Auth;

class TasksUpdateRequest extends FormRequest
{
    protected $taskStatusesName;

    /**
     * TaskIndexRequest constructor.
     */
    public function __construct()
    {
        $this->taskStatusesCode = auth()->check() ? App('App\ARP\Task\Services\TaskStatusesService')->getStatuses(['enabled' => TaskStatuses::STATUS_ENABLED])->pluck('status.code')->toArray() : [];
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
            'ids' => 'array',
            'ids.*' => 'integer|distinct|exists:tasks,id',
            'status' => 'integer|in:'.implode(',', $this->taskStatusesCode),
            'owner_id' => 'integer|exists:users,id,deleted_at,NULL,company_id,'.(!auth()->check() ? : auth()->user()->company_id),
            'apply_to_all_users' => 'boolean',
            'apply_to_all_tasks' => 'boolean',
            'note' => 'string',
            'filters' => 'array',
            'filters.owner' => 'string',
            'filters.resident' => 'string',
            'filters.detail' => 'string',
            'filters.task' => 'string',
            'filters.description' => 'string',
            'filters.workflow' => 'string',
            'filters.statuses' => 'array',
            'filters.statuses.*' => 'integer|in:'.implode(',', $this->taskStatusesCode),
            'filters.resident_id' => 'integer',
            'filters.facilities.*' => 'integer|exists:facilities,id',
            'filters.search' => 'string',
            'filters.inbox_sorting_id' => 'integer|exists:settings,id',
        ];
    }

    /**
     * @param $validator
     */
    public function withValidator($validator)
    {
        $user = Auth::user();

        $this->isTasksBelongToAuthUserCompany($validator, $user);
        //if exist the status field
        $this->isTryUpdateAllTasks($validator, $user);
        //if exist the owner_id field
        if($this->owner_id){
            $this->isAuthUserAndNewOwnerBelongToOneFacility($validator, $user);
        }

        if($this->has('filters') && is_array($this->filters)){
            if($this->has('filters.facilities')){
                $facilities = json_decode($this->filters['facilities']) ?? null;
                if(json_last_error() == JSON_ERROR_NONE && $facilities && is_array($facilities)){
                    $this->checkFacilities($facilities, $validator, $user);
                }
            }
            if($this->has('filters.inbox_sorting_id')){
                $this->isValidSortingId($validator);
            }
        }
    }

    private function checkFacilities(array $facilities, $validator, $user)
    {
        if($user->isAdmin()){
            $this->isUserAndFacilityBelongToOneCompany($facilities, $validator, $user);
        }elseif($user->isStaff()){
            $this->isUserBelongToThisFacility($facilities, $validator, $user);
        }
    }

    /**
     * @param $validator
     * @param $user
     */
    public function isTryUpdateAllTasks($validator, $user)
    {
        $taskService  = app('App\ARP\Task\Services\TaskService');
        $updatePermissions = $taskService->userCanEditTask($validator, null, true);
        if($updatePermissions == UserPermission::EDIT_CREATED_USER_TASKS && $this->apply_to_all_users)
        {
            $validator->after(function ($validator) {
                $validator->errors()->add('apply_to_all_users', __('validation.do_not_have_permissions'));
            });
        }
    }

    /**
     * @param $validator
     * @param $user
     */
    public function isTasksBelongToAuthUserCompany($validator, $user)
    {
        if(($this->has('ids') && count($this->ids)) && (!$this->has('apply_to_all_tasks') || !$this->apply_to_all_tasks)) {
            foreach ($this->ids as $key => $id) {
                $resident = Task::find($id)->resident;
                if ($resident && $resident->company_id != $user->company_id) {
                    $validator->after(function ($validator) use ($key) {
                        $validator->errors()->add("ids[$key]", __('validation.do_not_have_permissions'));
                    });
                }
            }
        }
    }

    /**
     * @param $validator
     * @param $user
     */
    public function isAuthUserAndNewOwnerBelongToOneFacility($validator, $user)
    {
        $owner = User::find($this->owner_id);
        if(!$owner){
            $validator->after(function ($validator) {
                $validator->errors()->add('owner_id', __('validation.exists', ['attribute' => 'id']));
            });
        }elseif($owner->isStaff() && $user->isStaff() && !$user->facilities->intersect($owner->facilities)->count()){
            $validator->after(function ($validator) {
                $validator->errors()->add('owner_id', __('validation.owner_belong_other_facility'));
            });
        }
    }

    /**
     * @param $validator
     * @param $authUser
     */
    private function isUserAndFacilityBelongToOneCompany(array $facilities, $validator, $user)
    {
        foreach ($facilities as $key => $facilityId) {
            $facility = Facility::find($facilityId);
            if($facility && $user->company_id != $facility->company_id){
                $validator->after(function ($validator) use($key) {
                    $validator->errors()->add('filters.facility['.$key.']', __('validation.cant_get_of_other', ['get' => 'data', 'from' => 'company']));
                });
            }
        }
    }

    /**
     * @param $validator
     * @param $authUser
     */
    private function isUserBelongToThisFacility(array $facilities, $validator, $user)
    {
        $facilityIds = $user->facilities()->get()->pluck('id')->toArray();
        foreach ($facilities as $key => $facilityId) {
            if(!in_array($facilityId, $facilityIds)){
                $validator->after(function ($validator)  use($key) {
                    $validator->errors()->add('facility['.$key.']', __('validation.cant_get_of_other', ['get' => 'data', 'from' => 'facility']));
                });
            }
        }
    }

    /**
     * @param $validator
     */
    private function isValidSortingId($validator)
    {
        $settings = Setting::firstWhere([
            'category_name'=> Setting::CATEGORY_INBOX_SORTING,
            'company_id'=> Auth::user()->company_id,
            'id' => $this->input('filters.inbox_sorting_id')
        ]);

        if(!$settings){
            $validator->after(function ($validator) {
                $validator->errors()->add('filters.inbox_sorting_id', __('validation.exists', ['attribute' => 'id']));
            });
        }
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'status.in' => __('validation.status_not_exist_enabled'),
        ];
    }
}
