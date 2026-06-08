<?php

namespace App\Http\Resources\Task;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\User;
use App\Http\Resources\User\User as UserResource;

class Task extends JsonResource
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
            "resident_id" => $this->resident_id,
            "balance_id" => $this->balance_id,
            "name" => $this->name,
            "description" => $this->description,
            "owner" => new UserResource( User::withTrashed()->find($this->owner_id)),
            "creator" => new UserResource( User::withTrashed()->find($this->user_id)),
            "due_date" => $this->due_date,
            "status" => $this->status,
            "state" => $this->state,
            "order" =>$this->order,
            "workflow" =>  $this->workflow_id ? new TaskWorkflow( $this->workflow) : null,
            "notes" => TaskNote::collection($this->notes()->orderBy('created_at', 'desc')->get()),
            "logs" => TaskLog::collection($this->logs()->orderBy('created_at', 'desc')->get()),
        ];
    }
}
