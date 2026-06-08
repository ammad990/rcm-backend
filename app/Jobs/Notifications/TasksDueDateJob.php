<?php

namespace App\Jobs\Notifications;

use App\Models\Company;
use App\Models\Task;
use App\Models\TaskStatuses;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use Carbon\Carbon;
use App\Notifications\TaskDueDateNotification;
use App\ARP\Task\Services\TaskStatusesService;

class TasksDueDateJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * @var TaskStatusesService
     */
    protected $taskStatusesService;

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
    public function handle(TaskStatusesService $taskStatusesService)
    {
        $this->taskStatusesService = $taskStatusesService;

        $this->sendNotifications(3);
        $this->sendNotifications(0);

    }

    private function sendNotifications($days)
    {
        $companies = Company::all();
        $eagerLoading = ['workflow:id,name,workflow_template_id', 'payer:id,desc', 'payerType:id,name', 'employee:id,first_name,last_name', 'resident:id,resident_id,first_name,last_name', 'balance', 'taskFacility:id,name'];
        $companies->each(function ($company) use ($days, $eagerLoading){
            $tasks = Task::with($eagerLoading)->whereHas('resident', function ($query) use ($company){
                    $query->where('residents.company_id', $company->id);
                })
                ->where('tasks.due_date', Carbon::now()->addDay($days)->toDateString())
                ->whereIn('tasks.status', $this->taskStatusesService->getStatusCodesByCategory(TaskStatuses::STATUS_CATEGORY_NOT_DONE, $company->id, true))
                ->where('tasks.state', Task::STATE_ACTIVE)
                ->get();
            $tasksGroupedBy = $tasks->groupBy('owner_id');
            (new TaskDueDateNotification($days, $company))->toMail($tasksGroupedBy);
        });

    }
}
