<?php

namespace App\Http\Resources\Task;

use Illuminate\Http\Resources\Json\JsonResource;

class TaskStatuses extends JsonResource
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
            "name" => $this->status->name,
            "code" => $this->status->code,
            "color" => $this->status->color,
            "enabled" => $this->enabled,
            "description" => $this->status->description,
        ];
    }
}
