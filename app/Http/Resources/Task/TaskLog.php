<?php

namespace App\Http\Resources\Task;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\User\UserShort;

class TaskLog extends JsonResource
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
            'event' => $this->event,
            'detail' => $this->detail,
            'additional' => $this->additional ? $this->additional : null,
            'date' => $this->created_at,
            'user' => new UserShort($this->user()->first()),
        ];
    }
}
