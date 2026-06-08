<?php

namespace App\Providers;

use App\Models\ChangeLog;

use App\ARP\ChangeLog\Repositories\ChangeLogRepository;
use App\ARP\ChangeLog\Repositories\DbChangeLogRepository;

use Illuminate\Support\ServiceProvider;

class ChangeLogProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(ChangeLogRepository::class, function ($app) {
            return new DbChangeLogRepository(new ChangeLog());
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
