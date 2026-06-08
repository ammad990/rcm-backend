<?php

namespace App\Providers;

use App\Models\Staff;

use App\ARP\Staff\Repositories\StaffRepository;
use App\ARP\Staff\Repositories\DbStaffRepository;

use Illuminate\Support\ServiceProvider;

class StaffProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(StaffRepository::class, function ($app) {
            return new DbStaffRepository(new Staff());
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
