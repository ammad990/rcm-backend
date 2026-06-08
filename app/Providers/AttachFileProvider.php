<?php

namespace App\Providers;

use App\Models\AttachFile;

use App\ARP\AttachFile\Repositories\AttachFileRepository;
use App\ARP\AttachFile\Repositories\DbAttachFileRepository;

use Illuminate\Support\ServiceProvider;

class AttachFileProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(AttachFileRepository::class, function ($app) {
            return new DbAttachFileRepository(new AttachFile());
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
