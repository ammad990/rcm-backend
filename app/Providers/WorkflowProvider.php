<?php

namespace App\Providers;

use App\Models\Workflow;
use App\Models\WorkflowTemplate;
use App\Models\WorkflowBucket;
use App\Models\WorkflowSettings;
use App\ARP\Workflow\Repositories\WorkflowRepository;
use App\ARP\Workflow\Repositories\DbWorkflowRepository;
use App\ARP\Workflow\Repositories\WorkflowBucketRepository;
use App\ARP\Workflow\Repositories\WorkflowBuilderRepository;

use App\ARP\Workflow\Repositories\WorkflowTemplateRepository;
use App\ARP\Workflow\Repositories\DbWorkflowTemplateRepository;
use App\ARP\Workflow\Repositories\DbWorkflowBucketRepository;
use App\ARP\Workflow\Repositories\DbWorkflowBuilderRepository;
use Illuminate\Support\ServiceProvider;

class WorkflowProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(WorkflowRepository::class, function ($app) {
            return new DbWorkflowRepository(new Workflow());
        });

        $this->app->bind(WorkflowTemplateRepository::class, function ($app) {
            return new DbWorkflowTemplateRepository(new WorkflowTemplate());
        });

        $this->app->bind(WorkflowBucketRepository::class, function ($app) {
            return new DbWorkflowBucketRepository(new WorkflowBucket());
        });

        $this->app->bind(WorkflowBuilderRepository::class, function ($app) {
            return new DbWorkflowBuilderRepository(new WorkflowSettings());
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
