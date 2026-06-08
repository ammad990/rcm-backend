<?php

namespace App\Http\Controllers\WEB;

use App\Models\User;

use App\Models\EmailTemplate;
use App\Http\Controllers\Controller;
use Auth;
use App\Mail\StatisticsMail;
use App\Mail\TestMail;

use App\ARP\Statistics\QuickChartStatistics;
use App\ARP\Task\Services\TaskService;
use App\ARP\Workflow\Services\WorkflowService;
use App\ARP\Facility\Services\FacilityService;
use App\Mail\TaskDueDateMail;
use App\Models\Company;
use App\Models\Task;
use App\Notifications\TaskDueDateNotification;
use Exception;

class TestMails extends Controller
{
    /**
     * @var TaskRepository
     */
    protected $taskService;

    /**
     * @var WorkflowService
     */
    protected $workflowService;

    /**
     * @var QuickChartStatistics
     */
    protected $quickChartStatistics;

    /**
     * TestMails constructor.
     */
    public function __construct(TaskService $taskService,
                                WorkflowService $workflowService,
                                QuickChartStatistics $quickChartStatistics,
                                FacilityService $facilityService)
    {
        $this->taskService = $taskService;
        $this->workflowService = $workflowService;
        $this->quickChartStatistics = $quickChartStatistics;
        $this->facilityService = $facilityService;
    }

    public function statistics()
    {
        $emailTemplate = EmailTemplate::firstWhere(['name' => 'Dashboard Statistics']);
        $user = User::find(91);
        Auth::login($user);
        $ARTotalSum = $this->workflowService->workflowNotArchivedBalancesTotalSum();
        $countTasksByUsers = $this->taskService->countTasksByUsers(['period' => 'week'])->take(10);
        $charts = $this->quickChartStatistics->getCharts();
//        $charts = [
//          "AR per Incomplete Workflow" => "http://localhost/storage/statistics/1617183977648uaKbQke.png",
//          "AR Buckets per Incomplete Workflow" => "http://localhost/storage/statistics/16171839781dyHnqqTqY.png",
//          "AR (incomplete Workflow) per Facility" => "http://localhost/storage/statistics/1617183982eAbMuNVUdz.png",
//          "AR per Facility" => "http://localhost/storage/statistics/1617183982EKZOqCeKGK.png",
//          "AR($) in Incomplete Tasks, per Staff" => "http://localhost/storage/statistics/1617183994z9xYSjA1ZW.png",
//          "Count of Incomplete Tasks, per Staff" => "http://localhost/storage/statistics/1617184007sLzBcTI7io.png",
//          "AR per Payer" => "http://localhost/storage/statistics/1617184008WsMQUa3qvR.png",
//          "AR per Incomplete Task" => "http://localhost/storage/statistics/1617184008KcqxBWsFlT.png",
//        ];
        $facilities = $this->facilityService->getFacilities(['enabled' => 1]);
        Auth::logout();

        $email = new StatisticsMail($emailTemplate, $user, $ARTotalSum, $charts, $countTasksByUsers, $facilities);
        return $email->render();
    }

    public function dueDate()
    {
        $company = Company::whereExternalId(36)->first();
        $days = 3;
        $eager = ['workflow:id,name,workflow_template_id', 'payer:id,desc', 'payerType:id,name', 'employee:id,first_name,last_name', 'resident:id,resident_id,first_name,last_name', 'balance', 'taskFacility:id,name'];
        $tasks = Task::with($eager)
        ->whereHas('resident', function ($query) use ($company){
            $query->where('residents.company_id', $company->id);
        })->where('tasks.state', Task::STATE_ACTIVE)
        ->orderBy('id', 'desc')->limit(15)->get();
        $emailTemplate = $this->getEmailTemplate();
        $emailTemplate->subject = $emailTemplate->subject.' '. $days;

        $owner = User::first();
        $email = new TaskDueDateMail($emailTemplate, $tasks, $owner, $days, $company);
        return $email->render();
    }

    private function getEmailTemplate()
    {
        $emailTemplate = EmailTemplate::firstWhere(['name' => 'Tasks due date']);
        if(!$emailTemplate){
            throw new Exception(__('exception.absent_email_template'), '404');
        }
        return $emailTemplate;
    }
}
