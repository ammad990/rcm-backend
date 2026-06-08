<?php

namespace App\Jobs\Export;

use App\ARP\Task\Services\TaskService;
use App\ARP\Workflow\Services\WorkflowService;
use App\Exports\ReportToArrayExport;
use Carbon\Carbon;
use Auth;
use Illuminate\Bus\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Arr;

use App\ARP\Balance\Services\BalanceService;
use App\ARP\Position\Services\PositionService;
use App\ARP\Task\Services\TaskStatusesService;
use App\ARP\Facility\Repositories\FacilityRepository;

use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ReportToViewExport;
use App\Http\Requests\Report\ReportRequest;

use App\Http\Resources\Task\TaskStatuses as TaskStatusesResource;
use App\Http\Resources\Workflow\WorkflowsReport as WorkflowsReportResource;

class ExportReportJob
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * @var
     */
    private $filters;

    /**
     * @var
     */
    private $type;

    /**
     * @var
     */
    private $response;

    /**
     * @var
     */
    private $facilityRepository;

    private $reportSubName = '';
    private $timezone = 'CST';

    private $request;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($filters, $type, ReportRequest $request = null)
    {
        $this->filters = $filters;
        $this->type = $type;

        if ($request && $request->header('timezone')) {
            $this->timezone = $request->header('timezone');
        }

        $this->request = $request;

//        Auth::loginUsingId(91);
//        $this->filters['file_extension']='xlsx';
    }

    /**
     * Execute the job.
     *
     * @param BalanceService $balanceService
     * @param WorkflowService $workflowService
     * @param TaskService $taskService
     * @param FacilityRepository $facilityRepository
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function handle(BalanceService      $balanceService,
                           WorkflowService     $workflowService,
                           TaskService         $taskService,
                           FacilityRepository  $facilityRepository,
                           PositionService     $positionService,
                           TaskStatusesService $taskStatusesService)
    {

        if(!auth()->check()) {
            abort(401);
        }
        $user = auth()->user();
        $userCompany = $user->company;

        $this->facilityRepository = $facilityRepository;
        $facilities = $this->getFacilities($this->filters);

        $taskStatuses = TaskStatusesResource::collection($taskStatusesService->getStatuses($this->filters));

        config(['app.timezone' => $this->timezone]);
        $now = Carbon::now();
        $now->setTimezone('America/Chicago');
        $exported_at = $now->format('n/d/Y, g:ia');

        switch ($this->type) {
            case 'Company_Positions':
                $data = $positionService->getPositionsWithFacilityUsersForReport();
                $this->reportSubName = ' - ' . $userCompany->name;
                break;
            case 'Workflows':
                $this->filters['per_page'] = 1000000;
                if (isset($this->filters['statuses'])) {
                    $this->filters['statuses'] = explode(",", $this->filters['statuses']);
                }
                $data = $workflowService->getWorkflows($this->filters);
                $additionals = [];
                $request = $this->request;
                if ($data['is_bucket']) {
                    $additionals = [
                        'is_bucket' => $data['is_bucket'],
                        'bucket_total_balance' => $data['bucket_total_balance']
                    ];
                    unset($data['is_bucket']);
                    unset($data['bucket_total_balance']);
                    unset($data['bucket_dates']);
                    unset($data['bucket_periods']);
                }
                $data = $data->map(function ($row) use ($request, $additionals) {
                    $newData = (new WorkflowsReportResource($row))->toArray($request);
                    if (count($additionals)) {
                        $newData = array_merge($newData, $additionals);
                    }
                    return $newData;
                });
                $this->reportSubName = ' - ' . $userCompany->name;
                break;
            case 'Task_Inbox':
                $this->filters['per_page'] = 1000000;
                $this->convertFilters($this->filters, 'status_code');
                $this->convertFilters($this->filters, 'task_in');
                $data = $taskService->getTasksWithAdditionalData($this->filters, $balanceService);
                break;
            case 'AR_Aging':
                $data = $balanceService->getBalancesWithAdditionalData($this->filters);
                break;
            case 'Completed_Tasks':
                $data = $taskService->countTasksByUsers($this->filters);
                !Arr::has($this->filters, 'period') ?: $this->reportSubName = ' - Per ' . $this->filters['period'];
                break;
            case 'AR_per_Payer':
                $data = $balanceService->payerBalancesTotal($this->filters);
                break;
            case 'AR_per_Incomplete_Workflow':
            case 'AR_Buckets_per_Incomplete_Workflow':
                $data = $workflowService->workflowIncompletePerBucketsBalancesTotal($this->filters);
                break;
            case 'AR_per_Facility':
                $data = $balanceService->facilityBalancesTotal($this->filters);
                break;
            case 'AR_Incomplete_Tasks_per_Staff':
                $data = $taskService->incompleteTasksPerStaff($this->filters);
                break;
            case 'AR_Incomplete_Workflow_Per_Facility':
                $data = $workflowService->workflowIncompletePerFacilityBalancesTotal($this->filters);
                break;
            case 'AR_per_Incomplete_Task':
                $data = $taskService->taskNotDoneBalanceTotal($this->filters);
                break;
            case 'Completed_Tasks_by_Staff':
                $data = $taskService->completedTasksByStaff($this->filters);
                $this->reportSubName = ' - ' . $userCompany->name;
                break;
            case 'AR_per_Incomplete_Task_Detailed':
                $data = $taskService->taskNotDoneBalanceTotalDetailed($this->filters);
                return false;
                break;
            case 'AR_per_Incomplete_Workflow_Detailed':
            case 'AR_Buckets_per_Incomplete_Workflow_Detailed':
                $data = $workflowService->workflowIncompletePerBucketsBalancesTotalDetailed($this->filters);
                break;
            case 'AR_Incomplete_Workflow_Per_Facility_Detailed':
            case 'AR_Incomplete_Tasks_per_Staff_Detailed':
            case 'AR_per_Facility_Detailed':
            case 'AR_per_Payer_Detailed':
                return false;
                break;
        }

        if (!Arr::has($this->filters, 'file_extension')) {
            $this->filters['file_extension'] = 'csv';
        }

        $this->filters['columnSettings'] = Arr::has($this->filters, 'columnSettings') ?
            explode(",", $this->filters['columnSettings']) : [];

        $newTaskStatutes = array();
        foreach ($taskStatuses as $taskStatus) {
            $newTaskStatutes[$taskStatus->status->code] = $taskStatus;
        }
        $taskStatuses = $newTaskStatutes;

        switch ($this->type) {
            case 'Task_Inbox':
                $export = new ReportToArrayExport($data, $this->filters, $facilities, $taskStatuses, $exported_at, $this->filters['file_extension'], 'reports.' . str_replace('_', '-', strtolower($this->type)));
                break;
            default:
                $export = new ReportToViewExport($data, $this->filters, $facilities, $taskStatuses, $exported_at, $this->filters['file_extension'], 'reports.' . str_replace('_', '-', strtolower($this->type)), $this->timezone);
                break;
        }
        $fileName = str_replace('_', ' ', $this->type . $this->reportSubName) . ' - ' . $now->format('m-d-Y H-m-s') . '.' . $this->filters['file_extension'];

        $this->response = Excel::download($export, $fileName);
    }

    /**
     * @return mixed
     */
    public function getResponse()
    {
        return $this->response;
    }

    private function getFacilities($filters)
    {
        if (Arr::has($filters, 'facilities')) {
            $facilities = $this->facilityRepository->getByIds($filters['facilities']);
        } else {
            return 'all';
        }
        $facilities = $facilities->pluck('name', 'code')->toArray();
        $facilitiesStr = implode(',',
            array_map(function ($k, $v) {
                return " $v ($k)";
            },
                array_keys($facilities),
                array_values($facilities)));
        return $facilitiesStr;
    }

    private function convertFilters(&$filters, $key)
    {
        if (Arr::has($filters, $key)) {
            $filters[$key] = preg_replace("/[^A-Za-z0-9()-_$\/., ]/", '', trim(strip_tags($filters[$key])));
            $filters[$key] = str_replace(array('[', ']'), '', $filters[$key]);
            $filters[$key] = explode(',', $filters[$key]);
        }
    }
}
