<?php

namespace App\Providers;

use App\Models\Role;

use App\ARP\Role\Repositories\RoleRepository;
use App\ARP\Role\Repositories\DbRoleRepository;

use Illuminate\Support\ServiceProvider;

class RoleProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(RoleRepository::class, function ($app) {
            return new DbRoleRepository(new Role());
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
