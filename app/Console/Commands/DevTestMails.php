<?php

namespace App\Console\Commands;

use App\Models\TaskStatuses;
use App\Models\Workflow;
use App\Models\Facility;
use App\Models\Task;
use App\Models\User;
use App\Models\Company;

use App\Notifications\AccessToCompanyNotification;
use Illuminate\Support\Facades\Notification;
use App\Notifications\WorkflowAssignedNotification;
use App\Notifications\TaskAssignedNotification;
use App\Notifications\WorkflowsAssignedNotification;
use App\Notifications\TaskDueDateNotification;
use App\Notifications\SlackNotification;
use App\Notifications\NewFacilityNotification;
use App\Notifications\StatisticsNotification;
use App\Notifications\WelcomeResetPasswordNotification;
use App\Notifications\ResetPasswordNotification;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Auth;


class DevTestMails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:mails';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $eagerLoading = ['workflow:id,name,workflow_template_id', 'payer:id,desc', 'payerType:id,name', 'employee:id,first_name,last_name', 'resident:id,resident_id,first_name,last_name', 'balance', 'taskFacility:id,name'];
        $tasks = Task::with($eagerLoading)->whereIn('id', [3833001, 3847098, 3847088, 3847123, 3916601, 3852118, 3852145, 3910466, 3847456])->get();
        $company_id = $tasks[0]->company_id ?? 66;
        $company = Company::whereId($company_id)->first(['id', 'name', 'external_id']);
        $tasksGroupedBy = $tasks->groupBy('owner_id');
        (new TaskDueDateNotification(3, $company))->toMail($tasksGroupedBy);

        //        Auth::loginUsingId(137);
        //        (new TaskAssignedNotification())->toMail(Task::find(110237));

        //        $workflows = Workflow::whereIn('id', [25937,25976])->get();
        //        (new WorkflowsAssignedNotification())->toMail($workflows);
        //
        //        (new WorkflowAssignedNotification())->toMail( Workflow::find(25937));
        //        (new WorkflowAssignedNotification())->toMail( Workflow::find(652));

        //        new NewFacilityNotification(Facility::find(20));

        //        $users = User::whereIn('id', [91,137])->get();
        //        (new StatisticsNotification(1))->toMail($users);

        //        Auth::loginUsingId(137);
        //        $data = [
        //            'topic' => 'topic',
        //            'category' => 'category',
        //            'details' => 'details'
        //        ];
        //        app('App\ARP\Support\Services\SupportService')->storeForm($data);


        //        User::find(137)->notify(new WelcomeResetPasswordNotification('Password123'));

        //        User::find(137)->notify(new ResetPasswordNotification());

        //        User::find(509)->notify(new AccessToCompanyNotification(Company::find(1)));

        //        (new SlackNotification())->toSlack('111');
        //        Notification::route('slack', env('SLACK_HOOK'))
        //            ->notify(new SlackNotification('11111'));
    }
}
