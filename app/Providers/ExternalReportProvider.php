<?php

namespace app\Providers;

use App\Models\ExternalReport;

use App\ARP\ExternalReport\Repositories\ExternalReportRepository;
use App\ARP\ExternalReport\Repositories\DbExternalReportRepository;

use Illuminate\Support\ServiceProvider;

class ExternalReportProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(ExternalReportRepository::class, function ($app) {
            return new DbExternalReportRepository(new ExternalReport());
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
