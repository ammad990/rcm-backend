<?php

namespace App\Providers;

use App\Models\Import;

use App\ARP\Import\Repositories\ImportRepository;
use App\ARP\Import\Repositories\DbImportRepository;

use Illuminate\Support\ServiceProvider;

class ImportProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(ImportRepository::class, function ($app) {
            return new DbImportRepository(new Import());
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
