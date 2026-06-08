<?php

namespace App\Jobs\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Notifications\WorkflowsAssignedNotification;

class WorkflowsAssignedNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $workflows;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($workflows)
    {
        $this->workflows = $workflows;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        (new WorkflowsAssignedNotification())->toMail($this->workflows);
    }
}
