<?php

namespace App\Http\Requests\Task;

use App\Models\User;
use App\Models\Resident;
use App\Models\TaskStatuses;

use Auth;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class TaskUpdateRequest extends FormRequest
{
    protected $taskStatusesName;
    protected $userFacilities;
    protected $ownerFacilities;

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
        $response = Gate::inspect('update', $this->task);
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
            'owner_id' => 'exists:users,id,company_id,' . (!auth()->check() ?: auth()->user()->company_id),
            'due_date' => 'date|after_or_equal:today',
            'status' => ['integer', Rule::in($this->taskStatusesCode)],
            'note' => 'string',
        ];

        return $rules;
    }

    /**
     * @param $validator
     */
    public function withValidator($validator)
    {
        $authUser = Auth::user();
        $taskService  = app('App\ARP\Task\Services\TaskService');
        $taskService->userCanEditTask($validator, $this->owner_id ?? $this->route('task.owner_id'));
        $resident = Resident::find(request()->task->resident_id);
        $owner = User::find($this->owner_id);
        $this->userFacilities = Auth::user()->facilities()->get()->pluck('id')->toArray();
        $this->ownerFacilities = $owner ? $owner->facilities()->get()->pluck('id')->toArray() : [];
        if(!$resident) {
            $resident = new Resident();
            $resident->facility_id = -1;
            $this->userFacilities[] = $this->ownerFacilities[] = $this->checkNoFacility($resident);

        }
        $this->isUserAndResidentBelongToOneFacility($validator, $authUser, $resident);
        if ($owner) {
            $this->isUserAndOwnerBelongToOneFacility($validator, $authUser, $owner, $resident);
            if (($resident) && ($this->route('task.owner_id') != $owner->id)) {
                $this->isTaskAndOwnerBelongToOneFacility($validator, $owner, $resident);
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
        if (!$authUser->isAdmin() && $authUser->isStaff()) {
            if (!in_array($resident->facility_id, $this->userFacilities)) {
                $validator->after(function ($validator) {
                    $validator->errors()->add('owner_id', __('validation.task_and_user_belong_different_facility'));
                });
            }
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
        if (!count(array_intersect($this->userFacilities, $this->ownerFacilities)) && $owner->isStaff() && $authUser->isStaff()) {
            $validator->after(function ($validator) {
                $validator->errors()->add('owner_id', __('validation.owner_belong_other_facility'));
            });
        }
    }

    /**
     * @param $validator
     * @param $owner
     */
    private function isTaskAndOwnerBelongToOneFacility($validator, $owner, $resident)
    {
        if ($owner->isStaff() && !in_array($resident->facility_id, $this->ownerFacilities)) {
            $validator->after(function ($validator) {
                $validator->errors()->add('owner_id', __('validation.task_and_owner_belong_different_facility'));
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
