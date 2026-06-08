<?php

namespace App\Http\Resources\User;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Company\Company;

class UserLogin extends JsonResource
{
    protected $token, $expires_at;

    public function __construct($resource, $token, $expires_at)
    {
        parent::__construct($resource);
        $this->token = $token;
        $this->expires_at = $expires_at;
    }

    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $userService = App('App\ARP\User\Services\UserService');
        $user = [
            'id' => $this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'workflow_templates_editor' => $userService->isUserTemplateEditor($this->id),
            'inbox_bulk_delete' => $this->inbox_bulk_delete,
            'main_tasks_admin' => $userService->isUserMainTaskAdmin($this->id),
            'trigger_workflow_balance' => $this->trigger_workflow_balance,
            'can_edit_color' => boolval($this->can_edit_color),
            'token' => $this->token,
            'expires_at' => $this->expires_at,
            'token_type' => 'bearer',
            'roles' => $this->roles()->pluck('name'),
            'positions' => $this->positions()->pluck('name'),
            'statistics_subscription' => $this->statistics_subscription,
            'company' => new Company($this->company),
//            'companies' => Company::collection($companies),
            'child_users_companies' => Company::collection($this->child_users->pluck('company')->filter()->unique()),
            'parent_users_companies' => Company::collection($this->parent_users->pluck('child_users')->flatten()->pluck('company')->filter()->unique()),
            'parent_emails' => $this->parent_users()->pluck('email')->toArray(),
        ];

        return $user;
    }
}
