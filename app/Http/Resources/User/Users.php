<?php

namespace App\Http\Resources\User;

use App\Http\Resources\Company\Company;
use App\Http\Resources\Facility\UserFacility;
use Auth;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Role\Role as RoleResource;

class Users extends JsonResource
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
            'workflow_templates_creator' => $this->company->workflowTemplates->contains('creator_id', $this->id),
            'workflow_templates_editor' => $userService->isUserTemplateEditor($this->id),
            'inbox_bulk_delete' => boolval($this->inbox_bulk_delete),
            'can_edit_color' => boolval($this->can_edit_color),
            'deleted_at' => $this->deleted_at,
            'login_at' => $this->login_at ? Carbon::createFromTimestamp(strtotime($this->login_at))->format('n/j/y, g:ia') : 'Has not logged in yet',
            'email_notifications' => $this->email_notifications,
            'email' => $this->email,
            'phone' => $this->phone,
            'roles' => RoleResource::collection($this->roles),
            'company' => new Company($this->company),
            'facilities' => UserFacility::collection($this->enabled_facilities),
            'child_users_companies' => Company::collection($this->child_users->filter(function ($user) {
                return $user->company != null;
            })->pluck('company')->unique()->values()),
            'parent_users_companies' => Company::collection($this->parent_users->filter(function ($user) {
                return $user->company != null;
            })->pluck('child_users')->flatten()->pluck('company')->filter()->unique()->values()),
            'parent_emails' => $this->parent_users->pluck('email')->toArray(),
        ];
    }
}
