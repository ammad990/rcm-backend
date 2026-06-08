<?php

namespace App\Providers;

use App\Models\Position;

use App\ARP\Position\Repositories\PositionRepository;
use App\ARP\Position\Repositories\DbPositionRepository;
use Illuminate\Support\ServiceProvider;

class PositionProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(PositionRepository::class, function ($app) {
            return new DbPositionRepository(new Position());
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
