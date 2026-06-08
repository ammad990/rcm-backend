<?php

namespace App\Http\Resources\Task\Template;

use Illuminate\Http\Resources\Json\JsonResource;

class TaskOwnerRule extends JsonResource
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
            'name' => $this->name,
            'current_rule' => $this->current_rule,
            'awaiting_implementation' => $this->awaiting_implementation,
            'editor_id' => $this->editor_id,
            'required' => $this->required,
            'owner_type' => $this->owner_type, 
            'owner_id' => $this->owner_id,
            'report' => $this->report_id ? [
                'id' => $this->report_id,
                'name' => $this->report->name,
                'site' => $this->report->report_site,
            ] : [],
        ];
    }
}
