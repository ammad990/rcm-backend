<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Resources\Json\JsonResource;
use App\ARP\Workflow\Services\WorkflowService;

class ARPerIncompleteWorkflowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $type = isset($this->type) ? $this->type : null;
        $label = isset($this->label) ? $this->label : null;
        return [
            'name' => WorkflowService::getNameWithLabel($this->name, $label),
            'total' => floatval($this->total),
            'type' => $type,
            'associate' => $label,
            'workflow_name' => $this->name,
        ];
    }
}
