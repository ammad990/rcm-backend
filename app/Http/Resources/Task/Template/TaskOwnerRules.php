<?php

namespace App\Http\Resources\Task\Template;

use Illuminate\Http\Resources\Json\JsonResource;

class TaskOwnerRules extends JsonResource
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
            'id' => $this->task_owner_rule_id,
            'name' => $this->task_owner_rule_name,
            'current_rule' => $this->task_owner_rule_current_rule,
            'awaiting_implementation' => json_decode($this->task_owner_rule_awaiting_implementation),
            'editor_id' => $this->task_owner_rule_editor_id,
            'required' => $this->task_owner_rule_required,
            'owner_type' => $this->task_owner_rule_owner_type, 
            'owner_id' => $this->task_owner_rule_owner_id,
            'report' => $this->task_owner_rule_report_id ? [
                'id' => $this->task_owner_rule_report_id,
                'name' => $this->report_name,
                'site' => $this->report_site,
            ] : null,
        ];
    }
}
