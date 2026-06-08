<?php

namespace App\ARP\User\Services;

use App\ARP\User\Repositories\UserRepository;
use App\ARP\Company\Repositories\CompanyRepository;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PHPUnit\Framework\TestCase;
use Mockery;
use Faker\Factory as Faker;
use Illuminate\Http\Request;

function request($field, $defaultValue)
{
    return $defaultValue;
}

class UserServiceTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();

        Log::shouldReceive('info')->never();
        Log::shouldReceive('error')->never();
        Log::shouldReceive('warning')->never();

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

    public function testCreateExistingUser()
    {
        $faker = Faker::create();
        $email = $faker->email;

        $userMock = Mockery::mock('alias:App\Models\User');
        $userMock->email = $email;

        $authMock = Mockery::mock('alias:Illuminate\Support\Facades\Auth');
        $authMock->shouldReceive('user')->andReturn($userMock);

        $userMock->shouldReceive('withTrashed')->andReturn($userMock);
        $userMock->shouldReceive('where')->with('email', $email)->andReturn($userMock);
        $userMock->shouldReceive('with')->byDefault()->andReturn($userMock);
        $userMock->shouldReceive('first')->andReturn($userMock);
        $userMock->shouldReceive('clearCompanyCache')->andReturn(null);


        $user = $this->userService->createUser(new Request(['email' => $email]));
        $this->assertInstanceOf(User::class, $user);
        $this->assertEquals($userMock->email, $user->email);
    }

    public function testCreateNewUser()
    {
        $faker = Faker::create();
        $email = $faker->email;
        $companyId = $faker->randomNumber();
        $password = $faker->password;
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $faker = Faker::create();
        $otherEmail = $faker->email;

        $userMock = Mockery::mock('alias:App\Models\User');
        $userMock->email = $email;
        $userMock->company_id = $companyId;

        $authMock = Mockery::mock('alias:Illuminate\Support\Facades\Auth');
        $authMock->shouldReceive('user')->andReturn($userMock);

        $userMock->shouldReceive('withTrashed')->andReturn($userMock);
        $userMock->shouldReceive('where')->with('email', $otherEmail)->andReturn($userMock);
        $userMock->shouldReceive('where')->byDefault()->andReturn(null);
        $userMock->shouldReceive('with')->byDefault()->andReturn($userMock);
        $userMock->shouldReceive('first')->andReturn(null);
        $userMock->shouldReceive('clearCompanyCache')->andReturn(null);

        $hashMock = Mockery::mock('alias:Illuminate\Support\Facades\Hash');
        $hashMock->shouldReceive('make')->andReturn($hashedPassword);
        $permissionsArray = [
            'facility_to_all',
        ];
        $this->userRepository->shouldReceive('createNew')->andReturnUsing(function($data) use ($userMock) {
            $newUserMock = Mockery::mock('alias:App\Models\User');
            foreach ($data as $key => $value) {
                $newUserMock->{$key} = $value;
            }
            $newUserMock->shouldReceive('notify')->andReturn($newUserMock);
            $newUserMock->shouldReceive('refresh')->andReturn($newUserMock);
            return $newUserMock;
        });

        $this->userRepository->shouldReceive('save')->andReturn(true);
        $this->userRoleService->shouldReceive('syncRole')->andReturn(true);
        $this->userPermissionService
        ->shouldReceive('addUserPermissions')
        ->with(
            Mockery::type(User::class),
            $permissionsArray // raw permission strings as passed
        )
        ->andReturn(true);

        DB::shouldReceive('transaction')->andReturnUsing(function($callback) {
            $callback();
        });
        $request = new Request([
            'email' => $otherEmail,
            'password' => $password,
            'permissions' => $permissionsArray
        ]);

        $user = $this->userService->createUser($request);
        $this->assertInstanceOf(User::class, $user);
        $this->assertEquals($otherEmail, $user->email);
        $this->assertEquals($userMock->company_id, $user->company_id);
        $this->assertEquals($hashedPassword, $user->password);
        $this->assertEquals('facility_to_all', $user->permissions[0]);
    }

    public function testCreateNewUserRelation()
    {
        $faker = Faker::create();
        $id = $faker->randomNumber();
        $email = $faker->email;
        $companyId = $faker->randomNumber();
        $password = $faker->password;
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $emailDomain = substr($email, strpos($email, "@") + 1);
        $otherEmail = strtok($email, '@') . '+' . 1 . '@' . $emailDomain;

        $userMock = Mockery::mock('alias:App\Models\User');
        $userMock->id = $id;
        $userMock->email = $email;
        $userMock->company_id = $companyId;

        $authMock = Mockery::mock('alias:Illuminate\Support\Facades\Auth');
        $authMock->shouldReceive('user')->andReturn($userMock);

        $userMock->shouldReceive('withTrashed')->andReturn($userMock);
        $userMock->shouldReceive('where')->with('email', $email)->andReturn($userMock);
        $userMock->shouldReceive('with')->byDefault()->andReturn($userMock);
        $userMock->shouldReceive('first')->andReturn($userMock);
        $userMock->shouldReceive('trashed')->andReturn($userMock);
        $userMock->shouldReceive('whereNull')->andReturn($userMock);
        $userMock->shouldReceive('restore')->andReturn($userMock);
        $userMock->shouldReceive('save')->andReturn($userMock);
        $userMock->shouldReceive('child_users')->andReturn($userMock);
        $userMock->shouldReceive('attach')->andReturn($userMock);

        $otherUserMock = Mockery::mock('alias:App\Models\User');
        $userMock->shouldReceive('where')->with('email', $otherEmail)->andReturn($otherUserMock);
        $otherUserMock->shouldReceive('first')->andReturn(null);
        $userMock->shouldReceive('update')->andReturn($otherUserMock);
        $userMock->shouldReceive('replicate')->andReturn($otherUserMock);
        $otherUserMock->shouldReceive('save')->andReturn($otherUserMock);
        $otherUserMock->shouldReceive('child_users')->andReturn($otherUserMock);
        $otherUserMock->shouldReceive('attach')->andReturn($otherUserMock);
        $userMock->shouldReceive('clearCompanyCache')->andReturn(null);

        $hashMock = Mockery::mock('alias:Illuminate\Support\Facades\Hash');
        $hashMock->shouldReceive('make')->andReturn($hashedPassword);
        $permissionsArray = [
            'facility_to_all',
        ];
        $this->userRepository->shouldReceive('createNew')->andReturnUsing(function($data) use ($userMock, $otherUserMock, $id) {
            $newUserMock = Mockery::mock('alias:App\Models\User');
            $newUserMock->id = $id;
            $newUserMock->parent_users = $otherUserMock;
            $newUserMock->email_notifications = true;
            foreach ($data as $key => $value) {
                $newUserMock->{$key} = $value;
            }
            $newUserMock->shouldReceive('notify')->andReturn($newUserMock);
            $newUserMock->shouldReceive('refresh')->andReturn($newUserMock);
            $newUserMock->shouldReceive('child_users')->andReturn($newUserMock);
            $newUserMock->shouldReceive('detach')->andReturn($newUserMock);
            return $newUserMock;
        });

        $this->userRepository->shouldReceive('save')->andReturn(true);
        $this->userRoleService->shouldReceive('syncRole')->andReturn(true);
        $this->userPermissionService
        ->shouldReceive('addUserPermissions')
        ->with(
            Mockery::type(User::class),
            $permissionsArray // raw permission strings as passed
        )
        ->andReturn(true);
        DB::shouldReceive('transaction')->andReturnUsing(function($callback) {
            $callback();
        });

        $user = $this->userService->createUser(new Request([
            'email' => $email,
            'password' => $password,
            'create_user_relations_confirmed' => true,
            'permissions' => $permissionsArray,
        ]));
        $this->assertInstanceOf(User::class, $user);
        $this->assertEquals($otherEmail, $user->email);
        $this->assertEquals($userMock->company_id, $user->company_id);
        $this->assertEquals($hashedPassword, $user->password);
        $this->assertEquals(0, $user->main_tasks_admin);
        $this->assertEquals(0, $user->workflow_templates_editor);
        $this->assertEquals(0, $user->inbox_bulk_delete);
        $this->assertEquals('facility_to_all', $user->permissions[0]);
    }

    public function testUpdateUser()
    {
        $faker = Faker::create();
        $id = $faker->randomNumber();
        $firstName = $faker->firstName;
        $email = $faker->email;
        $faker = Faker::create();
        $otherFirstName = $faker->firstName;
        $permissionsArray = [
        'facility_to_all',
        ];
        $userMock = Mockery::mock('alias:App\Models\User');
        $userMock->id = $id;
        $userMock->email = $email;
        $userMock->first_name = $firstName;
        $userMock->parent_users = $userMock;
        $userMock->shouldReceive('withTrashed')->andReturn($userMock);
        $userMock->shouldReceive('where')->with('email', $email)->andReturn($userMock);
        $userMock->shouldReceive('where')->with('id', '!=', $id)->andReturn($userMock);
        $userMock->shouldReceive('with')->byDefault()->andReturn($userMock);
        $userMock->shouldReceive('first')->andReturn($userMock);
        $userMock->shouldReceive('pluck')->andReturn($userMock);
        $userMock->shouldReceive('toArray')->andReturn([]);
        $userMock->shouldReceive('trashed')->andReturn($userMock);
        $userMock->shouldReceive('restore')->andReturn($userMock);
        $userMock->shouldReceive('clearCompanyCache')->andReturn(null);
        $userMock->shouldReceive('update')->andReturnUsing(function ($data) use ($userMock) {
            foreach ($data as $key => $value) {
                $userMock->{$key} = $value;
            }
        });

        $this->userRoleService->shouldReceive('syncRole')->andReturn(true);
        $this->userPermissionService
        ->shouldReceive('updateUserPermissions')
        ->with(
            Mockery::type(User::class),
            $permissionsArray // raw permission strings as passed
        )
        ->andReturn(true);
        DB::shouldReceive('transaction')->andReturnUsing(function($callback) {
            $callback();
        });

        $updatedUser = $this->userService->updateUser(new Request(['email' => $email, 'first_name' => $otherFirstName, 'permissions' => $permissionsArray]), $userMock);

        $this->assertInstanceOf(User::class, $updatedUser);
        $this->assertEquals($email, $updatedUser->email);
        $this->assertEquals($otherFirstName, $updatedUser->first_name);
        $this->assertEquals('facility_to_all', $updatedUser->permissions[0]);
    }

    public function testUpdateUserRelation()
    {
        $faker = Faker::create();
        $id = $faker->randomNumber();
        $email = $faker->email;
        $company_id = $faker->randomNumber();
        $emailDomain = substr($email, strpos($email, "@") + 1);
        $otherEmail = strtok($email, '@') . '+' . 1 . '@' . $emailDomain;
        $permissionsArray = [
            'facility_to_all',
        ];
        $userMock = Mockery::mock('alias:App\Models\User');
        $userMock->id = $id;
        $userMock->email = $email;
        $userMock->company_id = $company_id;
        $userMock->parent_users = $userMock;
        $userMock->email_notifications = true;
        $userMock->shouldReceive('withTrashed')->andReturn($userMock);
        $userMock->shouldReceive('where')->with('email', $email)->andReturn($userMock);
        $userMock->shouldReceive('where')->with('id', '!=', $id)->andReturn($userMock);
        $userMock->shouldReceive('with')->byDefault()->andReturn($userMock);
        $userMock->shouldReceive('refresh')->andReturn($userMock);
        $userMock->shouldReceive('clearCompanyCache')->andReturn(null);
        $userMock->shouldReceive('first')->andReturnUsing(function() use ($userMock) {
            $newUserMock = Mockery::mock('alias:App\Models\User');
            $newUserMock->id = $userMock->id;
            $newUserMock->email = $userMock->email;
            $newUserMock->company_id = $userMock->company_id;
            $newUserMock->parent_users = $userMock->parent_users;
            $newUserMock->shouldReceive('update')->andReturnUsing(function ($data) use ($newUserMock) {
                foreach ($data as $key => $value) {
                    $newUserMock->{$key} = $value;
                }
            });
            $newUserMock->shouldReceive('replicate')->andReturn($newUserMock);
            $newUserMock->shouldReceive('save')->andReturn($newUserMock);
            $newUserMock->shouldReceive('child_users')->andReturn($newUserMock);
            $newUserMock->shouldReceive('attach')->andReturn($newUserMock);
            return $newUserMock;
        });
        $userMock->shouldReceive('pluck')->andReturn($userMock);
        $userMock->shouldReceive('toArray')->andReturn([]);
        $userMock->shouldReceive('trashed')->andReturn($userMock);
        $userMock->shouldReceive('restore')->andReturn($userMock);
        $userMock->shouldReceive('count')->andReturn(0);
        $userMock->shouldReceive('update')->andReturnUsing(function ($data) use ($userMock) {
            foreach ($data as $key => $value) {
                $userMock->{$key} = $value;
            }
        });
        $otherEmailMock = Mockery::mock('alias:App\Models\User');
        $userMock->shouldReceive('where')->with('email', $otherEmail)->andReturn($otherEmailMock);
        $otherEmailMock->shouldReceive('first')->andReturn(null);
        $otherEmailMock->shouldReceive('where')->with('email', $otherEmail)->andReturn($otherEmailMock);

        $this->userRoleService->shouldReceive('syncRole')->andReturn(true);
        $this->userPermissionService
        ->shouldReceive('updateUserPermissions')
        ->with(
            Mockery::type(User::class),
            $permissionsArray // raw permission strings as passed
        )
        ->andReturn(true);
        DB::shouldReceive('transaction')->andReturnUsing(function($callback) {
            $callback();
        });

        $updatedUser = $this->userService->updateUser(new Request([
            'email' => $email,
            'create_user_relations_confirmed' => true,
            'permissions' => $permissionsArray
        ]), $userMock);

        $this->assertInstanceOf(User::class, $updatedUser);
        $this->assertEquals($otherEmail, $updatedUser->email);
        $this->assertEquals('facility_to_all', $updatedUser->permissions[0]);
    }
}
