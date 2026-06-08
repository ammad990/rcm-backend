<?php

namespace App\Providers;

use App\Models\User;

use App\ARP\User\Repositories\UserRepository;
use App\ARP\User\Repositories\DbUserRepository;

use Illuminate\Support\ServiceProvider;

class UserProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(UserRepository::class, function ($app) {
            return new DbUserRepository(new User());
        });
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
