<?php

namespace App\Http\Requests\Workflow\Template;

use App\Models\Report;
use App\Models\WorkflowDevelopmentRule;

use Illuminate\Foundation\Http\FormRequest;

class WorkflowTemplateUpdateRulesRequest extends FormRequest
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
            'new_trigger' => 'string|min:5',
            'development_rule_ids' => 'array',
            'development_rule_ids.*' => 'integer|exists:workflow_development_rules,id,company_id,'. (!auth()->check() ? : auth()->user()->company_id),
            'report_id' => 'integer|in:'.implode(',', (auth()->check() ? auth()->user()->company->reports->pluck('id')->toArray() : [])),
        ];
    }

    /**
     * @param $validator
     */
    public function withValidator($validator)
    {
        if (!$this->allowResident) {
            $this->checkingAvailableBusinessRules($validator);
            $this->checkingAvailableDevelopmentRules($validator);
        }
    }

    private function checkingAvailableBusinessRules($validator)
    {
        if($this->report_id){
            $report = Report::find($this->report_id);
            if($report && !in_array($this->route()->workflowTemplate->attached_to, $report->attached_to)){
                $validator->after(function ($validator) use($report) {
                    $validator->errors()->add('report_id',
                        __('validation.workflow_template_rule_not_related', [
                            'wt_attached_to' => $this->route()->workflowTemplate->attached_to,
                            'report_attached_to'=> implode(', ', $report->attached_to),
                        ]));
                });
            }
        }
    }

    /**
     * @param $validator
     */
    private function checkingAvailableDevelopmentRules($validator)
    {
        if($this->development_rule_ids && is_array($this->development_rule_ids)){
            foreach ($this->development_rule_ids as $key => $id){
                $workflowDevelopmentRule = WorkflowDevelopmentRule::find($id);
                if($workflowDevelopmentRule && $this->route()->workflowTemplate->attached_to != $workflowDevelopmentRule->attached_to){
                    $validator->after(function ($validator) use($workflowDevelopmentRule) {
                        $validator->errors()->add('development_rule_ids', __('validation.conflict_attached_to', [
                                'wt_attached_to' => $this->route()->workflowTemplate->attached_to,
                                'dev_rule_attached_to'=> $workflowDevelopmentRule->attached_to
                            ]));
                    });
                }
            }
        }
    }
}
