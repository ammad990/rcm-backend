<?php

namespace App\Http\Requests\Task;

use App\Models\TaskStatuses;
use App\Models\Workflow;

use Illuminate\Foundation\Http\FormRequest;
use Auth;

class TasksUpdateByWorkflowsRequest extends FormRequest
{
    protected $taskStatusesCode;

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
            'ids' => 'required|array',
            'ids.*' => 'integer|distinct|exists:workflows,id',
            'status' => 'required|in:'.implode(',', $this->taskStatusesCode),
            'apply_to_all_users' => 'boolean',
            'note' => 'string',
        ];
    }

    /**
     * @param $validator
     */
    public function withValidator($validator)
    {
        $user = Auth::user();
        $this->isTryUpdateAllTasks($validator, $user);
        $this->isTasksBelongToAuthUserCompany($validator, $user);
    }

    /**
     * @param $validator
     * @param $user
     */
    public function isTryUpdateAllTasks($validator, $user)
    {
        if($user->isStaff() && $this->apply_to_all_users)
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
        foreach ($this->ids as $key => $id){
            if(Workflow::find($id)->resident->company_id != $user->company_id){
                $validator->after(function ($validator) use($key) {
                    $validator->errors()->add("ids[$key]", __('validation.do_not_have_permissions'));
                });
            }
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
