<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

use App\Events\UpdatedTaskOwnerRuleEvent;
use Illuminate\Support\Facades\Notification;
use App\Notifications\SlackNotification;
use Auth;

class SendUpdatedTaskOwnerRuleNotificationListener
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
     * @param UpdatedTaskOwnerRuleEvent $event
     */
    public function handle(UpdatedTaskOwnerRuleEvent $event)
    {
        Notification::route('slack', env('SLACK_HOOK'))
            ->notify(new SlackNotification(
                ">`Company:` *".Auth::user()->company->name."*\n>`Updated:` Task Owner Rule: _".$event->taskOwnerRule->name."_"));
    }
}
