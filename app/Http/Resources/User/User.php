<?php

namespace App\Http\Resources\User;

use App\Http\Resources\Company\Company;
use App\Models\Facility;
use Auth;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Role\Role as RoleResource;
use App\Http\Resources\Position\PositionFacility;

class User extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        $creatorsId = $this->rolesIdWhichHavePosition = App('App\ARP\Workflow\Repositories\DbWorkflowTemplateRepository')->getCreatorsIdForCompany(Auth::user()->company_id);
        $userService = App('App\ARP\User\Services\UserService');
        $include_facility_users = true;
        if(isset($this->include_facility_users)){
            $include_facility_users = $this->include_facility_users;
        }
        return [
            'id' => $this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'main_tasks_admin' => $userService->isUserMainTaskAdmin($this->id),
            'workflow_templates_creator' => in_array($this->id, $creatorsId),
            'workflow_templates_editor' => $userService->isUserTemplateEditor($this->id),
            'inbox_bulk_delete' => boolval($this->inbox_bulk_delete),
            'trigger_workflow_balance' => boolval($this->trigger_workflow_balance),
            'can_edit_color' => boolval($this->can_edit_color),
            'deleted_at' => $this->deleted_at,
            'email_notifications' => $this->email_notifications,
            'email' => $this->parent_users->count() ? $this->parent_users->first()->email : $this->email,
            'phone' => $this->phone,
            'role' => RoleResource::collection($this->roles),
            'positions' => $this->getPositions($include_facility_users),
            'company' => new Company($this->company),
            'child_users_companies' => Company::collection($this->child_users->pluck('company')->filter()->unique()),
            'parent_users_companies' => Company::collection($this->parent_users->pluck('child_users')->flatten()->pluck('company')->filter()->unique()),
            'parent_emails' => $this->parent_users()->pluck('email')->toArray(),
        ];
    }

    private function getPositions($include_facility_users)
    {
        return $this->positions->map(function ($position) use ($include_facility_users){
            return [
                'position_id' => $position->id,
                'position_name' => $position->name,
                'facility_id' => $position->pivot->facility_id,
                'facility' => $this->facilitiesWithUser->where('id', $position->pivot->facility_id)->map(function ($facility)  use ($include_facility_users) {
                    $data = [
                        'id' => $facility->id,
                        'name' => $facility->name,
                        'code' => $facility->code,
                        'enabled' => $facility->enabled,
                    ];
                    if ($include_facility_users) {
                        $data['users'] = $facility->users;
                    }
                    return $data;
                })->first(),
            ];
        })->filter(function ($position) {
            return !is_null($position['facility']);
        })->toArray();
    }
}
