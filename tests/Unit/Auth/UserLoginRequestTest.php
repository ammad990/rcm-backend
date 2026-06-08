<?php

namespace App\Http\Requests\User;

use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Validator;
use PHPUnit\Framework\TestCase;
use Mockery;
use Faker\Factory as Faker;

function __($key = null)
{
    if ($key === 'user.logout') return 'You have been successfully logged out!';
    return '';
}

class UserLoginRequestTest extends TestCase
{

    protected function setUp(): void
    {
        parent::setUp();
        Log::shouldReceive('info')->never();
        Log::shouldReceive('error')->never();
        Log::shouldReceive('warning')->never();
    }
    public function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function testLoginWithValidCredentials()
    {
        $faker = Faker::create();
        $email = $faker->email;
        $password = $faker->password;
        $hashedPassword = 'hashed_password';
        $request = new UserLoginRequest([
            'email' => $email,
            'password' => $password
        ]);

        $hashMock = Mockery::mock('alias:Illuminate\Support\Facades\Hash');
        $hashMock->shouldReceive('make')->with($password)->andReturn($hashedPassword);
        $hashMock->shouldReceive('check')->with($password, $hashedPassword)->andReturn(true);

        $userMock = Mockery::mock('alias:App\Models\User');
        $userMock->email = $email;
        $userMock->password = $hashMock->make($password);
        $userMock->shouldReceive('where')->with('email', $userMock->email)->andReturn($userMock);
        $userMock->shouldReceive('where')->byDefault()->andReturn(null);
        $userMock->shouldReceive('get')->andReturn($userMock);
        $userMock->shouldReceive('count')->andReturn(1);
        $userMock->shouldReceive('first')->andReturn($userMock);

        $validator = Mockery::mock(Validator::class);
        $validator->shouldReceive('after')->never();
        $validator->shouldReceive('errors')->andReturn(collect());
        $request->withValidator($validator);

        $this->assertEmpty($validator->errors()->all());
    }

    public function testLoginWithInvalidCredentials()
    {
        $faker = Faker::create();
        $email = $faker->email;
        $password = $faker->password;
        $hashedPassword = 'hashed_password';
        $faker = Faker::create();
        $invalidPassword = $faker->password;
        $invalidHashedPassword = 'invalid_hashed_password';

        $request = new UserLoginRequest([
            'email' => $email,
            'password' => $invalidPassword
        ]);

        $hashMock = Mockery::mock('alias:Illuminate\Support\Facades\Hash');
        $hashMock->shouldReceive('make')->with($password)->andReturn($hashedPassword);
        $hashMock->shouldReceive('make')->with($invalidPassword)->andReturn($invalidHashedPassword);
        $hashMock->shouldReceive('check')->with($password, $hashedPassword)->andReturn(true);
        $hashMock->shouldReceive('check')->with($invalidPassword, $hashedPassword)->andReturn(false);

        $userMock = Mockery::mock('alias:App\Models\User');
        $userMock->email = $email;
        $userMock->password = $hashMock->make($password);
        $userMock->shouldReceive('where')->with('email', $userMock->email)->andReturn($userMock);
        $userMock->shouldReceive('where')->byDefault()->andReturn(null);
        $userMock->shouldReceive('get')->andReturn($userMock);
        $userMock->shouldReceive('count')->andReturn(1);
        $userMock->shouldReceive('first')->andReturn($userMock);

        $validator = Mockery::mock(Validator::class);
        $validator->shouldReceive('after')->with(Mockery::on(function($closure) use ($validator) {
            $validator->shouldReceive('errors')->andReturn(collect());
            $closure($validator);
            return true;
        }));
        $request->withValidator($validator);

        $this->assertNotEmpty($validator->errors()->all());
    }

    public function testLoginWithNonExistentCredentials()
    {
        $faker = Faker::create();
        $email = $faker->email;
        $password = $faker->password;
        $hashedPassword = 'hashed_password';
        $faker = Faker::create();
        $invalidEmail = $faker->email;

        $request = new UserLoginRequest([
            'email' => $invalidEmail,
            'password' => $password
        ]);

        $hashMock = Mockery::mock('alias:Illuminate\Support\Facades\Hash');
        $hashMock->shouldReceive('make')->with($password)->andReturn($hashedPassword);
        $hashMock->shouldReceive('check')->with($password, $hashedPassword)->andReturn(true);

        $userMock = Mockery::mock('alias:App\Models\User');
        $userMock->email = $email;
        $userMock->password = $hashMock->make($password);
        $userMock->shouldReceive('where')->with('email', $userMock->email)->andReturn(null);
        $userMock->shouldReceive('where')->byDefault()->andReturn($userMock);
        $userMock->shouldReceive('get')->andReturn(collect());
        $userMock->shouldReceive('count')->andReturn(0);
        $userMock->shouldReceive('first')->andReturn($userMock);

        $validator = Mockery::mock(Validator::class);
        $validator->shouldReceive('after')->with(Mockery::on(function($closure) use ($validator) {
            $validator->shouldReceive('errors')->andReturn(collect());
            $closure($validator);
            return true;
        }));
        $request->withValidator($validator);

        $this->assertNotEmpty($validator->errors()->all());
    }

    public function testLoginWithInvalidInputFormat()
    {
        $faker = Faker::create();
        $email = $faker->email;
        $password = $faker->password;
        $hashedPassword = 'hashed_password';
        $faker = Faker::create();
        $invalidEmailFormat = $faker->firstName;

        $request = new UserLoginRequest([
            'email' => $invalidEmailFormat,
            'password' => $password
        ]);

        $hashMock = Mockery::mock('alias:Illuminate\Support\Facades\Hash');
        $hashMock->shouldReceive('make')->with($password)->andReturn($hashedPassword);
        $hashMock->shouldReceive('check')->with($password, $hashedPassword)->andReturn(true);

        $userMock = Mockery::mock('alias:App\Models\User');
        $userMock->email = $email;
        $userMock->password = $hashMock->make($password);
        $userMock->shouldReceive('where')->with('email', $userMock->email)->andReturn(null);
        $userMock->shouldReceive('where')->byDefault()->andReturn($userMock);
        $userMock->shouldReceive('get')->andReturn(collect());
        $userMock->shouldReceive('count')->andReturn(0);
        $userMock->shouldReceive('first')->andReturn($userMock);

        $validator = Mockery::mock(Validator::class);
        $validator->shouldReceive('after')->with(Mockery::on(function($closure) use ($validator) {
            $validator->shouldReceive('errors')->andReturn(collect());
            $closure($validator);
            return true;
        }));
        $request->withValidator($validator);

        $this->assertNotEmpty($validator->errors()->all());
    }
}
