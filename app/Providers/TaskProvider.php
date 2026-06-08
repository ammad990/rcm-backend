<?php

namespace App\Providers;

use App\Models\Task;
use App\Models\Log;
use App\Models\TaskOwnerRule;
use App\Models\CompanyTaskStatuses;

use App\ARP\Task\Repositories\TaskRepository;
use App\ARP\Task\Repositories\DbTaskRepository;

use App\ARP\Task\Repositories\LogRepository;
use App\ARP\Task\Repositories\DbLogRepository;

use App\ARP\Task\Repositories\TaskStatusesRepository;
use App\ARP\Task\Repositories\DbTaskStatusesRepository;

use App\ARP\Task\Repositories\TaskOwnerRuleRepository;
use App\ARP\Task\Repositories\DbTaskOwnerRuleRepository;

use Illuminate\Support\ServiceProvider;

class TaskProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(TaskRepository::class, function ($app) {
            return new DbTaskRepository(new Task());
        });

        $this->app->bind(LogRepository::class, function ($app) {
            return new DbLogRepository(new Log());
        });

        $this->app->bind(TaskStatusesRepository::class, function ($app) {
            return new DbTaskStatusesRepository(new CompanyTaskStatuses());
        });

        $this->app->bind(TaskOwnerRuleRepository::class, function ($app) {
            return new DbTaskOwnerRuleRepository(new TaskOwnerRule());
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
