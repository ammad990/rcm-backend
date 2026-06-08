<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Requests\User\UserLoginRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use PHPUnit\Framework\TestCase;
use Illuminate\Http\Request;
use Mockery;
use Faker\Factory as Faker;
use App\Http\Resources\User\UserLogin as UserResource;
use Illuminate\Routing\ResponseFactory;

function __($key = null)
{
    if ($key === 'user.logout') return 'You have been successfully logged out!';
    return '';
}

class LoginControllerTest extends TestCase
{
    private const VALID_EMAIL = 1;
    private const INVALID_EMAIL = 2;

    protected function setUp(): void
    {
        parent::setUp();
        Log::shouldReceive('info')->once();
        Log::shouldReceive('error')->never();
        Log::shouldReceive('warning')->never();
    }

    public function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    private function mockUser($testCase, $faker, $email)
    {
        $userMock = Mockery::mock('alias:App\Models\User');
        $userMock->id = $faker->uuid;
        $userMock->first_name = $faker->firstName;
        $userMock->last_name = $faker->lastName;
        $userMock->email = $email;
        $userMock->login_at = null;
        switch ($testCase) {
            case self::VALID_EMAIL:
                $userMock->shouldReceive('where')->with('email', $email)->andReturn($userMock);
                $userMock->shouldReceive('where')->byDefault()->andReturn(null);
                $userMock->shouldReceive('with')->byDefault()->andReturn($userMock);
                $userMock->shouldReceive('first')->andReturn($userMock);
                break;
            case self::INVALID_EMAIL:
                $userMock->shouldReceive('where')->with('email', $email)->andReturn(null);
                $userMock->shouldReceive('where')->byDefault()->andReturn($userMock);
                $userMock->shouldReceive('with')->byDefault()->andReturn($userMock);
                $userMock->shouldReceive('first')->andReturn(null);
                break;
        }
        $token = (object)['accessToken' => 'accessToken', 'token' => (object)['expires_at' => Carbon::now()]];
        $userMock->shouldReceive('createToken')->with($this->anything())->andReturn($token);
        $methods = ['save', 'roles', 'pluck', 'positions', 'filter', 'unique', 'mapInto', 'flatten', 'parent_users', 'toArray', 'clearUserCache', 'clearCompanyCache'];
        foreach ($methods as $method) {
            $userMock->shouldReceive($method)->andReturn($userMock);
        }
        $userMock->child_users = $userMock;
        $userMock->parent_users = $userMock;
        return $userMock;
    }

    public function testLoginWithValidEmail()
    {
        $faker = Faker::create();
        $email = $faker->email;
        $request = new UserLoginRequest([
            'email' => $email
        ]);
        $userMock = $this->mockUser(self::VALID_EMAIL, $faker, $email);

        $redisMock = Mockery::mock('alias:Illuminate\Support\Facades\Redis');
        $redisMock->shouldReceive('set')->byDefault()->andReturn(null);
        $redisMock->shouldReceive('expire')->byDefault()->andReturn(null);
        // Mock User Service
        $mockUserService = Mockery::mock(\App\ARP\User\Services\UserService::class);
        $mockUserService->shouldReceive('isUserTemplateEditor')->byDefault()->andReturn(true);
        $mockUserService->shouldReceive('isUserMainTaskAdmin')->byDefault()->andReturn(true);
        app()->instance(\App\ARP\User\Services\UserService::class, $mockUserService);
        $controller = new LoginController();
        $response = $controller->login($request);
        $this->assertInstanceOf(UserResource::class, $response);
        $this->assertNotNull($userMock->login_at);

        $properties = ['inbox_bulk_delete', 'workflow_templates_editor', 'main_tasks_admin', 'trigger_workflow_balance', 'can_edit_color', 'statistics_subscription', 'company'];
        foreach ($properties as $property) {
            $response->$property = null;
        }
        $token = (object)['accessToken' => 'accessToken', 'token' => (object)['expires_at' => Carbon::now()]];
        $response->shouldReceive('createToken')->with($this->anything())->andReturn($token);

        $responseArray = $response->toArray(new Request());
        $this->assertEquals($responseArray['id'], $userMock->id);
        $this->assertEquals($responseArray['first_name'], $userMock->first_name);
        $this->assertEquals($responseArray['last_name'], $userMock->last_name);
        $this->assertEquals($responseArray['email'], $userMock->email);
    }

    public function testLoginWithInvalidEmail()
    {
        $faker = Faker::create();
        $this->mockUser(self::INVALID_EMAIL, $faker, $faker->email);

        $faker = Faker::create();
        $request = new UserLoginRequest([
            'email' => $faker->email
        ]);

        $controller = new LoginController();
        $response = $controller->login($request);
        $this->assertNull($response->resource);
    }

    public function testLogoutSuccess()
    {
        $faker = Faker::create();
        $userMock = $this->mockUser(self::VALID_EMAIL, $faker, $faker->email);
        $request = Request::create('/logout', 'POST');
        $request->setUserResolver(function () use ($userMock) {
            return $userMock;
        });
        $tokenMock = Mockery::mock();
        $tokenMock->shouldReceive('revoke')->once();
        $userMock->shouldReceive('token')->andReturn($tokenMock);

        $responseMock = Mockery::mock(ResponseFactory::class);
        $responseMock->shouldReceive('json')
            ->once()
            ->with(["message" => __('user.logout')], 200)
            ->andReturn(new JsonResponse(["message" => __('user.logout')], 200));
        app()->instance('Illuminate\Contracts\Routing\ResponseFactory', $responseMock);

        $redisMock = Mockery::mock('alias:Illuminate\Support\Facades\Redis');
        $redisMock->shouldReceive('get')->byDefault()->andReturn(null);
        $redisMock->shouldReceive('del')->byDefault()->andReturn(null);

        $controller = new LoginController();
        $response = $controller->logout($request);
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertJsonStringEqualsJsonString(
            json_encode(['message' => __('user.logout')]),
            $response->getContent()
        );
    }
}
