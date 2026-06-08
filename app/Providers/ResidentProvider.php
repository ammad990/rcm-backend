<?php

namespace App\Providers;

use App\Models\Resident;

use App\ARP\Resident\Repositories\ResidentRepository;
use App\ARP\Resident\Repositories\DbResidentRepository;

use Illuminate\Support\ServiceProvider;

class ResidentProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(ResidentRepository::class, function ($app) {
            return new DbResidentRepository(new Resident());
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
