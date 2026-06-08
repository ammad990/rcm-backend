<?php

namespace App\Http\Resources\User;

use App\Http\Resources\Company\Company;
use Illuminate\Http\Resources\Json\JsonResource;

class UserTaskOwnerResource extends JsonResource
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
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'workflow_templates_editor' => boolval($this->workflow_templates_editor),
            'trigger_workflow_balance' => boolval($this->trigger_workflow_balance),
            'can_edit_color' => boolval($this->can_edit_color),
            'deleted_at' => $this->deleted_at,
            'email_notifications' => $this->email_notifications,
            'email' => $this->parent_users->count() ? $this->parent_users->first()->email : $this->email,
            'phone' => $this->phone,
            'company' => new Company($this->company),
        ];
    }
}
