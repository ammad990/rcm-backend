<?php

namespace App\Http\Resources\Workflow\Template;

use Illuminate\Http\Resources\Json\JsonResource;

use App\Http\Resources\Task\Template\TaskTemplates as TaskTemplatesResource;
use App\Http\Resources\Workflow\WorkflowSettings as WorkflowSettingsResource;
use App\Models\Workflow;
use App\Models\WorkflowSettings;

class WorkflowTemplates extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'attached_to' => $this->attached_to,
            'creator_id' => $this->creator_id,
            'editor_id' => $this->editor_id,
            'color' => $this->color,
            'order' => $this->order,
            'required' => $this->required,
            'current_trigger' => $this->current_trigger,
            'awaiting_implementation' => $this->awaiting_implementation,
            'business_rules' => $this->business_rules,
            'development_rule_ids' => $this->development_rule_ids,
            'state' => $this->state,
            'workflow_type' => $this->workflow_type,
            'workflow_selection_type' => $this->workflow_selection_type,
            'counter' => $this->counter ?? 0,
            'copy_count' => $this->workflowclones ? count($this->workflowclones) : 0,
            'clone_id' => $this->clone_id ?? null,
            'report' => $this->report_id ? [
                'id' => $this->report_id,
                'name' => $this->report_name,
                'site' => $this->report_site,
            ] : [],
            'tasks_template' => TaskTemplatesResource::collection($this->taskTemplates),
            'workflowCounts' => $this->workflows_count,
            'workflowSettings' => $this->getWorkflowSettings()
         ];
    }

    public function getWorkflowSettings() {
        if(isset($this->workflowSettings)) {
            $this->workflowSettings->workflow_type_text = WorkflowSettings::getWorkflowTypeDescription($this->workflowSettings->workflow_type);
            return $this->workflowSettings;
        }
        return null;
    }
}
