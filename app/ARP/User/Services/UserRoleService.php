<?php
namespace App\ARP\User\Services;

use App\Models\User;
use App\Models\Role;

use App\ARP\Role\Repositories\RoleRepository;
use App\ARP\Role\Services\RoleService;
use App\ARP\Facility\Services\FacilityUserService;

use Auth;
use Illuminate\Support\Facades\Log;

class UserRoleService
{
    /**
     * @var RoleRepository
     */
    private $roleRepository;

    /**
     * @var RoleService
     */
    private $roleService;

    /**
     * @var FacilityUserService
     */
    protected $facilityUserService;

    /**
     * UserRoleService constructor.
     * @param RoleRepository $roleRepository
     * @param RoleService $roleService
     * @param FacilityUserService $facilityUserService
     */
    public function __construct(RoleRepository $roleRepository,
                                RoleService $roleService,
                                FacilityUserService $facilityUserService)
    {
        $this->roleRepository = $roleRepository;
        $this->roleService = $roleService;
        $this->facilityUserService = $facilityUserService;
    }

    /**
     * @param $user
     * @param $request
     */
    public function syncRole($user, $request)
    {
        $user->roles()->sync($request->role_id);
        $rolesWithPositions = $this->roleService->getRolesWhichHavePosition()->pluck('id')->toArray();
        if(in_array($request->role_id , $rolesWithPositions) && $request->has('positions')){
            $this->facilityUserService->userSyncFacility($user, $request->positions);
        }
    }
}
