<?php

namespace App\Providers;

use App\Models\Report;

use App\ARP\Report\Repositories\ReportRepository;
use App\ARP\Report\Repositories\DbReportRepository;

use Illuminate\Support\ServiceProvider;

class ReportProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(ReportRepository::class, function ($app) {
            return new DbReportRepository(new Report());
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
