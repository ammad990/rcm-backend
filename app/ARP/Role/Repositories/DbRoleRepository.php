<?php namespace App\ARP\Role\Repositories;

use App\Models\Role;

use App\ARP\DbRepository;

class DbRoleRepository extends DbRepository implements RoleRepository
{
    /** @var  Role $model */
    protected $model;

    /**
     * DbRoleRepository constructor.
     * @param Role $model
     */
    public function __construct(Role $model)
    {
        parent::__construct($model);
    }

    /**
     * @param $withRelations
     * @return mixed
     */
    public function fetchAllForCompany($withRelations = [])
    {
        $query = $this->model->where('name', '!=', Role::ROLE_SUPER_ADMIN)->with($withRelations);
        return $query->get();
    }

    public function getWhereIn($field, $values = [])
    {
        return $this->model->whereIn($field, $values)->get();
    }
}
