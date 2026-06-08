<?php

namespace App\Http\Resources\Workflow;

use Illuminate\Http\Resources\Json\JsonResource;

class WorkflowSettings extends JsonResource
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
            'id'=> $this->id,
            'workflow_type'=> $this->workflow_type ?? null,
            'workflow_type_text' => WorkflowSettings::getWorkflowTypeDescription($this->workflow_type),
            'trigger_type'=> $this->trigger_type ?? null,
            'attached_to'=> $this->attached_to,
            'bucket'=> $this->bucket ?? null,
            'settings'=> $this->settings ?? null,
            'rules'=> $this->rules ?? null,
            'details'=> $this->details ?? null,
            'report_code'=> $this->report_code ?? null,
            'workflow_template_id'=> $this->workflow_template_id ?? null
        ];
    }
}
