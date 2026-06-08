<?php

namespace App\Http\Requests\Workflow\Template;

use App\Models\Event;
use App\Models\Import;
use App\Models\WorkflowTemplate;
use App\Models\TaskOwnerRule;
use App\Models\Report;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WorkflowTemplateUpdateRequest extends FormRequest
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
            'name' => ['required', 'string'],
            'state' => 'boolean',
            'attached_to' => 'required|string|in:'.implode(',', app('App\ARP\Workflow\Services\WorkflowTemplateService')->getListAttachedTo()),
            'color' => 'required|string|min:4|regex:/^(#\w+)[a-zA-Z0-9]/|regex:/^[a-zA-Z0-9#]+$/',
            'creator_id' => 'required|integer|exists:users,id,company_id,'.$companyId,
            'task_templates' => 'array',
            'task_templates.*.id' => 'integer|exists:task_templates,id,deleted_at,NULL,workflow_template_id,'.(!$this->route()->workflow_template ? : $this->route()->workflow_template->id),
            'task_templates.*.name' => 'required|string|min:1|max:500',
            'task_templates.*.description' => 'nullable|string',
            'task_templates.*.due_date' => 'required|integer|min:0',
            'task_templates.*.owner_rule_id' => 'required|integer|exists:task_owner_rules,id,company_id,'.$companyId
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
        $this->canChangeAttachedTo($validator);
        $this->checkingAvailableOwnerRule($validator);
        $this->checkImports($validator);
    }

    /**
     * @param $validator
     * @return void
     */
    private function checkImports($validator)
    {
        $workflowTemplate = $this->route()->workflow_template;
        $report = $workflowTemplate ? $workflowTemplate->report : null;

        $imports = Import::where('state', 0)
            ->whereNull('error')
            ->where('name', $report ? $report->report_name : null)
            ->where('company_id', auth()->user()->company_id)
            ->count();

        if ( $workflowTemplate
            && $this->has('state')
            && $workflowTemplate->state != $this->input('state')
            && $this->input('state') == WorkflowTemplate::STATE_ACTIVE
            && $imports > 0) {

            $validator->after(function ($validator){
                $validator->errors()->add('import',
                    __('validation.waiting_for_the_current_report_import_to_finish'));
            });
        }
    }

    /**
     * @param $validator
     */
    private function canChangeAttachedTo($validator)
    {
        if($this->attached_to && $this->attached_to != $this->route()->workflow_template->attached_to){
            $validator->after(function ($validator){
                $validator->errors()->add('attached_to',
                    __('validation.cant_change_attached_to_for_active_template'));
            });
        }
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
                    if($this->route()->workflow_template->attached_to == WorkflowTemplate::ATTACHED_TO_RESIDENT &&
                        (!in_array($this->route()->workflow_template->attached_to, $report->attached_to) ||
                            (in_array($this->route()->workflow_template->attached_to, $report->attached_to) && count($report->attached_to) > 1)
                        )){
                        $validator->after(function ($validator) use($key, $taskTemplate) {
                            $validator->errors()->add('tasks.'.$key.'.owner_rule_id',
                                __('validation.possible_conflict_of_rules', [
                                    'tt_name' => $taskTemplate['name']
                                ]));
                        });
                    }
                }

                if($this->route()->workflow_template->state && !$taskOwnerRule->rule){
                    $validator->after(function ($validator) use($key, $taskTemplate) {
                        $validator->errors()->add('tasks.'.$key.'.owner_rule_id',
                            __('validation.task_template_owner_rule_not_active', [
                                'tt_name' => $taskTemplate['name']
                            ]));
                    });
                }
            }
        }
    }
}
