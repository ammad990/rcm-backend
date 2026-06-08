<?php

namespace App\ARP\Role\Services;

use App\Models\Role;

use App\ARP\Role\Repositories\RoleRepository;

class RoleService
{
    /**
     * @var RoleRepository
     */
    private $roleRepository;


    /**
     * RolePolicyService constructor.
     * @param RoleRepository $roleRepository
     */
    public function __construct(RoleRepository $roleRepository)
    {
        $this->roleRepository = $roleRepository;
    }

    public function getRolesWhichHavePosition()
    {
        return $this->roleRepository->getWhereIn('name', [Role::ROLE_ADMIN, Role::ROLE_STAFF]);
    }

    public function getRolesWithPositions()
    {
        return $this->roleRepository->fetchAllForCompany(['positions']);
    }
}
