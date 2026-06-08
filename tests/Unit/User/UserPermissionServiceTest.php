<?php

namespace App\ARP\User\Services;
use App\ARP\User\Services\UserPermissionService;
use App\ARP\User\Repositories\UserRepository;
use App\ARP\Company\Repositories\CompanyRepository;
use App\Models\User;
use App\Models\UserPermission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PHPUnit\Framework\TestCase;
use Mockery;
use Faker\Factory as Faker;
use Illuminate\Http\Request;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserPermissionServiceTest extends TestCase
{
    use RefreshDatabase;
    public $staffRoleId = 3;
    public $adminRoleId = 2;

    protected UserPermissionService $service;
    

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new UserPermissionService();
        $this->userRepository = Mockery::mock(UserRepository::class);
    $this->companyRepository = Mockery::mock(CompanyRepository::class);
    $this->userRoleService = Mockery::mock('App\ARP\User\Services\UserRoleService');
    $this->userPermissionService = Mockery::mock('App\ARP\User\Services\UserPermissionService');
    $this->userService = new UserService(
        $this->userRepository,
        $this->userRoleService,
        $this->userPermissionService,
        $this->companyRepository,
    );
    }
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
    /*
    *  Check if all default permissions are defined correctly
    */
    public function test_getDefaultPermissions_returns_all_permissions()
    {
        $permissions = $this->service->getDefaultPermissions();

        $this->assertIsArray($permissions);
        $this->assertCount(14, $permissions); // update if more are added
        $this->assertEquals('facility_to_all', $permissions[0]['key']);
    }
    /*
    *  Check if all Tooltips for permissions are defined correctly
    */
    public function test_getTooltipHtml_returns_correct_html_for_known_keys()
    {
        $tooltip = $this->service->getTooltipHtml('facility_to_all');
        $this->assertStringContainsString('access all Facilities', $tooltip);
    }
    /*
    *  Check if all Tooltips not defined for non exist permission key
    */
    public function test_getTooltipHtml_returns_empty_html_for_unknown_key()
    {
        $tooltip = $this->service->getTooltipHtml('non_existent_key');
        $this->assertEquals('<p></p>', $tooltip);
    }
    /*
    *  Check if default permissions are defined correctly
    *  Staff permissions for Access only those assigned to the user & Edit only tasks assigned or created by this user should be allowed
    *  Admin should have all permissions Allowed
    */
    public function test_prepareDefaultPermissions_sets_correct_allow_based_on_role()
    {
        $defaults = $this->service->getDefaultPermissions();

        $staffPermissions = $this->service->prepareDefaultPermissions($defaults, $this->staffRoleId);
        $adminPermissions = $this->service->prepareDefaultPermissions($defaults, $this->adminRoleId);
        foreach ($staffPermissions as $perm) {
            if (in_array($perm['key'], ['facility_to_user', 'edit_assigned_created_task'])) {
                $this->assertEquals(1, $perm['allow']);
            }
        }
        foreach ($adminPermissions as $perm) {
            if ($perm['key'] === 'left') {
                $this->assertEquals(1, $perm['allow']);
            }
        }
    }
    /*
    *  Check if Permissions are applied correctly
    */
    public function test_prepareAllowedPermissions_applies_checked_keys_correctly()
    {
        $checked = ['facility_to_all', 'edit_all_task'];
        $allowed = $this->service->prepareAllowedPermissions($checked);

        foreach ($allowed as $perm) {
            if (in_array($perm['key'], $checked)) {
                $this->assertEquals(1, $perm['allow']);
            } else {
                $this->assertEquals(0, $perm['allow']);
            }
        }
    }
}