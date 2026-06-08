<?php

namespace App\Providers;

use App\Models\Company;

use App\ARP\Company\Repositories\CompanyRepository;
use App\ARP\Company\Repositories\DbCompanyRepository;

use Illuminate\Support\ServiceProvider;

class CompanyProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(CompanyRepository::class, function ($app) {
            return new DbCompanyRepository(new Company());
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
