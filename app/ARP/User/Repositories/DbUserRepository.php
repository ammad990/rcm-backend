<?php namespace App\ARP\User\Repositories;

use App\Models\Role;
use App\Models\User;
use App\Models\UserPermission;

use App\ARP\DbRepository;

use Auth;
use Illuminate\Support\Arr;

class DbUserRepository extends DbRepository implements UserRepository
{
    /** @var  User $model */
    protected $model;

    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    public function fetchAll()
    {
        return $this->model->with(['roles', 'company', 'child_users', 'parent_users', 'child_users.company', 'parent_users.child_users.company', 'company.workflowTemplates'])->get();
    }

    /**
     * @param $filters
     * @return User[]|\Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection|\Illuminate\Database\Query\Builder[]|\Illuminate\Support\Collection|mixed
     */
    public function fetchAllForCompany($filters, $companyId = null)
    {
        $companyId = $companyId ?? auth()->user()->company_id;

        $query  = $this->model->with(['roles', 'company', 'child_users', 'parent_users', 'child_users.company', 'parent_users.child_users.company', 'company.workflowTemplates', 'enabled_facilities:id,name'])->where('company_id', '=', $companyId);

        if(Arr::has($filters, 'deleted') && isset($filters['deleted']) && $filters['deleted']){
            $query->withTrashed();
        }

        if(Arr::has($filters, 'roles')){
            $query->whereHas('roles', function ($query) use ($filters){
                $rolesId = [];
                foreach ($filters['roles'] as $roleName){
                    $rolesId[] = Role::getRoleId($roleName);
                }
                $query->whereIn('role_id', $rolesId);
            });
        }
        !Arr::has($filters, 'workflow_templates_editor') ? : $query->where('workflow_templates_editor', 1);
        return $query->get();
    }

    /**
     * @param $id
     * @return bool|null
     */
    public function forceDelete($id)
    {
        return $this->model->withTrashed()->where('id', $id)->forceDelete();
    }

    /**
     * @return mixed
     */
    public function getMainTasksAdminForCompany($companyId)
    {
        $mainTaskOwner =  $this->model
            ->where('company_id', $companyId)
            ->whereHas('permissions', function ($query) use ($companyId) {
                $query->where('company_id', $companyId)
                      ->whereRaw("JSON_CONTAINS(website_permissions, ?)", [
                          json_encode(['key' => UserPermission::MAIN_TASK_OWNER, 'allow' => 1])
                      ]);
            })
            ->first();
           if($mainTaskOwner) {
                return $mainTaskOwner;
           }
           return null;
    }
    /**
     * @return mixed
     */
    public function getMainTasksAdminById($userId)
    {
        return UserPermission::where('user_id', $userId)
            ->whereRaw("JSON_CONTAINS(website_permissions, ?)", [
                          json_encode(['key' => UserPermission::MAIN_TASK_OWNER, 'allow' => 1])
                      ])
            ->first();
    }
    /**
     * @return mixed
     */
    public function getTemplateEditorById($userId)
    {
        return UserPermission::where('user_id', $userId)
            ->whereRaw("JSON_CONTAINS(website_permissions, ?)", [
                          json_encode(['key' => UserPermission::WORKFLOW_TEMPLATE_EDITOR, 'allow' => 1])
                      ])
            ->first();
    }
}
