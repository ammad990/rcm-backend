<?php

namespace App\Http\Requests\Task\Template;

use App\Models\TaskOwnerRule;
use App\Models\TaskTemplate;
use App\Models\WorkflowTemplate;

use Illuminate\Foundation\Http\FormRequest;

class TaskOwnerRuleUpdateRequest extends FormRequest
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
            'name' => 'string|min:5',
            'new_rule' => 'string',
            'report_id' => 'integer|in:'.implode(',', (auth()->check() ? auth()->user()->company->reports->pluck('id')->toArray() : [])),
        ];
    }

    /**
     * @param $validator
     */
    public function withValidator($validator)
    {
        if($this->report_id ) {
            $this->isCanChangeReport($validator);
        }
    }

    /**
     * @param $validator
     */
    public function isCanChangeReport($validator)
    {
        $taskOwnerRule = TaskOwnerRule::find( $this->segment(3));
        $workflowTemplateIds = TaskTemplate::where('owner_rule_id', $this->segment(3))->pluck('workflow_template_id');
        $workflowTemplateReportIds = WorkflowTemplate::whereIn('id', $workflowTemplateIds)->pluck('report_id');
        if($taskOwnerRule->report_id && $taskOwnerRule->report_id != $this->report_id && $workflowTemplateReportIds->count()){
            $validator->after(function ($validator) {
                $validator->errors()->add('owner_id', __('validation.cant_change_report_of_task_owner_rule'));
            });
        }
    }
}
