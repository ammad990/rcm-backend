<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

use App\Events\UpdatedWorkflowTemplateRulesEvent;
use Illuminate\Support\Facades\Notification;
use App\Notifications\SlackNotification;
use Auth;

class SendUpdatedWorkflowTemplateRulesNotificationListener
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {

    }

    /**
     * Handle the event.
     *
     * @param UpdatedWorkflowTemplateRulesEvent $event
     */
    public function handle(UpdatedWorkflowTemplateRulesEvent $event)
    {
        Notification::route('slack', env('SLACK_HOOK'))
            ->notify(new SlackNotification(
                ">`Company:` *".$event->user->company ? $event->user->company->name : ''."*\n>`Changed:` rules for the Workflow Template: _".$event->workflowTemplate->name."_"));
    }
}
