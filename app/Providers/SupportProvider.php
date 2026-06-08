<?php

namespace App\Providers;

use App\Models\Support;

use App\ARP\Support\Repositories\SupportRepository;
use App\ARP\Support\Repositories\DbSupportRepository;

use Illuminate\Support\ServiceProvider;

class SupportProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(SupportRepository::class, function ($app) {
            return new DbSupportRepository(new Support());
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
