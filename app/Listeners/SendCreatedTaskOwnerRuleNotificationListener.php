<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

use App\Events\CreatedTaskOwnerRuleEvent;
use Illuminate\Support\Facades\Notification;
use App\Notifications\SlackNotification;
use Auth;

class SendCreatedTaskOwnerRuleNotificationListener
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param CreatedTaskOwnerRuleEvent $event
     */
    public function handle(CreatedTaskOwnerRuleEvent $event)
    {
        //Only send the alert when the rule is not implemented (awaiting implementation)
        if($event->taskOwnerRule->awaiting_implementation){
            Notification::route('slack', env('SLACK_HOOK'))
                ->notify(new SlackNotification(
                    ">`Company:` *".Auth::user()->company->name."*\n>`Created:` Task Owner Rule _".$event->taskOwnerRule->name."_"));
        }
    }
}
