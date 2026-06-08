<?php

namespace App\Http\Resources\Workflow\Template;

use App\Http\Resources\Task\Template\TaskTemplates as TaskTemplatesResource;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Workflow\WorkflowSettings as WorkflowSettingsResource;
use App\Models\TaskTemplate;
use App\Models\WorkflowSettings;
use App\Models\WorkflowTemplateClones;
class WorkflowTemplate extends JsonResource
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
            'copy_count' => $this->getCopyData($this->id),
            'clone_id' => $this->getCloneData($this->id),
            'report' => $this->report ? [
                'id' => $this->report->id,
                'name' => $this->report->name,
                'site' => $this->report->site,
            ] : [],
            'workflowSettings' => $this->getWorkflowSettings(),
            'tasks_template' => $this->taskTemplates->count() ? TaskTemplatesResource::collection( $this->getTaskTemplates()) : [],
        ];
    }
    public function getTaskTemplates()
    {
        return TaskTemplate::where('workflow_template_id', $this->id)->orderBy('order')->get();
    }
    public function getWorkflowSettings() {
        if(isset($this->workflowSettings)) {
            $this->workflowSettings->workflow_type_text = WorkflowSettings::getWorkflowTypeDescription($this->workflowSettings->workflow_type);
            return $this->workflowSettings;
        }
        return null;
    }
    public function getCloneData($id) {
        $cloneId = null;
        $cloneTemplate = WorkflowTemplateClones::where('template_id', $id)->first();
        if($cloneTemplate) {
            $cloneId = $cloneTemplate->clone_id;
        }
        return $cloneId;
    }
    public function getCopyData($id) {
        return WorkflowTemplateClones::where('clone_id', $id)->count();
    }
}
