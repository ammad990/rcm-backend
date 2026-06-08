<?php

namespace App\Providers;

use App\Models\Balance;

use App\ARP\Balance\Repositories\BalanceRepository;
use App\ARP\Balance\Repositories\DbBalanceRepository;

use Illuminate\Support\ServiceProvider;

class BalanceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(BalanceRepository::class, function ($app) {
            return new DbBalanceRepository(new Balance());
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
