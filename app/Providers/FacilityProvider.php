<?php

namespace App\Providers;

use App\Models\Facility;
use App\Models\FacilityUser;

use App\ARP\Facility\Repositories\FacilityRepository;
use App\ARP\Facility\Repositories\DbFacilityRepository;

use App\ARP\Facility\Repositories\FacilityUserRepository;
use App\ARP\Facility\Repositories\DbFacilityUserRepository;

use Illuminate\Support\ServiceProvider;

class FacilityProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(FacilityRepository::class, function ($app) {
            return new DbFacilityRepository(new Facility());
        });

        $this->app->bind(FacilityUserRepository::class, function ($app) {
            return new DbFacilityUserRepository(new FacilityUser());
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
