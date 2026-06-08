<?php

namespace App\Jobs\Notifications;

use App\Models\User;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use Carbon\Carbon;
use App\Notifications\StatisticsNotification;
use Illuminate\Support\Facades\Notification;

class StatisticsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $now = Carbon::now('CST');
//        $now = Carbon::createFromFormat("Y-m-d H:i:s", '2021-03-15 07:02:06');
        $this->sendNotifications(User::STATISTICS_SUBSCRIPTION_DAILY);
        !$now->isMonday() ? : $this->sendNotifications(User::STATISTICS_SUBSCRIPTION_WEEKLY);
        !$now->isLastOfMonth() ? : $this->sendNotifications(User::STATISTICS_SUBSCRIPTION_MONTHLY);
    }

    /**
     * @param $subscriptionType
     */
    public function sendNotifications($subscriptionType)
    {
        $users = User::where('statistics_subscription', $subscriptionType)
            ->whereNotNull('company_id')
            ->get();
        (new StatisticsNotification($subscriptionType))->toMail($users);
    }
}
