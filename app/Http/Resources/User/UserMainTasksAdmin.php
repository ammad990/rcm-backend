<?php

namespace App\Http\Resources\User;

use Illuminate\Http\Resources\Json\JsonResource;

class UserMainTasksAdmin extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $userService = App('App\ARP\User\Services\UserService');
        return [
            'id' => $this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'main_tasks_admin' => $userService->isUserMainTaskAdmin($this->id),
            'deleted_at' => $this->deleted_at,
            'email' => $this->email,
            'phone' => $this->phone,
            'parent_emails' => $this->parent_users()->pluck('email')->toArray(),
        ];
    }
}
