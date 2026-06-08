<?php

namespace App\Http\Requests\Workflow\Template;

use App\Models\Report;
use App\Models\TaskOwnerRule;
use App\Models\WorkflowTemplate;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Auth;

class WorkflowTemplateCreateRequest extends FormRequest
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
        $companyId = (!auth()->check() ? : auth()->user()->company_id);
        return [
            'name' => 'required|string',
            'attached_to' => 'required|string|in:'.implode(',', app('App\ARP\Workflow\Services\WorkflowTemplateService')->getListAttachedTo()),
            'color' => 'required|string|min:4|regex:/^(#\w+)[a-zA-Z0-9]/|regex:/^[a-zA-Z0-9#]+$/',
            'creator_id' => 'required|integer|exists:users,id,company_id,'.$companyId,
            'task_templates' => 'array',
            'task_templates.*.name' => 'required|string|min:1|max:500',
            'task_templates.*.description' => 'nullable|string',
            'task_templates.*.due_date' => 'required|integer|min:0',
            'task_templates.*.owner_rule_id' => 'required|integer|exists:task_owner_rules,id,company_id,'.$companyId,
            'task_templates.*.trigger_rule' => 'array',
            'task_templates.*.trigger_rule.*.type' => "required |in:default,days,status",
        ];
    }

    public function messages()
    {
        return [
            'task_templates.*.name.max' => 'The task name may not be greater than 500 characters',
            'task_templates.*.name.min' => 'The task name may not be less than 1 character',
            'task_templates.*.due_date.min' => 'The task due date may not be less than 0',
        ];
    }

    /**
     * @param $validator
     */
    public function withValidator($validator)
    {
        $this->checkingAvailableOwnerRule($validator);
    }

    /**
     * @param $validator
     */
    private function checkingAvailableOwnerRule($validator)
    {
        if($this->task_templates){
            foreach ($this->task_templates as $key => $taskTemplate){
                $taskOwnerRule = TaskOwnerRule::find($taskTemplate['owner_rule_id']);
                if($taskOwnerRule->report){
                    $report = Report::find($taskOwnerRule->report->id);
                    if($this->attached_to == WorkflowTemplate::ATTACHED_TO_RESIDENT &&
                        (!in_array($this->attached_to, $report->attached_to) ||
                            (in_array($this->attached_to, $report->attached_to) && count($report->attached_to) > 1)
                        )){
                        $validator->after(function ($validator) use($key, $taskTemplate) {
                            $validator->errors()->add('tasks.'.$key.'.owner_rule_id',
                                __('validation.possible_conflict_of_rules', [
                                    'tt_name' => $taskTemplate['name']
                                ]));
                        });
                    }
//                    if($this->attached_to == WorkflowTemplate::ATTACHED_TO_RESIDENT && !in_array($this->attached_to, $report->attached_to)){
//                        $validator->after(function ($validator) use($key, $taskTemplate, $report) {
//                            $validator->errors()->add('tasks.'.$key.'.owner_rule_id',
//                                __('validation.task_template_owner_rule_not_related', [
//                                    'wt' =>  $this->attached_to ? $this->attached_to : 'manual',
//                                    'tt'=> implode(', ', $report->attached_to),
//                                    'tt_name' => $taskTemplate['name']
//                                ]));
//                        });
//                    }
                }
            }
        }
    }
}
