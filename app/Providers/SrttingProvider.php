<?php

namespace App\Providers;

use App\Models\Setting;

use App\ARP\Setting\Repositories\SettingRepository;
use App\ARP\Setting\Repositories\DbSettingRepository;

use Illuminate\Support\ServiceProvider;

class SrttingProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(SettingRepository::class, function ($app) {
            return new DbSettingRepository(new Setting());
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
