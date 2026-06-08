<?php

namespace App\Http\Resources\Task;

use App\Http\Resources\User\UserShort;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskNote extends JsonResource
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
            'message' => $this->message,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'user' => new UserShort($this->user()->first()),
        ];
    }
}
