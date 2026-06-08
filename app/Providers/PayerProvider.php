<?php

namespace App\Providers;

use App\Models\Payer;
use App\Models\PayerType;

use App\ARP\Payer\Repositories\PayerRepository;
use App\ARP\Payer\Repositories\DbPayerRepository;
use App\ARP\Payer\Repositories\PayerTypeRepository;
use App\ARP\Payer\Repositories\DbPayerTypeRepository;

use Illuminate\Support\ServiceProvider;

class PayerProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(PayerRepository::class, function ($app) {
            return new DbPayerRepository(new Payer());
        });

        $this->app->bind(PayerTypeRepository::class, function ($app) {
            return new DbPayerTypeRepository(new PayerType());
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
