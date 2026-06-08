<?php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

use App\Events\UpdatedWorkflowTemplateRulesEvent;
use App\Events\CreatedTaskOwnerRuleEvent;
use App\Events\UpdatedTaskOwnerRuleEvent;

use App\Listeners\SendUpdatedWorkflowTemplateRulesNotificationListener;
use App\Listeners\SendCreatedTaskOwnerRuleNotificationListener;
use App\Listeners\SendUpdatedTaskOwnerRuleNotificationListener;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],

        UpdatedWorkflowTemplateRulesEvent::class => [
            SendUpdatedWorkflowTemplateRulesNotificationListener::class,
        ],

        CreatedTaskOwnerRuleEvent::class => [
            SendCreatedTaskOwnerRuleNotificationListener::class,
        ],
        UpdatedTaskOwnerRuleEvent::class => [
            SendUpdatedTaskOwnerRuleNotificationListener::class,
        ],

    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        //
    }
}
