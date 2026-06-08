<?php

namespace app\Providers;

use App\Models\Note;

use App\ARP\Notification\Repositories\NotificationRepository;
use App\ARP\Notification\Repositories\DbNotificationRepository;

use Illuminate\Support\ServiceProvider;

class NotificationProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(NotificationRepository::class, function ($app) {
            return new DbNotificationRepository(new Note());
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
