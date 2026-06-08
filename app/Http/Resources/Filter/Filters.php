<?php

namespace App\Http\Resources\Filter;

use Illuminate\Http\Resources\Json\JsonResource;

class Filters extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'uuid' => $this->uuid,
            'title' => $this->title,
            'data' => $this->data,
            'type' => $this->type,
            'availability' => $this->availability,
            'created_at' => $this->created_at->format('m/d/Y'),
            'created_by' => [
                'id' => $this->user_id,
                'name' => "{$this->user->first_name} {$this->user->last_name}",
                'email' => $this->user->parent_users->count() ? $this->user->parent_users->first()->email : $this->user->email,
            ]
        ];
    }
}
