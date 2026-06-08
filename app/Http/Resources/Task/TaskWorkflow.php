<?php

namespace App\Http\Resources\Task;

use App\Models\Task;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskWorkflow extends JsonResource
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
            "id" => $this->id,
            "name" => $this->name,
            "description" => $this->description,
            "tasks" => $this->tasks()->where(['state' => Task::STATE_ACTIVE])->count(),
            "workflow_template_id" => $this->workflow_template_id,
        ];
    }
}
