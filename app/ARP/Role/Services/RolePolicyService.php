<?php
/**
 * Created by PhpStorm.
 * User: Aqitaniya
 * Date: 4/16/2020
 * Time: 14:19
 */
namespace App\ARP\Role\Services;

use App\Models\Role;

use App\ARP\Role\Repositories\RoleRepository;

class RolePolicyService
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

    /**
     * @return mixed
     */
    public function superAdminCanCreateRole()
    {
        return [$this->roleRepository->getBy('name', Role::ROLE_ADMIN)->id];
    }

    /**
     * @return mixed
     */
    public function adminCanCreateUserRole()
    {
        return $this->roleRepository->fetchAllForCompany()->pluck('id')->toArray();
    }
}
