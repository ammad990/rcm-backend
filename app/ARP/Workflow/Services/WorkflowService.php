<?php

namespace App\ARP\Workflow\Services;

use App\Imports\AbstractReportImport;
use App\Imports\KleinCensusReportImport;
use App\Imports\PCCUBClaimsNotGeneratedReportImport;
use App\Imports\PCCUBClaimsStuckInTrialsReportImport;
use App\Imports\OptimaTherapyReportImport;
use App\Imports\PCCUBClaimsInEditSubmitReportImport;
use App\Imports\ActionSummaryReportImport;
use App\Imports\ARAgingReportImport;
use App\Imports\CentralReachContactsReportImport;
use App\Imports\DetailedCensusNewReportImport;
use App\Imports\ResidentListReportImport;
use App\Models\Facility;
use App\Models\Staff;
use App\Models\Task;
use App\Models\Balance;
use App\Models\Resident;
use App\Models\Company;
use App\Models\WorkflowLog;
use App\Models\WorkflowTemplate;
use App\Models\Workflow;
use App\Models\TaskTemplate;
use App\Models\TaskStatuses;
use App\Models\WorkflowDevelopmentRule;
use App\Models\Report;
use App\Models\WorkflowBucket;
use App\Models\payerType;
use App\Models\payer;
use App\Models\UserPermission;
use App\Models\Log as LogModel;
use App\ARP\Balance\Repositories\BalanceRepository;
use App\ARP\Workflow\Repositories\WorkflowRepository;
use App\ARP\Workflow\Repositories\WorkflowBucketRepository;
use App\ARP\Workflow\Repositories\WorkflowTemplateRepository;
use App\ARP\Task\Repositories\TaskRepository;
use App\ARP\Task\Services\TaskService;
use App\ARP\Task\Services\TaskStatusesService;
use App\ARP\Workflow\Services\WorkflowBuilderService;
use App\Helpers\Util;

use App\Traits\TableFilters;
use App\Traits\DateTrait;

use Carbon\Carbon;
use Illuminate\Support\Arr;
use Cache;
use Auth;
use App\Notifications\WorkflowAssignedNotification;
use DateTime;
use App\ARP\Company\Services\CompanyService;
use Illuminate\Support\Facades\Log;
use App\ARP\Resident\Repositories\DbResidentRepository;
use App\Models\BalanceBadges;
use App\Models\BucketDetail;
use App\Models\BucketNotes;
use App\Models\ColorLabel;
use App\Models\ColorLabelChangeLog;
use App\Models\Note;
use App\Models\ResidentInfo;
use Illuminate\Support\Facades\DB;

class WorkflowService
{
    use TableFilters, DateTrait;

    /**
     * @var BalanceRepository
     */
    protected $balanceRepository;

    /**
     * @var WorkflowRepository
     */
    protected $workflowRepository;

    /**
     * @var TaskService
     */
    protected $taskService;

    /**
     * @var TaskStatusesService
     */
    protected $taskStatusesService;
    /**
     * @var WorkflowBuilderService
     */
    protected $workflowBuilderService;

    /**
     * @var TaskRepository
     */
    protected $taskRepository;

    /**
     * @var WorkflowTemplateRepository
     */
    protected $workflowTemplateRepository;

    /**
     * @var WorkflowLogService
     */
    protected $workflowLogService;
    /**
     * @var WorkflowTemplateRepository
     */
    protected $workflowBucketRepository;
    /**
     * @var
     */
    private $importData = ['description' => ''];

    /**
     * @var bool
     */
    private $businessRulesState = false;

    /**
     * @var bool
     */
    private $developmentRulesState = false;
    /**
     * @var int|null
     */
    private $bucketId;
    /**
     * @var int|null
     */
    private $bucketType;
    /**
     * @var array|null
     */
    private $sumByColumns;
    /**
     * @var array|null
     */
    private $rowsCollection;
    /**
     * @var int|null
     */
    private $payerId;
    /**
     * @var int|null
     */
    private $payerTypeId;
    /**
     * @var int|null
     */
    private $staffId;
    /**
     * @var array|null
     */
    public $rulesMatch;
    /**
     * @var bool
     */
    private $isTestWorkflow = false;

    /** @var DbResidentRepository $residenceRepository */
    protected $residenceRepository;

    /**
     * WorkflowService constructor.
     * @param BalanceRepository $balanceRepository
     * @param WorkflowRepository $workflowRepository
     * @param WorkflowTemplateRepository $workflowTemplateRepository
     * @param TaskService $taskService
     * @param TaskRepository $taskRepository
     * @param TaskStatusesService $taskStatusesService
     */
    public function __construct(BalanceRepository          $balanceRepository,
                                WorkflowRepository         $workflowRepository,
                                WorkflowTemplateRepository $workflowTemplateRepository,
                                TaskService                $taskService,
                                TaskRepository             $taskRepository,
                                WorkflowBucketRepository   $workflowBucketRepository,
                                WorkflowLogService         $workflowLogService,
                                WorkflowBuilderService     $workflowBuilderService,
                                TaskStatusesService        $taskStatusesService,
                                DbResidentRepository       $residentRepository)
    {
        $this->balanceRepository = $balanceRepository;
        $this->workflowRepository = $workflowRepository;
        $this->workflowTemplateRepository = $workflowTemplateRepository;
        $this->workflowBucketRepository = $workflowBucketRepository;
        $this->taskService = $taskService;
        $this->taskRepository = $taskRepository;
        $this->taskStatusesService = $taskStatusesService;
        $this->workflowLogService = $workflowLogService;
        $this->workflowBuilderService = $workflowBuilderService;
        $this->residenceRepository = $residentRepository;
    }

    public function getCompanyId($companyId = null)
    {
        $companyId = $companyId ? $companyId : Auth::user()->company_id;
        $company = Company::where('id', $companyId)->first();
        $companyId = $company->external_id;
        return $companyId;
    }

    /**
     * @param array $filters
     * @return mixed
     */
    public function getWorkflows($filters = [])
    {
        $companyId = auth()->user()->company_id;
        $filters = $this->prepareFilters($filters);
        $filters = $this->processStatusesFilter($filters);

        if (!Arr::has($filters, 'workflow_name')) {
            $filters['workflow_name'] = $this->workflowTemplateRepository->getNames($companyId)->first();
        }

        $workflowTemplate = WorkflowTemplate::whereCompanyId($companyId);

        if(Arr::has($filters, 'workflow_id')){
            $workflowTemplate->whereId($filters['workflow_id'][0]);
        }else{
            $workflowTemplate->where('name', 'like', "%".$filters['workflow_name']."%");
        }
        $workflowTemplate = $workflowTemplate->first();

        if ($workflowTemplate) {
            $filters['workflow_name'] = $workflowTemplate->name;
        }

        if (Arr::has($filters, 'statuses') && (!$workflowTemplate || !TaskTemplate::where('workflow_template_id', $workflowTemplate->id)->count())) {
            unset($filters['statuses']);
        }

        if ($workflowTemplate) {
            $activeTasks = $this->workflowRepository->getActiveTasksCount($workflowTemplate->id);
            if ($activeTasks > 0) {
                $filters['task_state'] = Task::STATE_ACTIVE;
            }
            $this->workflowRepository->setWorkflowAttachTo($workflowTemplate->attached_to);
        }

        if (Arr::has($filters, 'due_date_in') && !empty($filters['due_date_in'])) {
            if (is_string($filters['due_date_in'])) {
                $filters['due_date_in'] = json_decode($filters['due_date_in'], true);
            }
        }

        return $this->workflowRepository->fetchAllForRole($filters);
    }

    /**
     * @param array $filters
     * @return mixed
     */
    public function getTotalWorkflows($filters = [])
    {

        $filters = $this->prepareFilters($filters);
        if (!Arr::has($filters, 'workflow_name')) {
            $filters['workflow_name'] = $this->workflowTemplateRepository->getNames(Auth::user()->company_id)->first();
            $filters['workflow_name'] = $filters['workflow_name']['name'];
        }
        if (Arr::has($filters, 'statuses')) {
            $workflowTemplate = $this->workflowTemplateRepository->getWhere([
                'name' => $filters['workflow_name'],
                'id' => $filters['workflow_id'],
                'company_id' => Auth::user()->company_id
            ]);
            if (!$workflowTemplate || !TaskTemplate::where('workflow_template_id', $workflowTemplate->id)->count())
                unset($filters['statuses']);
        }

        if (Arr::has($filters, 'workflow_id')) {
            $workflowTemplate = $this->workflowTemplateRepository->fetchAll(['workflow_id' => [$filters['workflow_id'][0]]])->first();
        } else {
            $workflowTemplate = $this->workflowTemplateRepository->fetchAll(['search' => [$filters['workflow_name']]])->first();
        }
        if ($workflowTemplate) {
            $taskTemplates = $workflowTemplate->taskTemplates();
            if ($taskTemplates && $taskTemplates->count()) {
                $filters['task_state'] = Task::STATE_ACTIVE;
            }
        }

        return $this->workflowRepository->getTotalWorkflowsBalances($filters);
    }

    public function processStatusesFilter($filters) {
        //-2 - Not Yet Triggered, -1 - Deleted (Statuses)
        $not_triggered_status_code = (string) TaskStatuses::STATUS_NOT_YET_TRIGGERED['id'] ?? "-2";
        $deleted_status_code = TaskStatuses::STATUS_DELETED['id'] ?? "-1";
        if(Arr::has($filters, 'statuses')) {
            $not_triggered_status = false;
            $statuses = [];
            foreach($filters["statuses"] as $k => $status){
                if($status == $not_triggered_status_code){
                    $not_triggered_status = true;
                }else{
                    $statuses[] = $status;
                }
            }
            if(!empty($statuses)){
                $filters['statuses'] = $statuses ? $statuses : null;
            }else{
                unset($filters['statuses']);
            }
            $filters['not_triggered_status'] = $not_triggered_status;
        }

        if(Arr::has($filters, 'tasks')) {
            $tasks = $filters["tasks"];
            foreach($tasks as $k => $task){
                $task_statuses = $task["statuses"];
                $task_statuses = array_diff($task_statuses, [$deleted_status_code, $not_triggered_status_code]);
                $tasks[$k]["statuses"] = $task_statuses;
                $tasks[$k]["deleted_status"] = in_array($deleted_status_code, $task["statuses"]);
                $tasks[$k]["not_triggered_status"] = in_array($not_triggered_status_code, $task["statuses"]);
            }
            $filters["tasks"] = $tasks;
        }
        return $filters;
    }

    /**
     * @param array $filters
     * @return mixed
     */
    public function getWorkflowsByBalance($filters = [])
    {
        $workflows = $this->workflowRepository->fetchAllForBalance($filters);
        $currentUser = auth()->user();
        $records = $workflows->map(function ($flow) use ($currentUser) {
            $tasks = $this->getTasks($flow->id);
            $canModify = $this->userCanDeleteWorkflow($flow->user_id);
            return [
                'id' => $flow->id,
                'name' => $flow->name,
                'description' => $flow->description,
                'balance_id' => $flow->balance_id,
                'bucket_id' => $flow->bucket_id,
                'tasks' => $tasks,
                'user_id' => $flow->user_id,
                'can_modify' => $canModify,
            ];
        })->toArray();

        return $records;
    }

    /**
     * @param workflowId
     * @return mixed
     */
    public function getTasks($workflowId)
    {
        $taskData = [];
        $tasks = $workflowId ?
            Task::where(['workflow_id' => $workflowId, 'state' => Task::STATE_ACTIVE])->orderBy('order')->with('owner')->get() : null;
        $tasks->map(function ($task) use (&$taskData) {
            $taskData[] = [
                'id' => $task->id,
                'name' => $task->name,
                'order' => $task->order,
                'due_date' => $task->due_date,
                'status' => $task->status,
                'owner_first_name' => $task->owner->first_name,
                'owner_last_name' => $task->owner->last_name,
                'owner_deleted_at' => $task->owner->deleted_at,
            ];
        });
        return $taskData;
    }

    /**
     * @param $balanceIds
     * Goal here is to delete all workflows associated to deleted balances.
     * Bucket | Balance | Payer | Payer Type | Facility
     * Used chunks to limit 10 for Multiple Buckets attached to Balances
     */
    public function moveToArchive($balanceIds)
    {
        $balanceIdsArray = $balanceIds->toArray();
        $chunks = array_chunk($balanceIdsArray, 10);
        foreach ($chunks as $chunk) {
            $archivedBalanceWorkflows = $this->workflowRepository->toArchiveByBalances($chunk);
            $archivedBucketWorkflows = $this->workflowRepository->toArchiveByBuckets($chunk);
            $archivedWorkflows = array_merge(
                $archivedBalanceWorkflows->pluck('id')->toArray(),
                $archivedBucketWorkflows->pluck('id')->toArray()
            );
            $this->taskRepository->toArchiveByWorkflows($archivedWorkflows);
        }
    }

    /**
     * @param array $balanceIdsArray
     * @param $companyId
     */
    public function archiveTasksByBalanceIds(array $balanceIdsArray, $companyId){
        $this->taskRepository->toArchiveByBalanceIds($balanceIdsArray, $companyId);
    }

    public function archiveTasksByDeletedBalanceIds($companyId)
    {
        $this->taskRepository->toArchiveTasksByDeletedBalanceIds($companyId);
    }

    /**
     * @param $balanceId
     */
    public function destroyWorkflow($id)
    {
        $archivedWorkflows = $this->workflowRepository->toArchiveById($id);
        $workflowIds = $archivedWorkflows->pluck('id')->toArray();
        $this->taskRepository->toArchiveByWorkflows($workflowIds);
        $this->workflowLogService->createNewWorkflowLog($id, WorkflowLog::EVENT_DELETED);
    }

    public function destroyWorkflowsBulk(array $workflowIds)
    {
        if (empty($workflowIds)) {
            return;
        }
        $archivedWorkflowIds = $this->workflowRepository->toArchiveBulk($workflowIds);
        $this->taskRepository->toArchiveBulkByWorkflows($archivedWorkflowIds);
        $this->workflowLogService->createBulkWorkflowLogs($archivedWorkflowIds, WorkflowLog::EVENT_DELETED);
    }

    /**
     * @param $residentId
     * @param $workflowName
     * @param $companyId
     * @param null $description
     * @throws \Exception
     */
    public function createWorkflowManualForResident($residentId, $workflowName, $companyId, $description = Null)
    {
        $template = $this->workflowTemplateRepository->getWhere(['name' => $workflowName, 'attached_to' => WorkflowTemplate::ATTACHED_TO_RESIDENT, 'company_id' => $companyId]);
        $resident = Resident::find($residentId);
        $this->importData['description'] = Util::sanitizeHtml($description);
        $workflow = $this->createWorkflow($template, $companyId, $residentId, Null, $resident->facility_id);
        (new WorkflowAssignedNotification())->toMail($workflow);
    }

    /**
     * @param $balanceId
     * @param $workflowName
     * @param $companyId
     * @param null $description
     * @throws \Exception
     */
    public function createWorkflowManualForBalance($balanceId, $workflowName, $companyId, $description = Null, $bucketType = Null, $workflowId = Null)
    {
        $destroy = false;
        if ($bucketType && $bucketType != 'balance') {
            $this->createWorkflowManualForBucket($balanceId, $workflowName, $companyId, $description, $bucketType, $workflowId);
            return;
        }
        $template = $this->workflowTemplateRepository->getWhere(['name' => $workflowName, 'attached_to' => WorkflowTemplate::ATTACHED_TO_BALANCE, 'company_id' => $companyId]);
        $balance = Balance::find($balanceId);
        $resident = Resident::find($balance->resident_id);
        $this->importData['description'] = Util::sanitizeHtml($description);
        if ($workflowId) {
            $destroy = true;
        }
        if ($destroy) {
            $this->destroyWorkflow($workflowId);
        }
        $workflow = $this->createWorkflow($template, $companyId, $resident->id, $balance->id, $resident->facility_id);
        (new WorkflowAssignedNotification())->toMail($workflow);
    }

    /**
     * @param $balanceId
     * @param $workflowName
     * @param $companyId
     * @param null $description
     * @throws \Exception
     */
    public function createWorkflowManualForBucket($balanceId, $workflowName, $companyId, $description = Null, $bucketType = Null, $workflowId = Null)
    {
        $this->bucketType = $bucketType;
        $destroy = false;
        if ($workflowId) {
            $this->bucketId = $this->workflowRepository->getWorkflowById($workflowId)['bucket_id'];
            $destroy = true;
        } else {
            $bucketAttached = $this->getWorkflowBucket($balanceId, $bucketType);
            $workflowBucket = $bucketAttached ? $bucketAttached : $this->createWorkflowBucket($balanceId, $bucketType, $companyId);
            $this->bucketId = $workflowBucket->id;
        }
        $template = $this->workflowTemplateRepository->getWhere(['name' => $workflowName, 'attached_to' => WorkflowTemplate::ATTACHED_TO_BUCKET, 'company_id' => $companyId]);
        $balance = Balance::find($balanceId);
        $resident = Resident::find($balance->resident_id);
        $this->importData['description'] = Util::sanitizeHtml($description);
        if ($destroy) {
            $this->destroyWorkflow($workflowId);
        }
        $workflow = $this->createWorkflow($template, $companyId, $resident->id, $balance->id, $resident->facility_id);
        (new WorkflowAssignedNotification())->toMail($workflow);
    }

    /**
     * @param $report
     * @param $currentRow
     * @param $workflowTemplates
     * @param $companyId
     * @param $resident
     * @param $facility
     * @param null $balance
     * @param array|null $sumByColumns
     */
    public function createWorkflowOnImport($report, $currentRow, $workflowTemplates, $companyId, $resident, $facility, $balance = Null, array $sumByColumns = null, $rows = null, $payer = null, $payerType = null, $staff = null)
    {
        $this->importData = [
            'report' => $report,
            'facility' => $facility,
            'currentRow' => $currentRow,
            'workflow_templates' => $workflowTemplates,
            'resident' => $resident,
            'balance' => $balance,
            'description' => Null,
            'bucket' => Null,
            'payer' => $payer,
            'payerType' => $payerType,
            'staff' => $staff,
        ];

        $facilityId = $facility->id;
        $residentId = $resident->id;
        $balanceId = $balance ? $balance->id : null;
        $payerId = $payer ? $payer->id : null;
        $payerTypeId = $payerType ? $payerType->id : null;
        $staffId = $staff ? $staff->id : null;
        $this->sumByColumns = $sumByColumns;
        $this->rowsCollection = collect($rows);
        $isRulesOneTimeTrue = false;
        $this->importData['workflow_templates']->each(function ($template, $key) use ($facilityId, $residentId, $balanceId, $companyId, &$isRulesOneTimeTrue, $payerId, $payerTypeId, $staffId) {
            switch ($template->attached_to) {
                case WorkflowTemplate::ATTACHED_TO_RESIDENT:
                    Log::info("System - Workflow - Trigger - Creating workflow attached to resident on import by system", ['template_id' => $template->id, 'triggered_by' => 'system']);
                    $this->createWorkflowsAttachedToResident($template, $facilityId, $residentId, $balanceId, $companyId, $isRulesOneTimeTrue);
                    break;
                case WorkflowTemplate::ATTACHED_TO_BALANCE:
                    Log::info("System - Workflow - Trigger - Creating workflow attached to balance on import by system", ['template_id' => $template->id, 'triggered_by' => 'system']);
                    $this->createWorkflowsAttachedToBalance($template, $facilityId, $residentId, $balanceId, $companyId, $isRulesOneTimeTrue);
                    break;
                case WorkflowTemplate::ATTACHED_TO_BUCKET:
                    Log::info('System - Workflow - Trigger - Creating workflow attached to bucket on import by system', ['template_id' => $template->id, 'triggered_by' => 'system']);
                    $this->createWorkflowsAttachedToBucket($template, $facilityId, $residentId, $balanceId, $companyId, $isRulesOneTimeTrue);
                    break;
                case WorkflowTemplate::ATTACHED_TO_FACILITY:
                    Log::info('System - Workflow - Trigger - Creating workflow attached to facility on import by system', ['template_id' => $template->id, 'triggered_by' => 'system']);
                    $this->createWorkflowsAttachedToFacility($template, $facilityId, $residentId, $balanceId, $companyId, $isRulesOneTimeTrue);
                    break;
                case WorkflowTemplate::ATTACHED_TO_PAYER:
                    Log::info('System - Workflow - Trigger - Creating workflow attached to payer on import by system', ['template_id' => $template->id, 'payer_id' => $payerId, 'triggered_by' => 'system']);
                    $this->createWorkflowsAttachedToPayer($template, $facilityId, $residentId, $balanceId, $companyId, $isRulesOneTimeTrue, $payerId);
                    break;
                case WorkflowTemplate::ATTACHED_TO_PAYERTYPE:
                    Log::info('System - Workflow - Trigger - Creating workflow attached to payer type on import by system', ['template_id' => $template->id, 'payerType_id' => $payerTypeId, 'triggered_by' => 'system']);
                    $this->createWorkflowsAttachedToPayerType($template, $facilityId, $residentId, $balanceId, $companyId, $isRulesOneTimeTrue, $payerTypeId);
                    break;
                case WorkflowTemplate::ATTACHED_TO_STAFF:
                    Log::info('System - Workflow - Trigger - Creating workflow attached to staff on import by system', ['template_id' => $template->id, 'staff_id' => $staffId, 'triggered_by' => 'system']);
                    $this->createWorkflowsAttachedToStaff($template, $facilityId, $residentId, $balanceId, $companyId, $isRulesOneTimeTrue, $staffId);
            }
        });
    }

    /**
     * @param $facilityId
     * @param $residentId
     * @param $companyId
     */
    private function createWorkflowsAttachedToResident($template, $facilityId, $residentId, $balanceId, $companyId, $isRulesOneTimeTrue)
    {
        $this->importData['template'] = $template;
        $this->businessRulesState = false;
        $this->developmentRulesState = false;
        $this->checkBusinessRules($template->business_rules);
        $this->generateWorkflowDescription($template->code);
        //Replace development rule based on custom rules defined in template
        if ($template->development_rules !== null && Arr::has($template->development_rules, 'override') && $template->development_rules['override'] == true) {
            $workflowTemplate = WorkflowTemplate::where('code', (int)$template->development_rules['code'])->first();
            if ($workflowTemplate) {
                $this->checkDevelopmentRulesFromDB($workflowTemplate, $workflowTemplate->attached_to, $template->development_rules['rules'], $template->development_rules);
            }
        } else {
            $this->customUpdateDetails();
            $this->checkDevelopmentRules($template, 'Resident');
        }
        if ($this->importData['report']->code == Report::OPTIMA_THERAPY_REPORT_CODE && !$this->importData['description']) {
            return;
        }
        if ($this->businessRulesState && $this->developmentRulesState) {
            $this->bucketId = null;
            $this->createWorkflow($template, $companyId, $residentId, Null, $facilityId, false);
        }
    }

    /**
     * @param $facilityId
     * @param $residentId
     * @param $companyId
     */
    private function createWorkflowsAttachedToFacility($template, $facilityId, $residentId, $balanceId, $companyId, $isRulesOneTimeTrue)
    {
        $this->importData['template'] = $template;
        $this->businessRulesState = false;
        $this->developmentRulesState = false;
        $this->checkBusinessRules($template->business_rules);
        $this->generateWorkflowDescription($template->code);
        $this->checkDevelopmentRules($template, 'Facility');
        if ($this->businessRulesState && $this->developmentRulesState) {
            $this->bucketId = null;
            $this->createWorkflow($template, $companyId, $residentId, $balanceId, $facilityId, false);
        }
    }

    /**
     * @param $payerId
     */
    private function createWorkflowsAttachedToPayer($template, $facilityId, $residentId, $balanceId, $companyId, $isRulesOneTimeTrue, $payerId, $checkBusinessRules = true)
    {
        if (!$payerId) return;
        $this->payerId = $payerId;
        $this->importData['template'] = $template;
        $this->businessRulesState = false;
        $this->developmentRulesState = false;
        if ($checkBusinessRules) {
            $this->checkBusinessRules($template->business_rules);
        } else {
            $this->businessRulesState = true;
        }
        $this->generateWorkflowDescription($template->code);
        $this->checkDevelopmentRules($template, 'Payer');
        if ($this->businessRulesState && $this->developmentRulesState) {
            $this->bucketId = null;
            $this->createWorkflow($template, $companyId, $residentId, $balanceId, $facilityId, false);
        }
    }

    /**
     * @param $payerTypeId
     */
    private function createWorkflowsAttachedToPayerType($template, $facilityId, $residentId, $balanceId, $companyId, $isRulesOneTimeTrue, $payerTypeId, $checkBusinessRules = true)
    {
        if (!$payerTypeId) return;
        $this->payerTypeId = $payerTypeId;
        $this->importData['template'] = $template;
        $this->businessRulesState = false;
        $this->developmentRulesState = false;
        if ($checkBusinessRules) {
            $this->checkBusinessRules($template->business_rules);
        } else {
            $this->businessRulesState = true;
        }
        $this->generateWorkflowDescription($template->code);
        $this->checkDevelopmentRules($template, 'PayerType');
        if ($this->businessRulesState && $this->developmentRulesState) {
            $this->bucketId = null;

            $this->createWorkflow($template, $companyId, $residentId, $balanceId, $facilityId, false);
        }
    }

    /**
     * @param $staffId
     */
    private function createWorkflowsAttachedToStaff($template, $facilityId, $residentId, $balanceId, $companyId, $isRulesOneTimeTrue, $staffId)
    {
        if (!$staffId) return;
        $this->staffId = $staffId;
        $this->importData['template'] = $template;
        $this->businessRulesState = false;
        $this->developmentRulesState = false;
        $this->checkBusinessRules($template->business_rules);
        $this->generateWorkflowDescription($template->code);
        $this->checkDevelopmentRules($template, 'Staff');
        if ($this->businessRulesState && $this->developmentRulesState) {
            $this->bucketId = null;
            $this->createWorkflow($template, $companyId, $residentId, $balanceId, $facilityId, false);
        }
    }

    /**
     * @param $facilityId
     * @param $residentId
     * @param $balanceId
     * @param $companyId
     */
    private function createWorkflowsAttachedToBalance($template, $facilityId, $residentId, $balanceId, $companyId, $isRulesOneTimeTrue, $checkBusinessRules = true)
    {
        if (!$balanceId || $isRulesOneTimeTrue) return;
        $this->importData['template'] = $template;
        $this->businessRulesState = false;
        $this->developmentRulesState = false;
        $this->generateWorkflowDescription($template->code);
        if ($checkBusinessRules) {
            $this->checkBusinessRules($template->business_rules);
        } else {
            $this->businessRulesState = true;
        }
        if ($this->businessRulesState && !$isRulesOneTimeTrue) {
            $isRulesOneTimeTrue = true;
            $this->checkDevelopmentRules($template, 'Balance');
            if (!$this->developmentRulesState) return;
            $isRulesOneTimeTrue = $this->developmentRulesState === 'continue' ? false : true;
            if ($this->developmentRulesState !== 'continue') {
                $this->bucketId = null;
                $this->createWorkflow($template, $companyId, $residentId, $balanceId, $facilityId, false);
            }
        }
    }

    /**
     * @param $facilityId
     * @param $residentId
     * @param $balanceId
     * @param $companyId
     */
    private function createWorkflowsAttachedToBucket($template, $facilityId, $residentId, $balanceId, $companyId, $isRulesOneTimeTrue)
    {
        if (!$balanceId || $isRulesOneTimeTrue) return;

        $this->importData['template'] = $template;
        $this->businessRulesState = false;
        $this->generateWorkflowDescription($template->code);
        $this->checkBusinessRules($template->business_rules);
        if ($this->businessRulesState && !$isRulesOneTimeTrue) {
            $isRulesOneTimeTrue = true;

            $templateSettings = $this->importData['template']->workflowSettings;
            if ($templateSettings) {
                $buckets = json_decode($templateSettings->bucket, true);
                if ($buckets) {
                    $bucketList = $this->workflowBuilderService->transformBuckets($buckets);
                }
            } else {
                $bucketList = $this->getAttachedBuckets($template->code);
            }
            if (count($bucketList) == 0) {
                return;
            }
            foreach ($bucketList as $buckets) {
                $this->developmentRulesState = false;
                $bucketType = $buckets;
                $this->bucketType = $bucketType;
                $bucketAttached = $this->getWorkflowBucket($balanceId, $bucketType);

                $this->importData['bucket'] = $bucketAttached;
                $this->checkDevelopmentRules($template, 'Bucket');
                if (!$this->developmentRulesState) continue;
                $isRulesOneTimeTrue = $this->developmentRulesState === 'continue' ? false : true;
                if ($this->developmentRulesState !== 'continue') {
                    //Ticket AW-2626 need to apply on all buckets that meet criteria
                    if (in_array($this->importData['template']->code, [591, 651, 636, 681, 666, 1076])) {
                        switch ($this->importData['template']->code) {
                            case 1076:
                                $csvCol = $this->getCSVBucketfor24Cols($buckets);
                                break;

                            case 591:
                            case 651:
                            case 636:
                            case 681:
                            case 666:
                                $csvCol = $this->getCSVBucketCols($buckets);
                                break;
                        }
                        $ruleConditions = $this->getBucketConditionsValues($csvCol['title']);
                        if (count($ruleConditions) == 0) {
                            continue;
                        }
                        $matchValues = floatval($this->importData['currentRow'][$csvCol['csvIndex']]);
                        
                        $expression = "{$matchValues} {$ruleConditions[0]['equal']} {$ruleConditions[0]['values']}";
                        $result = eval("return $expression;");
                        if (!$result) {
                            continue;
                        }
                    }
                    $workflowBucket = $bucketAttached ? $bucketAttached : $this->createWorkflowBucket($balanceId, $bucketType, $companyId);
                    $this->bucketId = $workflowBucket->id;
                    $this->createWorkflow($template, $companyId, $residentId, $balanceId, $facilityId, false);
                }
            }

        }
    }

    /**
     * @param $TemplateCode
     */
    public function getAttachedBuckets($code)
    {
        switch ($code) {
            case 454:
                return ["bucket_30"];
            case 453:
            case 572:
            case 573:
                return ["bucket_90"];
            case 455:
            case 574:
                return ["bucket_120"];
            case 474:
            case 475:
            case 452:
                return ["bucket_60"];
            case 575:
                return ["bucket_150"];
            case 576:
                return ["bucket_180"];
            case 577:
                return ["bucket_210"];
            case 579:
                return ["bucket_270"];
            case 578:
                return ["bucket_240"];
            case 581:
                return ["bucket_330"];
            case 580:
                return ["bucket_300"];
            case 651:
            case 636:
            case 666:
            case 681:
            case 591:
                return [
                    "bucket_30",
                    "bucket_60",
                    "bucket_90",
                    "bucket_120",
                    "bucket_150",
                    "bucket_180",
                    "bucket_210",
                    "bucket_240",
                    "bucket_270",
                    "bucket_300",
                    "bucket_330",
                    "bucket_360",
                ];
            case 506:
            case 607:
            case 665:
            case 650:
            case 680:
                return ["bucket_360"];
            case 1076:
                return [
                    "bucket_120",
                    "bucket_150",
                    "bucket_180",
                    "bucket_210",
                    "bucket_240",
                    "bucket_270",
                    "bucket_300",
                    "bucket_330",
                    "bucket_360",
                    "bucket_390",
                    "bucket_420",
                    "bucket_450",
                    "bucket_480",
                    "bucket_510",
                    "bucket_540",
                    "bucket_570",
                    "bucket_600",
                    "bucket_630",
                    "bucket_660",
                    "bucket_690",
                ];
            default:
                return [];
        }
    }

    /**
     * @param $bucketName
     * @param $index from CSV containing Bucket Name
     */
    public function getCSVBucketCols($code)
    {
        $buckets = [
            'current'     => ['title' => 'current', 'csvIndex' => 21],
            'bucket_30'   => ['title' => 30, 'csvIndex' => 22],
            'bucket_60'   => ['title' => 60, 'csvIndex' => 23],
            'bucket_90'   => ['title' => 90, 'csvIndex' => 24],
            'bucket_120'  => ['title' => 120, 'csvIndex' => 25],
            'bucket_150'  => ['title' => 150, 'csvIndex' => 26],
            'bucket_180'  => ['title' => 180, 'csvIndex' => 27],
            'bucket_210'  => ['title' => 210, 'csvIndex' => 28],
            'bucket_240'  => ['title' => 'Bucket #9', 'csvIndex' => 29],
            'bucket_270'  => ['title' => 'Bucket #10', 'csvIndex' => 30],
            'bucket_300'  => ['title' => 'Bucket #11', 'csvIndex' => 31],
            'bucket_330'  => ['title' => 'Bucket #12', 'csvIndex' => 32],
            'bucket_360'  => ['title' => 'Bucket #13', 'csvIndex' => 33],
        ];
        return $buckets[$code];
    }

    public function getCSVBucketfor24Cols($code)
    {
        $buckets = [
            'current' =>    ['title' => 'current', 'csvIndex' => 20],
            'bucket_30' =>  ['title' => 30, 'csvIndex' => 21],
            'bucket_60' =>  ['title' => 60, 'csvIndex' => 22],
            'bucket_90' =>  ['title' => 90, 'csvIndex' => 23],
            'bucket_120' => ['title' => 120, 'csvIndex' => 24],
            'bucket_150' => ['title' => 150, 'csvIndex' => 25],
            'bucket_180' => ['title' => 180, 'csvIndex' => 26],
            'bucket_210' => ['title' => 210, 'csvIndex' => 27],
            'bucket_240' => ['title' => 'Bucket #9', 'csvIndex' => 28],
            'bucket_270' => ['title' => 'Bucket #10', 'csvIndex' => 29],
            'bucket_300' => ['title' => 'Bucket #11', 'csvIndex' => 30],
            'bucket_330' => ['title' => 'Bucket #12', 'csvIndex' => 31],
            'bucket_360' => ['title' => 'Bucket #13', 'csvIndex' => 32],
            'bucket_390' => ['title' => 'Bucket #14', 'csvIndex' => 33],
            'bucket_420' => ['title' => 'Bucket #15', 'csvIndex' => 34],
            'bucket_450' => ['title' => 'Bucket #16', 'csvIndex' => 35],
            'bucket_480' => ['title' => 'Bucket #17', 'csvIndex' => 36],
            'bucket_510' => ['title' => 'Bucket #18', 'csvIndex' => 37],
            'bucket_540' => ['title' => 'Bucket #19', 'csvIndex' => 38],
            'bucket_570' => ['title' => 'Bucket #20', 'csvIndex' => 39],
            'bucket_600' => ['title' => 'Bucket #21', 'csvIndex' => 40],
            'bucket_630' => ['title' => 'Bucket #22', 'csvIndex' => 41],
            'bucket_660' => ['title' => 'Bucket #23', 'csvIndex' => 42],
            'bucket_690' => ['title' => 'Bucket #24', 'csvIndex' => 43],
        ];
        return $buckets[$code];
    }

    /**
     * @param $bucketName
     * @param $matching conditions from business rules
     */
    public function getBucketConditionsValues($code)
    {
        $bucketName = $this->importData['template']->business_rules;
        $matchingConditions = [];
        $this->extractConditionsByColumn($bucketName, $code, $matchingConditions);
        return $matchingConditions;
    }

    public function extractConditionsByColumn($data, $columnName, &$result)
    {
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                if (isset($value['column']) && $value['column'] === strval($columnName)) {
                    $result[] = $value;
                }
                $this->extractConditionsByColumn($value, $columnName, $result);
            }
        }
    }

    /**
     * @param $template
     * @param $attachedTo
     */
    private function checkDevelopmentRules($template, $attachedTo)
    {
        $developmentRules = WorkflowDevelopmentRule::whereIn('id', $template->development_rule_ids ?? [])->pluck('name')->toArray();
        $rulesState = [];
        switch ($attachedTo) {
            case 'Resident':
                if (in_array("The Resident does not have this workflow active already", $developmentRules)) {
                    $countExistWorkflows = $this->importData['resident']->workflows()->where('workflow_template_id', $this->importData['template']->id)->count();
                    $rulesState[] = $countExistWorkflows ? false : true;
                }
                if (in_array("The Resident does not have this workflow active or inactive already", $developmentRules)) {
                    $countExistWorkflows = $this->importData['resident']->workflows()->where('workflow_template_id', $this->importData['template']->id)->count();
                    $rulesState[] = $countExistWorkflows ? false : true;
                    $countExistWorkflows = $this->importData['resident']->workflows()->onlyTrashed()->where('workflow_template_id', $this->importData['template']->id)->count();
                    $rulesState[] = $countExistWorkflows ? 'continue' : true;
                }
                //on this moment only for Best Care Services (id: 31) and id 36
                if (in_array("The Resident does not have this workflow active or inactive already for this admit date", $developmentRules)) {
                    $admitDate = Carbon::parse($this->importData['resident']['admit'])->format('Y-m-d') ?? null;
                    if (isset($this->importData['report']) && $this->importData['report']->report_name == env('KLEIN_CENSUS_REPORT')) {
                        $admitDate = $this->importData['currentRow'][KleinCensusReportImport::ADMISSION_DATE];
                    }

                    $existWorkflows = $this->importData['resident']->workflows()->where('workflow_template_id', $this->importData['template']->id)->get();
                    $existWorkflows->each(function ($existWorkflow) use (&$rulesState, $admitDate) {
                        $description = $existWorkflow->description;
                        if ($description == null) {
                            return true;
                        }
                        $arrayDescription = explode(',', $description);
                        foreach ($arrayDescription as $d) {
                            $admitDateFromWorkflow = $this->getAdmitDateFromDescription($d);

                            $rulesState[] = $admitDateFromWorkflow && !($admitDateFromWorkflow->format('Y-m-d') == $admitDate);
                        }
                        return true;
                    });

                    $existTrashedWorkflows = $this->importData['resident']->workflows()->onlyTrashed()->where('workflow_template_id', $this->importData['template']->id)->get();
                    $existTrashedWorkflows->each(function ($existWorkflow) use (&$rulesState, $admitDate) {
                        $description = $existWorkflow->description;
                        if ($description == null) {
                            return true;
                        }
                        $arrayDescription = explode(',', $description);
                        foreach ($arrayDescription as $d) {
                            $admitDateFromWorkflow = $this->getAdmitDateFromDescription($d);

                            $rulesState[] = !$admitDateFromWorkflow ? 'continue' : (($admitDateFromWorkflow->format('Y-m-d') == $admitDate) ? 'continue' : true);
                        }
                        return true;
                    });
                }
                if (in_array("The Resident does not have this workflow active or inactive for the same workflow detail", $developmentRules)) {
                    $existingWorkflows = $this->importData['resident']->workflows()
                        ->withTrashed()->where('workflow_template_id', $this->importData['template']->id)
                        ->get();

                    $existingWorkflows->each(function ($workflow) use (&$rulesState) {
                        if ($workflow->description == null) {
                            return true;
                        }
                        $matched = $this->importData['description'] === $workflow->description;
                        $rulesState[] = $matched ? false : true;
                    });
                }
                if (in_array("The Resident does not have this workflow active for the same workflow detail", $developmentRules)) {
                    $existingWorkflows = $this->importData['resident']->workflows()->where('workflow_template_id', $this->importData['template']->id)
                        ->get();

                    $existingWorkflows->each(function ($workflow) use (&$rulesState) {
                        if ($workflow->description == null) {
                            return true;
                        }
                        $matched = $this->importData['description'] === $workflow->description;
                        $rulesState[] = $matched ? false : true;
                    });
                }
                break;
            case 'Balance':
//                if($this->importData['balanceCreated']){
//                    $rulesState[] = true;
//                } else {
//                    $countExistWorkflows = Balance::find($this->importData['balanceId'])->workflows()->where('workflow_template_id', $this->importData['template']->id)->count();
//                    $rulesState[] = $countExistWorkflows ? false : true;
//                }
                if (in_array("The Balance does not have this workflow active already", $developmentRules)) {
                    $countExistWorkflows = $this->importData['balance']->workflows()->where('workflow_template_id', $this->importData['template']->id)->count();
                    $rulesState[] = $countExistWorkflows ? false : true;
                }

                if (in_array("The Balance does not have this workflow active or inactive already", $developmentRules)) {
                    $countExistWorkflows = $this->importData['balance']->workflows()->where('workflow_template_id', $this->importData['template']->id)->count();
                    $rulesState[] = $countExistWorkflows ? false : true;
                    $countExistWorkflows = $this->importData['balance']->workflows()->onlyTrashed()->where('workflow_template_id', $this->importData['template']->id)->count();
                    $rulesState[] = $countExistWorkflows ? 'continue' : true;
                }

                if (in_array("The Balance does not already have any workflow non-archived", $developmentRules)) {
                    $countExistWorkflows = $this->importData['balance']->workflows()->count();
                    $rulesState[] = $countExistWorkflows ? false : true;
                }
                if (in_array("The Balance does not have this workflow active or inactive for the same workflow detail", $developmentRules)) {
                    $existingWorkflows = $this->importData['resident']->workflows()
                        ->withTrashed()->where('workflow_template_id', $this->importData['template']->id)
                        ->get();
                    $existingWorkflows->each(function ($workflow) use (&$rulesState) {
                        if ($workflow->description == null) {
                            return true;
                        }
                        $matched = $this->importData['description'] === $workflow->description;
                        $rulesState[] = $matched ? false : true;
                    });
                }
                if (in_array("The Balance does not have this workflow active for the same workflow detail", $developmentRules)) {
                    $existingWorkflows = $this->importData['resident']->workflows()->where('workflow_template_id', $this->importData['template']->id)
                        ->get();
                    $existingWorkflows->each(function ($workflow) use (&$rulesState) {
                        if ($workflow->description == null) {
                            return true;
                        }
                        $matched = $this->importData['description'] === $workflow->description;
                        $rulesState[] = $matched ? false : true;
                    });
                }

                break;
            case 'Bucket':
                $rulesState[] = true;
                if (in_array("The Bucket does not have this workflow active already", $developmentRules)) {
                    if ($this->importData['bucket']) {
                        $countExistWorkflows = $this->importData['bucket']->workflows()->where('workflow_template_id', $this->importData['template']->id)->count();
                        $rulesState[] = $countExistWorkflows ? false : true;
                    }
                }
                if (in_array("The Bucket does not have this workflow active or inactive already", $developmentRules)) {
                    if ($this->importData['bucket']) {
                        $countExistWorkflows = $this->importData['bucket']->workflows()->where('workflow_template_id', $this->importData['template']->id)->count();
                        $rulesState[] = $countExistWorkflows ? false : true;
                        $countExistWorkflows = $this->importData['bucket']->workflows()->onlyTrashed()->where('workflow_template_id', $this->importData['template']->id)->count();
                        $rulesState[] = $countExistWorkflows ? 'continue' : true;
                    }
                }
                if (in_array("The Bucket does not already have any workflow non-archived", $developmentRules)) {
                    if ($this->importData['bucket']) {
                        $countExistWorkflows = $this->importData['bucket']->workflows()->count();
                        $rulesState[] = $countExistWorkflows ? false : true;
                    }
                }
                if (in_array("The Bucket does not have this workflow active or inactive for the same workflow detail", $developmentRules)) {
                    if ($this->importData['bucket']) {
                        $existingWorkflows = $this->importData['bucket']->workflows()
                            ->withTrashed()->where('workflow_template_id', $this->importData['template']->id)
                            ->get();

                        $existingWorkflows->each(function ($workflow) use (&$rulesState) {
                            if ($workflow->description == null) {
                                return true;
                            }
                            $matched = $this->importData['description'] === $workflow->description;
                            $rulesState[] = $matched ? false : true;
                        });
                    }
                }
                if (in_array("The Bucket does not have this workflow active for the same workflow detail", $developmentRules)) {
                    if ($this->importData['bucket']) {
                        $existingWorkflows = $this->importData['bucket']->workflows()->where('workflow_template_id', $this->importData['template']->id)
                            ->get();

                        $existingWorkflows->each(function ($workflow) use (&$rulesState) {
                            if ($workflow->description == null) {
                                return true;
                            }
                            $matched = $this->importData['description'] === $workflow->description;
                            $rulesState[] = $matched ? false : true;
                        });
                    }
                }
                break;
            case 'Facility':
                if (in_array("The Facility does not have this workflow active already", $developmentRules)) {
                    $countExistWorkflows = $this->importData['facility']->workflows()->where('workflow_template_id', $this->importData['template']->id)->count();
                    $rulesState[] = $countExistWorkflows ? false : true;
                }
                if (in_array("The Facility does not have this workflow active or inactive already", $developmentRules)) {
                    $countExistWorkflows = $this->importData['facility']->workflows()->withTrashed()->where('workflow_template_id', $this->importData['template']->id)->count();
                    $rulesState[] = $countExistWorkflows ? false : true;
                }
                if (in_array("The Facility does not have this workflow active or inactive for the same workflow detail", $developmentRules)) {
                    $existingWorkflows = $this->importData['facility']->workflows()
                        ->withTrashed()->where('workflow_template_id', $this->importData['template']->id)
                        ->get();
                    $existingWorkflows->each(function ($workflow) use (&$rulesState) {
                        if ($workflow->description == null) {
                            return true;
                        }
                        $matched = $this->importData['description'] === $workflow->description;
                        $rulesState[] = $matched ? false : true;
                    });
                }
                if (in_array("The Facility does not have this workflow active for the same workflow detail", $developmentRules)) {
                    $existingWorkflows = $this->importData['facility']->workflows()->where('workflow_template_id', $this->importData['template']->id)
                        ->get();
                    $existingWorkflows->each(function ($workflow) use (&$rulesState) {
                        if ($workflow->description == null) {
                            return true;
                        }
                        $matched = $this->importData['description'] === $workflow->description;
                        $rulesState[] = $matched ? false : true;
                    });
                }
                break;
            case 'Payer':
                if (in_array("The Payer does not have this workflow active already", $developmentRules)) {
                    $countExistWorkflows = $this->importData['payer']->workflows()->where('workflow_template_id', $this->importData['template']->id)->count();
                    $rulesState[] = $countExistWorkflows ? false : true;
                }
                if (in_array("The Payer does not have this workflow active or inactive already", $developmentRules)) {
                    $countExistWorkflows = $this->importData['payer']->workflows()->withTrashed()->where('workflow_template_id', $this->importData['template']->id)->count();
                    $rulesState[] = $countExistWorkflows ? false : true;
                }
                if (in_array("The Payer does not have this workflow active or inactive for the same workflow detail", $developmentRules)) {
                    $existingWorkflows = $this->importData['payer']->workflows()
                        ->withTrashed()->where('workflow_template_id', $this->importData['template']->id)
                        ->get();
                    $existingWorkflows->each(function ($workflow) use (&$rulesState) {
                        if ($workflow->description == null) {
                            return true;
                        }
                        $matched = $this->importData['description'] === $workflow->description;
                        $rulesState[] = $matched ? false : true;
                    });
                }
                if (in_array("The Payer does not have this workflow active for the same workflow detail", $developmentRules)) {
                    $existingWorkflows = $this->importData['payer']->workflows()->where('workflow_template_id', $this->importData['template']->id)
                        ->get();
                    $existingWorkflows->each(function ($workflow) use (&$rulesState) {
                        if ($workflow->description == null) {
                            return true;
                        }
                        $matched = $this->importData['description'] === $workflow->description;
                        $rulesState[] = $matched ? false : true;
                    });
                }
                break;
            case 'PayerType':
                if (in_array("The Payer Type does not have this workflow active already", $developmentRules)) {
                    $countExistWorkflows = $this->importData['payerType']->workflows()->where('workflow_template_id', $this->importData['template']->id)->count();
                    $rulesState[] = $countExistWorkflows ? false : true;
                }
                if (in_array("The Payer Type does not have this workflow active or inactive already", $developmentRules)) {
                    $countExistWorkflows = $this->importData['payerType']->workflows()->withTrashed()->where('workflow_template_id', $this->importData['template']->id)->count();
                    $rulesState[] = $countExistWorkflows ? false : true;
                }
                if (in_array("The Payer Type does not have this workflow active or inactive for the same workflow detail", $developmentRules)) {
                    $existingWorkflows = $this->importData['payerType']->workflows()
                        ->withTrashed()->where('workflow_template_id', $this->importData['template']->id)
                        ->get();
                    $existingWorkflows->each(function ($workflow) use (&$rulesState) {
                        if ($workflow->description == null) {
                            return true;
                        }
                        $matched = $this->importData['description'] === $workflow->description;
                        $rulesState[] = $matched ? false : true;
                    });
                }
                if (in_array("The Payer Type does not have this workflow active for the same workflow detail", $developmentRules)) {
                    $existingWorkflows = $this->importData['payerType']->workflows()->where('workflow_template_id', $this->importData['template']->id)
                        ->get();
                    $existingWorkflows->each(function ($workflow) use (&$rulesState) {
                        if ($workflow->description == null) {
                            return true;
                        }
                        $matched = $this->importData['description'] === $workflow->description;
                        $rulesState[] = $matched ? false : true;
                    });
                }
                break;
            case 'Staff':
                if (in_array("The Staff does not have this workflow active already", $developmentRules)) {
                    $countExistWorkflows = $this->importData['staff']->workflows()->where('workflow_template_id', $this->importData['template']->id)->count();
                    $rulesState[] = $countExistWorkflows ? false : true;
                }
                if (in_array("The Staff does not have this workflow active or inactive already", $developmentRules)) {
                    $countExistWorkflows = $this->importData['staff']->workflows()->withTrashed()->where('workflow_template_id', $this->importData['template']->id)->count();
                    $rulesState[] = $countExistWorkflows ? false : true;
                }
                if (in_array("The Staff does not have this workflow active or inactive for the same workflow detail", $developmentRules)) {
                    $existingWorkflows = $this->importData['staff']->workflows()
                        ->withTrashed()->where('workflow_template_id', $this->importData['template']->id)
                        ->get();
                    $existingWorkflows->each(function ($workflow) use (&$rulesState) {
                        if ($workflow->description == null) {
                            return true;
                        }
                        $matched = $this->importData['description'] === $workflow->description;
                        $rulesState[] = $matched ? false : true;
                    });
                }
                if (in_array("The Staff does not have this workflow active for the same workflow detail", $developmentRules)) {
                    $existingWorkflows = $this->importData['staff']->workflows()->where('workflow_template_id', $this->importData['template']->id)
                        ->get();
                    $existingWorkflows->each(function ($workflow) use (&$rulesState) {
                        if ($workflow->description == null) {
                            return true;
                        }
                        $matched = $this->importData['description'] === $workflow->description;
                        $rulesState[] = $matched ? false : true;
                    });
                }
                break;
            case 'Company':
                if (in_array("The Company does not have this workflow active already", $developmentRules)) {
                    $countExistWorkflows = $this->importData['company']->workflows()->where('workflow_template_id', $this->importData['template']->id)->count();
                    $rulesState[] = $countExistWorkflows ? false : true;
                }
                if (in_array("The Company does not have this workflow active or inactive already", $developmentRules)) {
                    $countExistWorkflows = $this->importData['company']->workflows()->withTrashed()->where('workflow_template_id', $this->importData['template']->id)->count();
                    $rulesState[] = $countExistWorkflows ? false : true;
                }
                if (in_array("The Company does not have this workflow active or inactive for the same workflow detail", $developmentRules)) {
                    $existingWorkflows = $this->importData['company']->workflows()
                        ->withTrashed()->where('workflow_template_id', $this->importData['template']->id)
                        ->get();
                    $existingWorkflows->each(function ($workflow) use (&$rulesState) {
                        if ($workflow->description == null) {
                            return true;
                        }
                        $matched = $this->importData['description'] === $workflow->description;
                        $rulesState[] = $matched ? false : true;
                    });
                }
                if (in_array("The Company does not have this workflow active for the same workflow detail", $developmentRules)) {
                    $existingWorkflows = $this->importData['company']->workflows()->where('workflow_template_id', $this->importData['template']->id)
                        ->get();
                    $existingWorkflows->each(function ($workflow) use (&$rulesState) {
                        if ($workflow->description == null) {
                            return true;
                        }
                        $matched = $this->importData['description'] === $workflow->description;
                        $rulesState[] = $matched ? false : true;
                    });
                }
                break;
        }

//        if(in_array("The Resident does not already have any workflow non-archived", $developmentRules )){
//            $countExistWorkflows = Resident::find($this->importData['residentId'])->workflows()->count();
//            $rulesState[] = $countExistWorkflows ? false : true;
//        }

        $this->developmentRulesState = in_array('continue', $rulesState, true)
            ? 'continue'
            : count(array_filter($rulesState, function ($item) {
                return $item === true;
            })) == count($rulesState);
        //only for Above and Beyond Therapy (id: 22) Trigger Rule for: RBT Onboarding AW-1399
        if ($template->development_rules !== null && $this->developmentRulesState == true) {
            $developmentRulesDB = $template->development_rules;
            // Instead of using template_id use code because we cannot change id on dev or stage for testing
            $workflowTemplate = WorkflowTemplate::where('code', (int)$developmentRulesDB['code'])->first();

            if ($workflowTemplate) {
                $this->checkDevelopmentRulesFromDB($workflowTemplate, $workflowTemplate->attached_to, $developmentRulesDB['rules'], $developmentRulesDB);
            }
        }
    }

    /**
     * @param WorkflowTemplate $template
     * @param string $attachedTo
     * @param array $developmentRules
     * @return void
     */
    private function checkDevelopmentRulesFromDB(WorkflowTemplate $template, string $attachedTo, array $developmentRules, $developmentRulesDB)
    {
        $rulesState = [];
        switch ($attachedTo) {
            case 'Resident':
                if (in_array("The Resident does not have this workflow active already", $developmentRules)) {
                    $countExistWorkflows = $this->importData['resident']->workflows()->where('workflow_template_id', $template->id)->count();
                    $rulesState[] = !$countExistWorkflows;
                }
                if (in_array("The Resident does not have this workflow active or inactive already", $developmentRules)) {
                    $countExistWorkflows = $this->importData['resident']->workflows()->where('workflow_template_id', $template->id)->count();
                    $rulesState[] = !$countExistWorkflows;
                    $countExistWorkflows = $this->importData['resident']->workflows()->onlyTrashed()->where('workflow_template_id', $template->id)->count();
                    $rulesState[] = $countExistWorkflows ? 'continue' : true;
                }
                if (in_array("The Resident does not have this workflow active or inactive already for end date", $developmentRules)) {
                    $endDate = $this->getEndDate($developmentRulesDB['code']);
                    $ruleCode = $developmentRulesDB['rule_code'];
                    $existWorkflows = $this->importData['resident']->workflows()->where('workflow_template_id', $this->importData['template']->id)->get();
                    $result = $this->checkResidentForSameEndDate($existWorkflows, $endDate, $ruleCode);
                    $rulesState = array_merge($rulesState, $result);

                    $existWorkflows = $this->importData['resident']->workflows()->onlyTrashed()->where('workflow_template_id', $template->id)->get();
                    $result = $this->checkResidentForSameEndDate($existWorkflows, $endDate, $ruleCode);
                    $rulesState = array_merge($rulesState, $result);
                }
                break;
            case 'Balance':
                if (in_array("The Balance does not have this workflow active already", $developmentRules)) {
                    $countExistWorkflows = $this->importData['balance']->workflows()->where('workflow_template_id', $template->id)->count();
                    $rulesState[] = !$countExistWorkflows;
                }

                if (in_array("The Balance does not have this workflow active or inactive already", $developmentRules)) {
                    $countExistWorkflows = $this->importData['balance']->workflows()->where('workflow_template_id', $template->id)->count();
                    $rulesState[] = !$countExistWorkflows;
                    $countExistWorkflows = $this->importData['balance']->workflows()->onlyTrashed()->where('workflow_template_id', $template->id)->count();
                    $rulesState[] = $countExistWorkflows ? 'continue' : true;
                }

                if (in_array("The Balance does not already have any workflow non-archived", $developmentRules)) {
                    $countExistWorkflows = $this->importData['balance']->workflows()->count();
                    $rulesState[] = !$countExistWorkflows;
                }

                break;
        }

        $this->developmentRulesState = in_array('continue', $rulesState, true) ? 'continue' : count(array_filter($rulesState, function ($item) {
                return $item === true;
            })) == count($rulesState);
    }

    /**
     * @param Workflow Records Array
     * @return match Results
     */
    public function checkResidentForSameEndDate($existWorkflows, $endDate, $ruleCode)
    {
        $rulesState = [];
        $existWorkflows->each(function ($existWorkflow) use (&$rulesState, $endDate, $ruleCode) {
            $description = $existWorkflow->description;
            if ($description == null) {
                $rulesState[] = true;
                return;
            }
            $admitDateFromWorkflow = $this->extractDataFromDescription($description, $ruleCode);
            $rulesState[] = !($admitDateFromWorkflow && $admitDateFromWorkflow->format('Y-m-d') == $endDate);
        });
        return $rulesState;
    }

    /**
     * @param $workflowTemplateCode
     */
    private function generateWorkflowDescription($workflowTemplateCode)
    {
        /*
        * Table WorkflowSettings
        * Get description for New Workflow Builder from Table
        */
        $templateSettings = $this->importData['template']->workflowSettings;
        if ($templateSettings) {
            $details = json_decode($templateSettings->details, true);
            if ($details) {
                $details = $this->workflowBuilderService->detailsToARP($details);
                return $this->importData['description'] = $details;
            }
        }
        switch ($workflowTemplateCode) {
            case 31:   //Admissions IL
            case 28:   //Admissions MT
            case 32:   //Admissions SD
            case 37:   //Medicaid Census IL
            case 35:   //Medicaid Census MT
            case 36:   //Medicaid Census SD
            case 38:   //Medicare Census
            case 39:   //Private Pay Census
            case 41:   //Managed Care Census - Part A
            case 42:   //Managed Care Census - UHC levels
                $this->importData['description'] =
                    ($this->importData['currentRow'][13] ? 'Payer: ' . $this->importData['currentRow'][13] . '. ' : '') .
                    ($this->importData['currentRow'][6] ? 'Action: ' . $this->importData['currentRow'][6] . '. ' : '') .
                    ($this->importData['currentRow'][10] ? 'Effective Date: ' . Carbon::parse($this->importData['currentRow'][10])->format('m/d/Y') . '. ' : '');
                break;
            case 1:    //Admissions
            case 11:   //Managed Care (room and board) Initial upon Admission
            case 15:   //Medicaid Census
            case 21:   //Payer change
                $this->importData['description'] = $this->importData['currentRow'][6] .
                    ($this->importData['currentRow'][6] && $this->importData['currentRow'][10] ? ', ' : '') .
                    ($this->importData['currentRow'][10] ? 'Effective Date: ' . Carbon::parse($this->importData['currentRow'][10])->format('m/d/Y') : '');
                break;
            case 8://Managed Care (Part B)
                $this->importData['description'] = $this->importData['currentRow'][OptimaTherapyReportImport::PT_KEY]
                    ? 'SOC: ' . Carbon::parse($this->importData['currentRow'][OptimaTherapyReportImport::PT_KEY])->format('m/d/Y') . '.  Discipline: PT.'
                    : Null;
                break;
            case 9://Managed Care (OT Part B)
                $this->importData['description'] = $this->importData['currentRow'][OptimaTherapyReportImport::OT_KEY]
                    ? 'SOC: ' . Carbon::parse($this->importData['currentRow'][OptimaTherapyReportImport::OT_KEY])->format('m/d/Y')
                    : Null;
                break;
            case 10://Managed Care (ST Part B)
                $this->importData['description'] = $this->importData['currentRow'][OptimaTherapyReportImport::ST_KEY]
                    ? 'SOC: ' . Carbon::parse($this->importData['currentRow'][OptimaTherapyReportImport::ST_KEY])->format('m/d/Y')
                    : Null;
                break;
            case 21://Payer change
                $this->importData['description'] = 'From: ' . $this->importData['currentRow'][12] . ' to: ' . $this->importData['currentRow'][13];
                break;
            case 40://Co-Insurance Census
                $this->importData['description'] =
                    ($this->importData['currentRow'][4] ? 'Payer: ' . $this->importData['currentRow'][4] . ' (secondary). ' : '') .
                    ($this->importData['currentRow'][2] ? 'EffectiveDate: ' . $this->importData['currentRow'][2] . '. ' : '');
                break;
            case 44://Get NOMNC Form
                $this->importData['description'] =
                    ($this->importData['currentRow'][4] || $this->importData['currentRow'][7] ? 'Payer: ' . $this->importData['currentRow'][4] . ' ' . $this->importData['currentRow'][7] . '. ' : '') .
                    ($this->importData['currentRow'][8] ? 'Policy Number: ' . $this->importData['currentRow'][8] . '. ' : '') .
                    ($this->importData['currentRow'][6] ? 'Address Ineffective Date: ' . $this->importData['currentRow'][6] . '. ' : '');
                break;
            case 45:
                $this->importData['description'] = NULL;
                break;
            case 46://Vent Discharge
                if (!$this->importData['description'] || !(
                        str_contains($this->importData['description'], 'Alt Care Level Change Date') &&
                        str_contains($this->importData['description'], 'Original Alt. Care Level') &&
                        str_contains($this->importData['description'], 'New Alt. Care Level'))) {
                    $this->importData['description'] = 'Discharge Date: ' . Carbon::parse($this->importData['currentRow'][5])->format('m/d/Y');
                }
                break;
            case 52://Benefits
                $this->importData['description'] =
                    'Case ID: ' . $this->importData['currentRow'][14] .
                    ($this->importData['currentRow'][50] ? ', Payer: ' . $this->importData['currentRow'][50] : '');
                break;
            case 53://Weekly Eligibility Check
                $this->importData['description'] =
                    ($this->importData['currentRow'][3] ? 'Payer: ' . $this->importData['currentRow'][3] . '. ' : '') .
                    ($this->importData['currentRow'][8] ? 'Type: ' . $this->importData['currentRow'][8] . '. ' : '') .
                    ($this->importData['currentRow'][7] ? 'Status: ' . $this->importData['currentRow'][7] . '. ' : '') .
                    ($this->importData['currentRow'][9] ? 'Response Date: ' . $this->importData['currentRow'][9] . '. ' : '');
            case 179://Non-Registered RBT
            case 270://Non-Registered RBT Onboarding OK
            case 181://Lead Workflow
                $description = [
                    trim($this->importData['currentRow'][7]),
                    trim($this->importData['currentRow'][29]),
                    trim($this->importData['currentRow'][28]),
                    trim($this->importData['currentRow'][21])
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
            case 182://Intake Workflow
                $description = [
                    trim($this->importData['currentRow'][7]),
                    trim($this->importData['currentRow'][29]),
                    trim($this->importData['currentRow'][28]),
                    trim($this->importData['currentRow'][21])
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 212: //Intake OK/GA Workflow
                $description = [
                    trim($this->importData['currentRow'][7]),
                    trim($this->importData['currentRow'][29]),
                    trim($this->importData['currentRow'][28]),
                    trim($this->importData['currentRow'][21])
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 399: //Re-Auth NC
            case 374: //Re-Auth IN
            case 243: ///Re-Auth NE/OK (Authorization Report)
            case 244: //Re-Auth GA (Authorization Report)
                $description = [
                    'End date: ' . (trim($this->importData['currentRow'][100]) ?? ''),
                    'Label: ' . (trim($this->importData['currentRow'][146]) ?? '')
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 215: //MEDICARE
            case 216: //HMO ST
                $description = [
                    "Admit date: " . (trim(Carbon::parse($this->importData['currentRow'][KleinCensusReportImport::ADMISSION_DATE])->format('m/d/y')) ?? ''),
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 257: //Action Summary Report:
                $description = [
                    "Date: " . Carbon::now()->format('m/d/Y'),
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 264: //Rejected Claims2:
                $description = [
                    "Date: " . Carbon::now()->format('m/d/Y'),
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 263: //Rejected Claims:
                $description = [
                    "Date: " . Carbon::now()->format('m/d/Y'),
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 258: //UB's Stuck in Trials
                $description = ["Workflow created: " . Carbon::now()->format('m/d/y') . ". Payer: " . $this->importData['currentRow'][PCCUBClaimsStuckInTrialsReportImport::PAYER]];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 266: //UB's in Edit / Submit - All Payers
                $description = ["Workflow created: " . Carbon::now()->format('m/d/y') . ". Payer: " . $this->importData['currentRow'][PCCUBClaimsInEditSubmitReportImport::PAYER] . ".  Bill type: " . ltrim($this->importData['currentRow'][PCCUBClaimsInEditSubmitReportImport::BILL_TYPE], "0") . ".  From: " . Carbon::parse($this->importData['currentRow'][PCCUBClaimsInEditSubmitReportImport::FROM])->format('m/d/Y')];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 267: //UB's Not Generated
                $description = ["Workflow created: " . Carbon::now()->format('m/d/y') . ". Payer: " . $this->importData['currentRow'][PCCUBClaimsNotGeneratedReportImport::PAYER]];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 269: //HMO ST
                $description = [
                    "Admit date: " . (trim(Carbon::parse($this->importData['currentRow'][KleinCensusReportImport::ADMISSION_DATE])->format('m/d/y')) ?? ''),
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 268: //Medicare
                $description = [
                    "Admit date: " . (trim(Carbon::parse($this->importData['currentRow'][KleinCensusReportImport::ADMISSION_DATE])->format('m/d/y')) ?? ''),
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 271 ://BCBA NE Credentialing
                $this->importData['description'] = null;
                break;
            case 276: //UB's Not Generated Skilled
                $description = ["Workflow created: " . Carbon::now()->format('m/d/y') . ". Payer: " . $this->importData['currentRow'][PCCUBClaimsNotGeneratedReportImport::PAYER]];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 277: //UB's Not Generated Skilled
                $created = Carbon::now()->format('m/d/y');
                $payer = $this->importData['currentRow'][PCCUBClaimsStuckInTrialsReportImport::PAYER];
                $statement = ($this->importData['currentRow'][PCCUBClaimsStuckInTrialsReportImport::FROM] ? (trim(Carbon::parse($this->importData['currentRow'][PCCUBClaimsStuckInTrialsReportImport::FROM])->format('m/d/y'))) : '');
                $charge = $this->importData['currentRow'][PCCUBClaimsStuckInTrialsReportImport::AMOUNT];
                $charge = str_replace(array('(', ')'), '', $charge);
                $description = ["Workflow created: " . $created . ". Payer: " . $payer . ". Statement start: " . $statement . ". Total Charge: " . $charge];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 473: //BOM IA Admission Workflow
            case 283: //OBRA/Admit Pack Submission
                $effective = ($this->importData['currentRow'][ActionSummaryReportImport::EFFECTIVE_DATE] ? (trim(Carbon::parse($this->importData['currentRow'][ActionSummaryReportImport::EFFECTIVE_DATE])->format('m/d/Y'))) : '');
                $payer = $this->importData['currentRow'][ActionSummaryReportImport::PAYER];
                $description = ["Admission Date: " . $effective . ". Payer: " . $payer];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 611: //2998 & 3654
                $effective = ($this->importData['currentRow'][ActionSummaryReportImport::EFFECTIVE_DATE] ? (trim(Carbon::parse($this->importData['currentRow'][ActionSummaryReportImport::EFFECTIVE_DATE])->format('m/d/Y'))) : '');
                $actionCode = $this->importData['currentRow'][ActionSummaryReportImport::ACTION_CODE_DESCRIPTION];
                $medicaidId = ($this->importData['resident']->medicaid_id) ? '. Medicaid ID: ' . $this->importData['resident']->medicaid_id : '';
                $description = [$actionCode . ". Effective Date: " . $effective . "" . $medicaidId];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 516: //Illinois Admission Workflow
                $effective = ($this->importData['currentRow'][ActionSummaryReportImport::EFFECTIVE_DATE] ? (trim(Carbon::parse($this->importData['currentRow'][ActionSummaryReportImport::EFFECTIVE_DATE])->format('m/d/Y'))) : '');
                $medicaidId = ($this->importData['resident']->medicaid_id) ? '. Medicaid ID: ' . $this->importData['resident']->medicaid_id : '';
                $description = ["Admission Date: " . $effective . "" . $medicaidId];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 279 ://BCBA GE Credentialing
                $this->importData['description'] = null;
                break;
            case 464 : //Skilled IXA
            case 298 : //MCO: IXA Workflow
                $created = Carbon::now()->format('m/d/y');
                $payer = $this->importData['currentRow'][ARAgingReportImport::PAYER];
                $description = ["Workflow created: " . $created . ". Payer: " . $payer];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 317: //Re-Auth GA (Authorization Report)
                $description = [
                    'End date: ' . (trim($this->importData['currentRow'][100]) ?? ''),
                    'Label: ' . (trim($this->importData['currentRow'][146]) ?? '')
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 322 ://H.R Benefits
            case 323 ://H.R Termination
                $this->importData['description'] = null;
                break;
            case 326 ://RBT NE Credentialing - Confirmed
                $this->importData['description'] = null;
                break;
            case 325 ://BCBA NE Credentialing - Confirmed
                $this->importData['description'] = null;
                break;
            case 455: //Follow up (Managed Care)
            case 351: //Monthly Reminder for Aging:
                $currentMonth = Carbon::now()->format('F Y');
                $description = [
                    "For the month of: " . $currentMonth,
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 329: //Monthly Reminder for Billing:
                $previousMonth = Carbon::now()->subMonth()->format('F Y');
                $description = [
                    "For the month of: " . $previousMonth,
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 334: //AR:End of Month Tasks
                $previousMonth = Carbon::now()->subMonth()->format('F Y');
                $description = [
                    "For the month of: " . $previousMonth,
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 299: //Weekly Reminder for LTC Report
                $description = [
                    "Date: " . Carbon::now()->format('m/d/Y'),
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 461: //Weekly Medi Files
            case 348: //Weekly - Tuesday Reminders
                $description = [
                    "Date: " . Carbon::now()->format('m/d/Y'),
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 376 ://RBT IN Onboarding
                $this->importData['description'] = null;
                break;
            case 451 ://Medicaid Pending
            case 454 ://Follow up (Private)
            case 452 ://Follow up (Medicare)
            case 453 ://Follow up (Medicaid)
            case 450 ://New Medicaid Admission
            case 375 ://BCBA IN Credentialing
            case 474 ://Hospice Follow up
            case 475 ://Private Coinsurance
            case 506 ://360 Bucket Covering a Balance
            case 607 ://360 Bucket Covering a Balance
            case 665 ://360 Bucket Covering a Balance
            case 680 ://360 Bucket Covering a Balance
            case 507 ://Medicaid Bad Debt
                $this->importData['description'] = null;
                break;
            case 463: //Monthly MVP Report
            case 462: //Monthly Resident Roster
            case 347: //Monthly Patient Roster Report
                $description = [
                    "Date: " . Carbon::now()->format('m/d/Y'),
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 352: //MCA: UB's Stuck in Trials
                $description = [
                    "Workflow created: " . Carbon::now()->format('m/d/y') .
                    ". Payer: " . $this->importData['currentRow'][PCCUBClaimsStuckInTrialsReportImport::PAYER] .
                    ". Statement start: " . Carbon::parse($this->importData['currentRow'][PCCUBClaimsStuckInTrialsReportImport::FROM])->format('m/d/Y') .
                    ". Total Charge: " . $this->importData['currentRow'][PCCUBClaimsStuckInTrialsReportImport::AMOUNT]
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 333: //MCA: UB's in Edit / Submit
                $description = ["Workflow created: " . Carbon::now()->format('m/d/y') . ". Payer: " . $this->importData['currentRow'][PCCUBClaimsInEditSubmitReportImport::PAYER] . ".  Bill type: " . ltrim($this->importData['currentRow'][PCCUBClaimsInEditSubmitReportImport::BILL_TYPE], "0") . ".  From: " . Carbon::parse($this->importData['currentRow'][PCCUBClaimsInEditSubmitReportImport::FROM])->format('m/d/Y')];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 460: //Medicare A UBs Not Generated
            case 340: //MCA: UB's Not Generated
                $description = ["Workflow created: " . Carbon::now()->format('m/d/y') . ". Payer: " . $this->importData['currentRow'][PCCUBClaimsNotGeneratedReportImport::PAYER]];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 459: //Allure Bi-Weekly Reminders
            case 393: //Bi-Weekly Reminders
                $description = [
                    "Date: " . Carbon::now()->format('m/d/Y'),
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 469: //Assessment NE Workflow
            case 439: //Intake NC Workflow Apex ABA Therapy
            case 397: //Intake NC Workflow
            case 184://Assessment Workflow
            case 373: //Intake IN Workflow
            case 414: //Assessment Workflow
            case 582: //Assessment NC Workflow
                $email = $this->importData['currentRow'][CentralReachContactsReportImport::EMAIL];
                $phoneCell = $this->importData['currentRow'][CentralReachContactsReportImport::PHONE];
                $phoneHome = $this->importData['currentRow'][CentralReachContactsReportImport::PHONEHOME];
                $label = $this->importData['currentRow'][CentralReachContactsReportImport::LABEL];
                $combined = trim(preg_replace('/,+/', ',', $email . "," . $phoneCell . "," . $phoneHome . "," . $label), ",");
                $description = [$combined];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 398 :////RBT NC Onboarding
                $this->importData['description'] = null;
                break;
            case 304: //TPL Change Workflow
                $description = [
                    "Admission date: " . Carbon::parse($this->importData['currentRow'][DetailedCensusNewReportImport::ADMISSION_DATE])->format('m/d/y'),
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 490: //Generate Statements
                $nextMonth = Carbon::now()->addMonth()->format('F Y');
                $description = [
                    "Generate Statements for " . $nextMonth,
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 493: //BOM: Discharge in MEDI
                $effective = ($this->importData['currentRow'][ActionSummaryReportImport::EFFECTIVE_DATE] ? (trim(Carbon::parse($this->importData['currentRow'][ActionSummaryReportImport::EFFECTIVE_DATE])->format('m/d/Y'))) : '');
                $payer = $this->importData['currentRow'][ActionSummaryReportImport::PAYER];
                $description = ["Discharge Date: " . $effective . ". Payer: " . $payer];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 497: //Monthly Premium Check Requests
                $currentMonth = Carbon::now()->format('F Y');
                $description = [
                    "For the month of: " . $currentMonth,
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 836: //Month End Billing:
                $previousMonth = Carbon::now()->subMonth()->format('F Y');
                $description = [
                    "For the month of: " . $previousMonth,
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 476: //Rede Due Workflow
                $description = [
                    "Rede Due on: " . Carbon::parse($this->importData['currentRow'][ResidentListReportImport::$MEDICAID_RECERTIFICATION_DATE])->format('m/d/Y')
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 778: //Cleanup Medicaid Recertification Date
                $description = [
                    "Current MCD Recert date is: " . Carbon::parse($this->importData['currentRow'][ResidentListReportImport::$MEDICAID_RECERTIFICATION_DATE])->format('m/d/Y')
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 517: //Admit Pack Needed
                $effective = ($this->importData['currentRow'][ActionSummaryReportImport::EFFECTIVE_DATE] ? (trim(Carbon::parse($this->importData['currentRow'][ActionSummaryReportImport::EFFECTIVE_DATE])->format('m/d/Y'))) : '');
                $payer = $this->importData['currentRow'][ActionSummaryReportImport::PAYER];
                $description = ["Payer Change date: " . $effective . ". Payer: " . $payer];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 834: //Month End Billing:
                $previousMonth = Carbon::now()->subMonth()->format('F Y');
                $description = [
                    "For the month of: " . $previousMonth,
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 603: //Bank Activity (Cash)
            case 649: //Bank Activity (Cash)
            case 696: //Bank Activity (Cash)
            case 601: //Triple Check
            case 647: //Triple Check
            case 694: //Triple Check
            case 602: //Medicare and HMO Billing
            case 648: //Medicare and HMO Billing
            case 695: //Medicare and HMO Billing
            case 600: //Ancillary Bills
            case 646: //Ancillary Bills
            case 693: //Ancillary Bills
            case 599: //Hospice Payers
            case 645: //Hospice Payers
            case 692: //Hospice Payers
            case 598: //Medicaid Payers Billing
            case 644: //Medicaid Payers Billing
            case 691: //Medicaid Payers Billing
            case 596: //Discharges
            case 643: //Discharges
            case 690: //Discharges
            case 595: //Census
            case 642: //Census
            case 689: //Census
            case 590: //Private Pay (Statements)
            case 641: //Private Pay (Statements)
            case 688: //Private Pay (Statements)
            case 594: //HMO Prep

            case 664: //Bank Activity (Cash)
            case 662: //Triple Check
            case 663: //Medicare and HMO Billing
            case 661: //Ancillary Bills
            case 660: //Hospice Payers
            case 659: //Medicaid Payers Billing
            case 658: //Discharges
            case 657: //Census
            case 656: //Private Pay (Statements)
            case 679: //Bank Activity (Cash)
            case 677: //Triple Check
            case 678: //Medicare and HMO Billing
            case 676: //Ancillary Bills
            case 675: //Hospice Payers
            case 674: //Discharges
            case 673: //Census
            case 672: //Private Pay (Statements)
                $currentMonth = Carbon::now()->format('m/d/Y');
                $description = [
                    "For the month of: " . $currentMonth,
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 604: //Weekly TX Billing
                $description = [
                    "For the week of: " . Carbon::now()->format('m/d/Y'),
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 609: //Quarterly Task Reminders
                $currentMonth = date('n');
                $quarter = ceil($currentMonth / 3);
                $description = [
                    "Quarter " . $quarter . " reminders",
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 838: //Month End Billing:
                $previousMonth = Carbon::now()->subMonth()->format('F Y');
                $description = [
                    "For the month of: " . $previousMonth,
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 841: //MEDI Discharge Workflow
                $effective = ($this->importData['currentRow'][ActionSummaryReportImport::EFFECTIVE_DATE] ? (trim(Carbon::parse($this->importData['currentRow'][ActionSummaryReportImport::EFFECTIVE_DATE])->format('m/d/Y'))) : '');
                $description = ["Discharge in MEDI Effective: " . $effective];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 775: //New Medicaid Admission
                $effective = ($this->importData['currentRow'][ActionSummaryReportImport::EFFECTIVE_DATE] ? (trim(Carbon::parse($this->importData['currentRow'][ActionSummaryReportImport::EFFECTIVE_DATE])->format('m/d/Y'))) : '');
                $payer = $this->importData['currentRow'][ActionSummaryReportImport::PAYER];
                $description = ["Admit Date: " . $effective . ". Payer: " . $payer];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 829: //Month End Billing:
                $previousMonth = Carbon::now()->subMonth()->format('F Y');
                $description = [
                    "For the month of: " . $previousMonth,
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 1022: //Status Change from Skilled to MCD Pending FIX
                $effective = ($this->importData['currentRow'][ActionSummaryReportImport::EFFECTIVE_DATE] ? (trim(Carbon::parse($this->importData['currentRow'][ActionSummaryReportImport::EFFECTIVE_DATE])->format('m/d/Y'))) : '');

                $payer = $this->importData['currentRow'][ActionSummaryReportImport::PAYER];
                $prior_payer = $this->importData['currentRow'][ActionSummaryReportImport::PRIOR_PAYER];
                $description = ["Eff. date: " . $effective . ".  Prior Payer: " . $prior_payer. ". Payer: " . $payer];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 1049: //Admissions Log
                $effective = ($this->importData['currentRow'][ActionSummaryReportImport::EFFECTIVE_DATE] ? (trim(Carbon::parse($this->importData['currentRow'][ActionSummaryReportImport::EFFECTIVE_DATE])->format('m/d/Y'))) : '');

                $payer = $this->importData['currentRow'][ActionSummaryReportImport::PAYER];
                $description = ["Effective date: " . $effective .". Payer: " . $payer];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 1066: //Medicaid Discharge
                $effective = ($this->importData['currentRow'][ActionSummaryReportImport::EFFECTIVE_DATE] ? (trim(Carbon::parse($this->importData['currentRow'][ActionSummaryReportImport::EFFECTIVE_DATE])->format('m/d/Y'))) : '');
                $description = ["Effective date: " . $effective];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case 1076: //Bill Secondary Payer
                $description = [
                    " Bill Secondary Payer. Generated on " . Carbon::now()->format('n/j/Y'),
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
        }
    }

    /**
     * @param $template
     * @param $companyId
     * @param $residentId
     * @param $balanceId
     * @param $facilityId
     * @param bool $email_sent
     * @return mixed
     */
    public function createWorkflow($template, $companyId, $residentId, $balanceId, $facilityId, $email_sent = true)
    {

        $workflowData = [
            'name' => $template->name,
            'description' => $this->importData['description'],
            'color' => $template->color,
            'email_sent' => $email_sent,
            'workflow_template_id' => $template->id,
            'company_id' => $companyId,
            'resident_id' => $residentId,
            'balance_id' => $balanceId,
        ];
        if ($template->attached_to === WorkflowTemplate::ATTACHED_TO_FACILITY) {
            $workflowData['facility_id'] = $facilityId;
            $this->taskService->prepareAdditionalTaskData(WorkflowTemplate::ATTACHED_TO_FACILITY, LogModel::EVENT_CREATE);
        } else if ($template->attached_to === WorkflowTemplate::ATTACHED_TO_PAYER) {
            $workflowData['payer_id'] = $this->payerId;
            if ($this->payerTypeId != null) {
                $workflowData['payer_type_id'] = $this->payerTypeId;
            }
            $this->taskService->prepareAdditionalTaskData(WorkflowTemplate::ATTACHED_TO_PAYER, LogModel::EVENT_CREATE);
        } else if ($template->attached_to === WorkflowTemplate::ATTACHED_TO_BUCKET) {
            $balanceTempId = $balanceId;
            $workflowData['bucket_id'] = $this->bucketId;
            $workflowData['balance_id'] = Null;
            $this->taskService->prepareAdditionalTaskData(WorkflowTemplate::ATTACHED_TO_BUCKET, LogModel::EVENT_CREATE, $period = $this->bucketType);
        } else if ($template->attached_to === WorkflowTemplate::ATTACHED_TO_PAYERTYPE) {
            $workflowData['payer_type_id'] = $this->payerTypeId;
            $this->taskService->prepareAdditionalTaskData(WorkflowTemplate::ATTACHED_TO_PAYERTYPE, LogModel::EVENT_CREATE);
        } else if ($template->attached_to === WorkflowTemplate::ATTACHED_TO_STAFF) {
            $workflowData['staff_id'] = $this->staffId;
            $this->taskService->prepareAdditionalTaskData(WorkflowTemplate::ATTACHED_TO_STAFF, LogModel::EVENT_CREATE);
        } else if ($template->attached_to === WorkflowTemplate::ATTACHED_TO_RESIDENT) {
            $this->taskService->prepareAdditionalTaskData(WorkflowTemplate::ATTACHED_TO_RESIDENT, LogModel::EVENT_CREATE);
        } else if ($template->attached_to === WorkflowTemplate::ATTACHED_TO_BALANCE) {
            $this->taskService->prepareAdditionalTaskData(WorkflowTemplate::ATTACHED_TO_BALANCE, LogModel::EVENT_CREATE);
        } else if ($template->attached_to === WorkflowTemplate::ATTACHED_TO_COMPANY) {
            $this->taskService->prepareAdditionalTaskData(WorkflowTemplate::ATTACHED_TO_COMPANY, LogModel::EVENT_CREATE);
        }
        $workflow = $this->workflowRepository->createNew($workflowData);
        $this->workflowRepository->save($workflow);
        $this->workflowLogService->createNewWorkflowLog($workflow->id, WorkflowLog::EVENT_CREATE);
        // Task should have balanceId to show all balances data associated with tasks
        if ($this->bucketId) {
            $workflow->balance_id = $balanceTempId;
        }
        $taskTemplates = $template->taskTemplates()->get();
//        $workflowTasks = Cache::remember('workflow_template_'.$template->id.'_tasks', 86400, function () use($template) {
//            return  $template->tasksTemplates()->get();
//        });
        if ($taskTemplates->count()) {
            $this->taskService->assignTasksToWorkflow($facilityId, $template->creator_id, $workflow, $taskTemplates);
        }
        return $workflow;
    }

    /**
     * @param $balanceId
     * @param $userId
     * @param $balanceType
     * @return mixed
     */
    public function createWorkflowBucket($balanceId, $balanceType, $companyId)
    {
        $balance = Balance::where('id', $balanceId)->first();
        $date = null;
        $companyCode = $this->getCompanyId($companyId);
        //Get Workflow Bucket Date and store in Workflow_buckets Table
        App('App\ARP\Bucket\Services\BucketService')->setShiftDate(null);
        $bucketDate = App('App\ARP\Bucket\Services\BucketService')->getBucktDate($balanceType, $companyId, $companyCode);
        if ($bucketDate) {
            $date = $bucketDate->endOfMonth();
        }
        $workflowBucketData = [
            'user_id' => Auth::user()->id,
            'bucket_name' => $balanceType,
            'balance_id' => $balanceId,
            'bucket_balance' => $balance->{$balanceType},
            'bucket_name_current' => $balanceType,
            'bucket_date' => $date
        ];
        $workflow = $this->workflowBucketRepository->createNew($workflowBucketData);
        $this->workflowBucketRepository->save($workflow);
        return $workflow;
    }

    /**
     * @param $rules
     */
    private function checkBusinessRules($rules)
    {
        //for all workflow_templates where its set cron_jobs and have to be active (business_rules are empty)
        if (isset($rules['cron_job_set']) && $rules['cron_job_set'] == true) {
            $this->businessRulesState = false;
            return;
        }
//        if((Arr::has($rules, 'rule') || (count($rules) == 1 && Arr::has($rules, 'conditions'))) && count(array_filter($rules['conditions'], function ($item){ return is_bool($item);})) == count($rules['conditions'])){
        if (!count($rules)) {
            $this->businessRulesState = true;
        } elseif ((Arr::has($rules, 'rule') && !Arr::has($rules, 'conditions')) || (Arr::has($rules, 'conditions') && count(array_filter($rules['conditions'], function ($item) {
                    return is_bool($item);
                })) == count($rules['conditions']))) {
            $this->businessRulesState = $this->checkSimpleRules($rules);
        } else {
            $rules = array_map(array(&$this, 'checkSimpleRules'), $rules);
            $this->checkBusinessRules($rules);
        }
    }

    /**
     * @param $rules
     * @return array|bool|mixed
     */
    private function checkSimpleRules($rules)
    {
        if (is_array($rules)) {
            if (Arr::has($rules, 'column') || Arr::has($rules, 'columns')) {
//            if(Arr::has($rules, 'column') || (count($rules) == 1 && Arr::has($rules, 'rule'))){
                $checkRules = $this->checkRule($rules);
                if ($this->isTestWorkflow) {
                    $this->checkRuleMatch($rules, $checkRules);
                }
                return $checkRules;
            } else if ((Arr::has($rules, 'rule') || (count($rules) == 1 && Arr::has($rules, 'conditions'))) && count(array_filter($rules['conditions'], function ($item) {
                    return is_bool($item);
                })) == count($rules['conditions'])) {
                return $this->checkNestedRule($rules);
            } else {
                return array_map(array(&$this, 'checkSimpleRules'), $rules);
            }
        }
        return $rules;
    }

    /**
     * @param $rule
     * @return bool|mixed
     */
    private function checkNestedRule($rule)
    {
        $state = $rule['conditions'][0];
        foreach ($rule['conditions'] as $key => $item) {
            if ($key > 0 && $rule['rule'] == "AND") {
                $state = $state && $item ? true : false;
            } elseif ($key > 0 && $rule['rule'] == "OR") {
                $state = $state || $item ? true : false;
            }
        }
        return $state;
    }

    /**
     * @param $column
     * @return mixed
     */
    private function searchValueByColumnNameInReport($rule)
    {
        //get value from carbon functions not from column
        if (isset($rule['value_carbon_column'])) {
            $arrayColumn = explode(', ', $rule['value_carbon_column']);
            $functionName = array_shift($arrayColumn);
            $arguments = implode(',', $arrayColumn);
            return call_user_func(['App\Managers\TemplateRuleManager', $functionName], empty($arguments) ?: $arguments);
        }

        if (Arr::has($rule, 'column') && is_array($rule['column'])) {
            if (Arr::has($rule, 'column_values') && count(array_filter(array_values($rule['column']), 'is_int')) === count($rule['column'])) {
                foreach ($this->importData['currentRow'] as $key => $value) {
                    if (in_array($key, $rule['column']) && $rule['column_equal'] == '!=' && empty($rule['column_values'])) {
                        if (strlen($value)) {
                            return $rule['column_return'] == 'name' ? $this->importData['report']->columns[$key] : $value;
                        }
                    }
                }
                return false;
            } else {
                return $this->importData['currentRow'][$rule['column'][0]];
            }
            return false;
        }
        if (Arr::has($rule, 'column') && $rule['column'] == "") {
            return null;
        }

        $key = array_search($rule['column'], AbstractReportImport::$csvHeaders);

        $key === false
            ? dump(
            'Column ' . $rule['column'] . ' not found!
                     Time: ' . Carbon::now()->toString() . ',
                     Company_id: ' . $this->importData['facility']->company_id . ',
                     Balance_id: ' . $this->importData['balance']->id . ',
                     Resident_id: ' . $this->importData['resident']->id . ' ' . $this->importData['resident']->first_name . ' ' . $this->importData['resident']->last_name
        )
            : null;

        if (Arr::has($rule, 'position')) {
            //TODO refactor customisation
            if ($rule['column'] == 'Alt. Care Level' && $rule['position'] == 'next_row' && Arr::has($this->importData['currentRow'], $rule['position'])) {
                $this->importData['description'] .= 'New ' . $rule['column'] . ': ' . $this->importData['currentRow'][$rule['position']][$key];
            }
            return Arr::has($this->importData['currentRow'], $rule['position']) ?
                $this->importData['currentRow'][$rule['position']][$key] : false;
        }
        return $this->importData['currentRow'][$key];
    }

    /**
     * @param $column
     * @return mixed
     */
    private function searchValuesByColumnsNamePatterInReport($pattern)
    {
        $values = [];
        foreach ($this->importData['report']->columns as $key => $column) {
            if (preg_match($pattern, $column, $matches)) {
                $values[] = $this->importData['currentRow'][$key];
            }
        }
        return $values;
    }

    /**
     * @param $rule
     * @return bool
     */
    private function checkRule($rule)
    {
        if (Arr::has($rule, 'column')) {
            $value = $this->searchValueByColumnNameInReport($rule);
            if (in_array($rule['column'], ['OT_SOC', 'ST_SOC']) && $rule['rule'] == "AND" && $rule['equal'] == "!=") {
                if ($value) {
                    $countExistWorkflows = 0;
                    switch ($rule['column']) {
                        case 'OT_SOC':
                            $newDate = Carbon::parse($this->importData['currentRow'][OptimaTherapyReportImport::OT_KEY]);
                            break;
                        case 'ST_SOC':
                            $newDate = Carbon::parse($this->importData['currentRow'][OptimaTherapyReportImport::ST_KEY]);
                            break;
                    }
                    $existWorkflows = $this->importData['resident']
                        ->workflows()
                        ->where('name', $this->importData['template']->name)
                        ->get();
                    $existWorkflows->each(function ($item, $key) use ($newDate, &$countExistWorkflows) {
                        if ($item->description) {
                            $oldDate = str_replace("SOC: ", "", $item->description);
                            if ($this->checkDataFormat($oldDate, 'm/d/Y')) {
                                $oldDate = Carbon::createFromFormat('m/d/Y', $oldDate);
                                Carbon::parse($oldDate)->gt($newDate) ? $countExistWorkflows++ : Null;
                            }
                        }
                    });
                    return $countExistWorkflows ? false : true;
                } else {
                    return false;
                }
            } elseif ((in_array($rule['column'],
                        ['EffectiveDate',
                            'Address Ineffective Date',
                            'Discharge Date',
                            'Case ID',
                            'Effective Date',
                            'Company Name',
                            'Response Date',
                            'Alt Care Level Change Date'
                        ]) || Arr::has($rule, 'description_search'))
                && Arr::has($rule, 'value')
                && $rule['rule'] == "AND" && $rule['equal'] == "!=") {
                if ($value) {
                    switch ($rule['column']) {
                        case 'Discharge Date':
                        case 'Effective Date':
                        case 'PT_SOC':
                            $value = Carbon::parse($value)->format('m/d/Y');
                            break;
//                        case 'EffectiveDate':
//                            $date = $this->importData['currentRow'][2];
//                            break;
//                        case 'Address Ineffective Date':
//                            $date = $this->importData['currentRow'][6];
//                            break;
                    }

                    $column = Arr::has($rule, 'description_search') ? $rule['description_search'] : $rule['column'];

                    $existWorkflows = $this->importData['resident']
                        ->workflows()
                        ->where('name', $this->importData['template']->name)
                        ->where($rule['value'], 'like', '%' . $column . ': ' . $value . '%')
                        ->count();

                    //TODO refactor customisation
                    Arr::has($rule, 'description_search') && $rule['description_search'] == 'Alt Care Level Change Date' && !$existWorkflows ?
                        $this->importData['description'] = $column . ': ' . $value . '. ' . $this->importData['description'] : null;
//                    Arr::has($rule, 'description_search') && !$existWorkflows ?
//                        $this->importData['description'] .= $column.': '.$value.' '.$this->importData['description'] : null;
                    return $existWorkflows ? false : true;
                } else {
                    return false;
                }
            } elseif ($rule['rule'] == "OR" && $rule['equal'] == "=") {
                if (Arr::has($rule, 'by_field') && Arr::has($rule, 'table')) {
                    return in_array(trim($this->importData[$rule['table']]->{$rule['by_field']}), $rule['values']);
                }
                //TODO refactor customisation
                $rule['column'] == 'Alt. Care Level' && in_array(trim($value), $rule['values']) && !Arr::has($rule, 'position') ?
                    $this->importData['description'] = 'Original ' . $rule['column'] . ': ' . trim($value) . '. ' : null;

                return in_array(trim($value), $rule['values']);
            } elseif ($rule['rule'] == "AND" && $rule['equal'] == "=") {
                $value = $this->convertToZero($value);
                $ruleValues = is_array($rule['values']) ? $rule['values'] : [$rule['values']];
                return in_array(trim($value), $ruleValues);
            } elseif ($rule['rule'] == "AND" && $rule['equal'] == "!=") {
                if (Arr::has($rule, 'by_field') && Arr::has($rule, 'table')) {
                    return !in_array(trim($this->importData[$rule['table']]->{$rule['by_field']}), $rule['values']);
                }
                $value = $this->convertToZero($value);
                $ruleValues = is_array($rule['values']) ? $rule['values'] : [$rule['values']];
                return $value !== false ? !in_array(trim($value), $ruleValues) : false;
            } elseif ($rule['rule'] == "AND" && $rule['equal'] == "! LIKE") {
                foreach ($rule['values'] as $item) {
                    if (strpos(strtolower($value), strtolower($item)) !== false) {
                        return false;
                    }
                }
                return true;
            } elseif ($rule['rule'] == "OR" && $rule['equal'] == "LIKE") {
                $state = false;
                foreach ($rule['values'] as $item) {
                    $firstCharacter = substr($item, 0, 1);
                    //string starts with
                    if ($firstCharacter == '%') {
                        $item = substr($item, 1);
                        $state = str_starts_with(strtolower($value), strtolower($item));
                    } else {
                        if (strpos(strtolower($value), strtolower($item)) !== false) {
                            $state = true;
                        }
                    }
                }
                return $state;
            } elseif ($rule['rule'] == "OR" && $rule['equal'] == "MATCH") {
                $state = false;
                foreach ($rule['values'] as $item) {
                    if (strpos($value, $item) !== false) {
                        $state = true;
                    }
                }
                return $state;
            } elseif ($rule['rule'] == "OR" && $rule['equal'] == "NOT_SAME_RESIDENT") {
                //This is for code = 298 AND 464
                $state = false;
                foreach ($rule['values'] as $item) {
                    if (strpos(strtolower($value), strtolower($item)) !== false) {
                        $payerIndex = $this->getColumnKey($this->importData['report']->columns, 'Payer Desc');
                        $residentIndex = $this->getColumnKey($this->importData['report']->columns, 'Resident ID');
                        $totalIndex = $this->getColumnKey($this->importData['report']->columns, 'Total');
                        $resident = $this->importData['currentRow'][$residentIndex];
                        if ($this->importData['template']->code == 464) {
                            $matched_line = $this->matchResident($residentIndex, $resident, $payerIndex, 'Medicare A', $totalIndex, 1, 'Medicare B');
                        } else {
                            $matched_line = $this->matchResident($residentIndex, $resident, $payerIndex, 'Medicare A', $totalIndex, 1, null);
                        }
                        $state = $matched_line > 0 ? false : true;

                    }
                }
                return $state;

            } elseif ($rule['rule'] == "OR" && $rule['equal'] == "BEGINS") {
                $state = false;
                foreach ($rule['values'] as $item) {
                    if (preg_match('#^' . $item . '?#i', $value) === 1) {
                        $state = true;
                    }
                }
                return $state;
            } elseif ($rule['rule'] == "AND" && in_array($rule['equal'], ['>', '<', '<>', '==', '<=', '>='])) {
                //if its $ sing or something else in front of string in table ex: $1.000.000
                if (is_int($rule['values'])) {
                    $value = $this->clean($value);
                }
                return eval("return " . floatval($value) . " " . $rule['equal'] . " " . $rule['values'] . ";");
            } elseif ($rule['rule'] == "AND" && $rule['equal'] == '<=>') {
                if ($rule['values']) {
                    $range = $rule['values'];
                    if (!is_array($range) || count($range) < 2) {
                        return false;
                    }
                    sort($range);
                    if (floatval($value) > floatval($range[0]) && $value < floatval($range[1])) {
                        return true;
                    }
                    return false;
                }
                return false;
            } elseif ($rule['rule'] == "currentDay") {
                //This condition is to bypass any column from sheet and check if current day is matched
                $day = Carbon::today()->day;
                $arrayColumn = $rule['value'];
                switch ($rule['equal']) {
                    case '=':
                        return $day == $rule['value'];
                    default :
                        return false;
                }
            } elseif ($rule['rule'] == "sum") {
                $sum = 0;
                foreach ($rule['column'] as $column) {
                    $rowValue = floatval($this->importData['currentRow'][$column]);
                    $sum = $sum + $rowValue;
                }
                switch ($rule['equal']) {
                    case '<':
                        return $sum < $rule['value'];
                    default :
                        return false;
                }
            } elseif ($rule['rule'] == "date") {

                if ($value) {

                    $dateFormat = $this->getDateFormatByString($value);
                    if ($dateFormat) {
                        $dateFromReport = Carbon::createFromFormat($dateFormat, $value);
                    } else {
                        dump('TInvalid date format');
                        dump($rule);
                        return false;
                    }

                    if (isset($rule['value_from_function']) && ($rule['value_from_function'] == true)) {
                        $dateFromReport = strtotime($value);
                        $arrayColumn = explode(', ', $rule['value']);
                        $functionName = array_shift($arrayColumn);
                        $arguments = implode(',', $arrayColumn);

                        $dateFromRule = call_user_func(['App\Managers\TemplateRuleManager', $functionName], empty($arguments) ?: $arguments);
                        $dateFromRule = strtotime($dateFromRule);
                        switch ($rule['equal']) {
                            case '<':
                                return $dateFromReport < $dateFromRule;
                            case '<=':
                                return $dateFromReport <= $dateFromRule;
                            case '>':
                                return $dateFromReport > $dateFromRule;
                            case '>=':
                                return $dateFromReport >= $dateFromRule;
                            case '==':
                                return $dateFromReport == $dateFromRule;
                            default :
                                return false;
                        }
                    }

                    switch ($rule['equal']) {
                        case '+':
                            $data = Carbon::now()->addDays($rule['value']);
                            break;
                        case '-':
                            $data = Carbon::now()->subDays($rule['value']);
                            break;
                        case '=':
                            $data = Carbon::now();
                            break;
                        case '>':
                            $data = Carbon::now();
                            if ($dateFormat = $this->getDateFormatByString($rule['value'])) {
                                $data = Carbon::createFromFormat($dateFormat, $rule['value']);
                                return $dateFromReport->gt($data);
                            } else {
                                dump('Invalid date format');
                                dump($rule);
                                return false;
                            }
                            break;
                        case '<':
                            $data = Carbon::now();
                            if ($dateFormat = $this->getDateFormatByString($rule['value'])) {
                                $data = Carbon::createFromFormat($dateFormat, $rule['value']);
                                return $dateFromReport->lt($data);
                            } else {
                                dump('Invalid date format');
                                dump($rule);
                                return false;
                            }
                            break;
                        case '>=':
                            $dateFromRule = $this->getDateFromRule($rule['value']);
                            if (!$dateFromRule) {
                                dump('Invalid date format');
                                dump($rule);
                                return false;
                            }
                            return $dateFromReport->gte($dateFromRule);
                        case '<=':
                            $dateFromRule = $this->getDateFromRule($rule['value']);
                            if (!$dateFromRule) {
                                dump('Invalid date format');
                                dump($rule);
                                return false;
                            }
                            return $dateFromReport->lte($dateFromRule);
                    }
                    return $dateFromReport->diffInDays($data) == 0 ? true : false;
                } else {
                    return false;
                }
            } elseif ($rule['rule'] == 'sum' && null !== $this->sumByColumns && count($this->sumByColumns) > 0 && isset($rule['column_where'])) {

                $whereColumnKey = $this->getColumnKey($this->importData['report']->columns, $rule['column_where']);

                if (!$whereColumnKey) {
                    return false;
                }

                $sum = $this->sumByColumns[$this->importData['currentRow'][$whereColumnKey]];
                if (!$sum) {
                    return false;
                }

                return eval("return " . floatval($sum) . " " . $rule['equal'] . " " . $rule['values'] . ";");

            } else {
                return false;
            }

        } elseif (Arr::has($rule, 'columns')) {
            if (Arr::has($rule, 'pattern')) {
                $values = $this->searchValuesByColumnsNamePatterInReport($rule['pattern']);
                if (count($values)) {
                    if ($rule['rule'] == "OR" && $rule['equal'] == "=") {
                        return boolval(count(array_intersect($values, $rule['values'])));
                    } else {
                        return false;
                    }
                }
                return false;
            } elseif (is_array($rule['columns'])) {
                return false;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    /**
     * @param array $columnsArray
     * @param string $columnName
     * @return false|int|string
     */
    private function getColumnKey(array $columnsArray, string $columnName)
    {
        $key = array_search($columnName, $columnsArray);
        //if $this->importData['report']->columns is nested in another array
        if (isset($columnsArray[0]) && is_array($columnsArray[0])) {

            foreach ($columnsArray as $columns) {
                if ($key = array_search($columnName, $columns)) {
                    break;
                }
            }
        }

        return $key;
    }

    /**
     * @param $residentIndex
     * @param $resident
     * @param $payerIndex
     * @param $payer
     * @param $totalIndex
     * @param $total
     */
    public function matchResident($residentIndex, $resident, $payerIndex, $payer, $totalIndex, $total, $payerB)
    {
        $collectionRows = $this->rowsCollection->skip(1);
        $match_collection = $payerB ? [$payer, $payerB] : [$payer];

        $match = $collectionRows->where($residentIndex, '=', $resident)
            //->where($payerIndex,'=' , $payer )
            ->whereIn($payerIndex, $match_collection)
            ->where($totalIndex, '>', $total);
        return count($match);
    }

    /**
     * @param $str
     * @return false|string
     */
    private function getDateFormatByString($str)
    {
        $formats = ['n/j/Y', 'n/j/Y G:i', 'm/d/Y', 'H:i', 'Y-m-d H:i', 'm/d/Y H:i', 'Y-m-d'];
        foreach ($formats as $format) {
            $d = DateTime::createFromFormat($format, $str);
            if ($d && $d->format($format) == $str) {
                return $format;
            }
        }
        return false;
    }

    /**
     * @param string $value
     * @return Carbon|false
     */
    private function getDateFromRule(string $value)
    {
        if (str_starts_with($value, '-')) {
            $value = (int)ltrim($value, '-');
            return Carbon::now()->subDays($value);
        }

        if (str_starts_with($value, '+')) {
            $value = (int)ltrim($value, '+');
            return Carbon::now()->addDays($value);
        }

        if ($value !== '0') {
            if ($dateFormat = $this->getDateFormatByString($value)) {
                return Carbon::createFromFormat($dateFormat, $value);
            } else {
                return false;
            }
        }

        return Carbon::now();
    }

    /**
     * @param array $filters
     * @return mixed
     */
    public function workflowNotArchivedBalancesTotalSum($filters = [])
    {
        $authUser = Auth::user();
        $balance = \App\Models\Balance::where('company_id', $authUser->company->id)->whereHas('facility', function ($query) use ($authUser, $filters) {
            if (!$authUser->isStaff() && !Arr::has($filters, 'facilities')) {
                $query->select(\DB::raw(1))->where('enabled', true);
            }
        });
        if (Arr::has($filters, 'facilities')) {
            $balance->whereIn('facility_id', Arr::get($filters, 'facilities'));
        }
        $permissions = $this->checkFacilityPermissions($authUser);
        if (!Arr::has($filters, 'facilities') && $permissions == UserPermission::FACILITY_TO_USER) {
            $enabledFacilities = App('App\ARP\Facility\Services\FacilityService')->getEnabledFacilities(Auth::user()->company_id);
            $userEnabledFacilities = $authUser->facilities->pluck('id')->toArray();
            $enabledFacilities = array_intersect($enabledFacilities, $userEnabledFacilities);
            $balance->whereIn('facility_id', $enabledFacilities);
        }
        $withoutWorkflow = clone $balance;
        $withoutWorkflow = $withoutWorkflow->whereDoesntHave('workflows', function ($query) {
            $query->select(\DB::raw(1));
        });


        $incompleteTaskOverDue = clone $balance;
        $incompleteTaskOverDue = $incompleteTaskOverDue->whereHas('workflows', function ($query) {
            $query->select(\DB::raw(1))->whereHas('tasks', function ($taskQuery) {
                $taskQuery->select(\DB::raw(1))->where(function ($subQuery) {
                    $subQuery->selectRaw('MAX(due_date)')->whereIn('status', [1, 2])
                        ->whereDate('due_date', '>', today()->toDateString());
                });
            });
        });

        $incompleteTaskOnTime = clone $balance;
        $incompleteTaskOnTime = $incompleteTaskOnTime->whereNotIn('id', clone $incompleteTaskOverDue->pluck('id'))->whereHas('workflows', function ($query) {
            $query->select(\DB::raw(1))->whereHas('tasks', function ($taskQuery) {
                $taskQuery->select(\DB::raw(1))->where(function ($subQuery) {
                    $subQuery->selectRaw('MAX(due_date)')->whereIn('status', [1, 2])
                        ->whereDate('due_date', '<=', today()->toDateString());
                });
            });
        });


        $completeWorkflow = clone $balance;
        $completeWorkflow = $completeWorkflow->whereHas('workflows', function ($query) {
            $query->select(\DB::raw(1))->whereHas('tasks', function ($taskQuery) {
                $taskQuery->select(\DB::raw(1))->where(function ($subQuery) {
                    $subQuery->whereIn('status', [3, 4]);
                });
            })->orWhereDoesntHave('tasks', function ($q) {
                $q->select(\DB::raw(1));
            });
        })->doesntHave('workflows', 'and', function ($query) {
            $query->select(\DB::raw(1))->whereHas('tasks', function ($taskQuery) {
                $taskQuery->select(\DB::raw(1))->where(function ($subQuery) {
                    $subQuery->whereIn('status', [1, 2]);
                });
            });
        });

        return collect(['balanceTotalSum' => $balance->sum('total'),
            'completeWorkflowsBalanceTotalSum' => $completeWorkflow->sum('total'),
            'incompleteOntimeWorkflowsBalanceTotalSum' => $incompleteTaskOnTime->sum('total'),
            'incompleteOverdueWorkflowsBalanceTotalSum' => $incompleteTaskOverDue->sum('total'),
            'balancesWithoutWorkflowsTotalSum' => $withoutWorkflow->sum('total')
        ]);

    }

    /**
     * @param array $filters
     * @return static
     */
    public function workflowIncompletePerFacilityBalancesTotal($filters = [])
    {
        $statusesNotDoneCodes = $this->taskStatusesService->getStatusCodesByCategory(TaskStatuses::STATUS_CATEGORY_NOT_DONE);
        $incomplateOntimeWorkflows = $this->workflowRepository->workflowsBalancesTotalSum($filters, 'incomplete', 'ontime', $statusesNotDoneCodes);
        $incomplateOntimeWorkflows = $incomplateOntimeWorkflows->filter(function ($workflow, $key) {
            return $workflow->tasks_count == $workflow->tasks_state_count;
        });
        $incomplateOverdueWorkflows = $this->workflowRepository->workflowsBalancesTotalSum($filters, 'incomplete', 'overdue', $statusesNotDoneCodes);

        $workflowTemplatesWithoutTasks = WorkflowTemplate::doesntHave('taskTemplates')
            ->where('company_id', Auth::user()->company_id)
            ->get();

        $workflowTemplatesWithoutTasks->each(function ($workflowTemplateWithoutTask) use (&$incomplateOntimeWorkflows, $filters) {
            $workflowsWithoutTasksBalanceTotalSum = $this->workflowRepository->workflowsBalancesTotalSumWithoutTasksByTemplateGroupByFacility($filters, $workflowTemplateWithoutTask);
            $incomplateOntimeWorkflows = $incomplateOntimeWorkflows->merge($workflowsWithoutTasksBalanceTotalSum);
        });

        $incompleteWorkflowsTotal = collect();
        $incomplateOntimeWorkflows->groupBy('facility_id')->map(function ($row) use (&$incompleteWorkflowsTotal) {
            if ($row->count()) {
                $incompleteWorkflowsTotal->push((object)[
                    'name' => $row->first()->facility_name,
                    'total_ontime' => $row->sum('total'),
                    'total_overdue' => 0,
                    'total' => $row->sum('total'),
                ]);
            }
        });

        $incomplateOverdueWorkflows->groupBy('facility_id')->map(function ($row) use (&$incompleteWorkflowsTotal) {
            if ($row->count()) {
                if ($incompleteWorkflowsTotal->where('name', $row->first()->facility_name)->count()) {
                    $incompleteWorkflowsTotal->where('name', $row->first()->facility_name)->first()->total_overdue = $row->sum('total');
                    $incompleteWorkflowsTotal->where('name', $row->first()->facility_name)->first()->total += $row->sum('total');
                } else {
                    $incompleteWorkflowsTotal->push((object)[
                        'name' => $row->first()->facility_name,
                        'total_ontime' => 0,
                        'total_overdue' => $row->sum('total'),
                        'total' => $row->sum('total'),
                    ]);
                }
            }
        });

        $totalOntimeSum = $incompleteWorkflowsTotal->sum('total_ontime');

        $totalOverdueSum = $incompleteWorkflowsTotal->sum('total_overdue');
        data_set($incompleteWorkflowsTotal, '*.total_ontime_sum', $totalOntimeSum);
        data_set($incompleteWorkflowsTotal, '*.total_overdue_sum', $totalOverdueSum);
        data_set($incompleteWorkflowsTotal, '*.totalSum', $totalOntimeSum + $totalOverdueSum);
        return $incompleteWorkflowsTotal->sortByDesc('total');
    }

    /**
     * @param array $filters
     * @return static
     */
    public function workflowIncompletePerBucketsBalancesTotal($filters = [])
    {
        $statusesNotDoneCodes = $this->taskStatusesService->getStatusCodesByCategory(TaskStatuses::STATUS_CATEGORY_NOT_DONE);

        $workflowsBuckets = $this->workflowRepository->workflowsBalancesBucketsTotalSum($filters, $statusesNotDoneCodes, true);
        $workflowsBalances = $this->workflowRepository->workflowsBalancesBucketsTotalSum($filters, $statusesNotDoneCodes, false);

        $incompleteWorkflows = $workflowsBuckets->merge($workflowsBalances);

        $workflowTemplatesWithoutTasks = WorkflowTemplate::doesntHave('taskTemplates')
            ->where('company_id', Auth::user()->company_id)
            ->whereIn('attached_to', [WorkflowTemplate::ATTACHED_TO_BALANCE, WorkflowTemplate::ATTACHED_TO_BUCKET])
            ->get();
        if ($workflowTemplatesWithoutTasks->isNotEmpty()) {
            $wf = $this->workflowRepository->workflowsBalancesBucketWithoutTasks($filters, $workflowTemplatesWithoutTasks);
            $incompleteWorkflows = $incompleteWorkflows->merge($wf);
        }
        $is24BucketCompany = CompanyService::is24BucketCompany($this->getCompanyId());
        $incompleteWorkflowsTotal = collect();
        $incompleteWorkflows->groupBy('workflow_template_id')->map(function ($row) use (&$incompleteWorkflowsTotal, $is24BucketCompany) {
            if ($row->count()) {
                $type = WorkflowTemplate::ATTACHED_TO_BALANCE;
                if (isset($row->first()->bucket_id) && $row->first()->bucket_id != null) {
                    $type = WorkflowTemplate::ATTACHED_TO_BUCKET;
                }
                $newRow = [
                    'name' => $row->first()->name,
                    'current' => $row->where('bucket_name', 'current')->sum('current'),
                    'bucket_30' => $row->where('bucket_name', 'bucket_30')->sum('bucket_30'),
                    'bucket_60' => $row->where('bucket_name', 'bucket_60')->sum('bucket_60'),
                    'bucket_90' => $row->where('bucket_name', 'bucket_90')->sum('bucket_90'),
                    'bucket_120' => $row->where('bucket_name', 'bucket_120')->sum('bucket_120'),
                    'bucket_150' => $row->where('bucket_name', 'bucket_150')->sum('bucket_150'),
                    'bucket_180' => $row->where('bucket_name', 'bucket_180')->sum('bucket_180'),
                    'bucket_210' => $row->where('bucket_name', 'bucket_210')->sum('bucket_210'),
                    'bucket_240' => $row->where('bucket_name', 'bucket_240')->sum('bucket_240'),
                    'bucket_270' => $row->where('bucket_name', 'bucket_270')->sum('bucket_270'),
                    'bucket_300' => $row->where('bucket_name', 'bucket_300')->sum('bucket_300'),
                    'bucket_330' => $row->where('bucket_name', 'bucket_330')->sum('bucket_330'),
                    'bucket_360' => $row->where('bucket_name', 'bucket_360')->sum('bucket_360'),
                    'type' => $type,
                ];

                $newRow['total'] = $newRow['current'] + $newRow['bucket_30'] + $newRow['bucket_60'] + $newRow['bucket_90'] + $newRow['bucket_120'] + $newRow['bucket_150'] + $newRow['bucket_180'] + $newRow['bucket_210'] + $newRow['bucket_240'] + $newRow['bucket_270'] + $newRow['bucket_300'] + $newRow['bucket_330'] + $newRow['bucket_360'];

                if ($is24BucketCompany) {
                    $newRow['bucket_390'] = $row->where('bucket_name', 'bucket_390')->sum('bucket_390');
                    $newRow['bucket_420'] = $row->where('bucket_name', 'bucket_420')->sum('bucket_420');
                    $newRow['bucket_450'] = $row->where('bucket_name', 'bucket_450')->sum('bucket_450');
                    $newRow['bucket_480'] = $row->where('bucket_name', 'bucket_480')->sum('bucket_480');
                    $newRow['bucket_510'] = $row->where('bucket_name', 'bucket_510')->sum('bucket_510');
                    $newRow['bucket_540'] = $row->where('bucket_name', 'bucket_540')->sum('bucket_540');
                    $newRow['bucket_570'] = $row->where('bucket_name', 'bucket_570')->sum('bucket_570');
                    $newRow['bucket_600'] = $row->where('bucket_name', 'bucket_600')->sum('bucket_600');
                    $newRow['bucket_630'] = $row->where('bucket_name', 'bucket_630')->sum('bucket_630');
                    $newRow['bucket_660'] = $row->where('bucket_name', 'bucket_660')->sum('bucket_660');
                    $newRow['bucket_690'] = $row->where('bucket_name', 'bucket_690')->sum('bucket_690');

                    $newRow['total'] = $newRow['total'] + $newRow['bucket_390'] + $newRow['bucket_420'] + $newRow['bucket_450'] + $newRow['bucket_480'] + $newRow['bucket_510'] + $newRow['bucket_540'] + $newRow['bucket_570'] + $newRow['bucket_600'] + $newRow['bucket_630'] + $newRow['bucket_660'] + $newRow['bucket_690'];
                }

                if ($type == WorkflowTemplate::ATTACHED_TO_BALANCE) {
                    $newRow['total'] = $row->sum('total');
                }

                if ($newRow['total'] > 0) {
                    foreach ($newRow as $key => $value) {
                        if ($key != 'name' && $key != 'type') {
                            $newRow[$key] = number_format($value, 2, '.', '');
                        }
                    }
                    $incompleteWorkflowsTotal->push((object)$newRow);
                }
            }
        });
        $filteredWorkflows = collect();
        $filteredWorkflows = $incompleteWorkflowsTotal->groupBy('name')->each(
            function ($group) use (&$filteredWorkflows) {
                if ($group->count() > 1) {
                    $group->transform(function ($item) {
                        $item->label = '(' . $item->type . ' Workflow)';
                        return $item;
                    });
                    $filteredWorkflows = $filteredWorkflows->concat($group);
                } else {
                    $nonduplicates = $group->transform(function ($item) {
                        $item->label = '';
                        return $item;
                    });
                    $filteredWorkflows = $filteredWorkflows->concat($nonduplicates);
                }
            });
        $totalSum = $incompleteWorkflowsTotal->sum('total');
        data_set($incompleteWorkflowsTotal, '*.totalSum', $totalSum);
        return $incompleteWorkflowsTotal->sortByDesc('total');
    }

    public function workflowIncompletePerBucketsBalancesTotalDetailed($filters = [])
    {
        $user = auth()->user();
        app('App\ARP\Bucket\Services\BucketService')->setShiftDate(null);
        $company = $user->company;
        $statusesNotDoneCodes = $this->taskStatusesService->getStatusCodesByCategory(TaskStatuses::STATUS_CATEGORY_NOT_DONE);

        $workflowsBuckets = $this->workflowRepository->workflowsBalancesBucketsTotalSum($filters, $statusesNotDoneCodes, true, true);
        $workflowsBalances = $this->workflowRepository->workflowsBalancesBucketsTotalSum($filters, $statusesNotDoneCodes, false, true);

        $incompleteWorkflows = $workflowsBuckets->merge($workflowsBalances);
        $workflowTemplatesWithoutTasks = WorkflowTemplate::doesntHave('taskTemplates')
            ->where('company_id', $company->id)
            ->whereIn('attached_to', [WorkflowTemplate::ATTACHED_TO_BALANCE, WorkflowTemplate::ATTACHED_TO_BUCKET])
            ->get();
        if ($workflowTemplatesWithoutTasks->isNotEmpty()) {
            $wf = $this->workflowRepository->workflowsBalancesBucketWithoutTasks($filters, $workflowTemplatesWithoutTasks, true);
            $incompleteWorkflows = $incompleteWorkflows->merge($wf);
        }
        foreach ($incompleteWorkflows as $workflow) {
            $type = WorkflowTemplate::ATTACHED_TO_BALANCE;
            if(isset($workflow->bucket_id) && $workflow->bucket_id !== null){
                $bucketDate = app('App\ARP\Bucket\Services\BucketService')->getBucktDate($workflow->bucket_name, $company->id, $company->external_id);
                $workflow->bucket_date = ($bucketDate) ? $bucketDate->format('m/d/Y') : null;
                $type = WorkflowTemplate::ATTACHED_TO_BUCKET;
            }
            $workflow->type = $type;
        }
        return ['incompleteWorkflows' => $incompleteWorkflows, 'is24BucketCompany' => $company->is_24_buckets];
    }


    public function getNames($filters)
    {
        $user = auth()->user();
        unset($filters['ignore']);

        // Set filter flags to variables
        $filterByExist = Arr::has($filters, 'filter_by_exist');
        $assignedMe = Arr::has($filters, 'assigned_me');
        $attachAssociation = Arr::has($filters, 'attach_association');

        if (Arr::has($filters, 'resident_id')) {
            return $this->workflowRepository->getWorkflowsByResident($filters['resident_id'])->toArray();
        }

        $allWorkflowsName = $this->workflowTemplateRepository->getNames($user->company_id, Arr::has($filters, 'type') ? $filters['type'] : null)->toArray();

        if ($filterByExist || $assignedMe) {
            $ownerId = (Arr::has($filters, 'filter_by_exist') && $user->isStaff()) || Arr::has($filters, 'assigned_me') ? $user->id : null;
            if ($attachAssociation) {
                $workflowsNames = $this->workflowRepository->getWorkflowsNameWithAssociation($user->company_id, $ownerId, $assignedMe);
            } else {
                $workflowsNames = $this->workflowRepository->getExistsWorkflowsName($user->company_id, $ownerId, $assignedMe)->toArray();
            }
            $workflowNameIds = array_column($allWorkflowsName, 'id');
            if ($ownerId) {
                $workflowBucketsName = $this->workflowRepository->getExistsWorkflowBucketsName($ownerId)->toArray();
                $workflowBalanceName = $this->workflowRepository->getExistsWorkflowBalanceName($ownerId)->toArray();
                $workflowNameIds = array_unique(
                    array_merge(
                        array_column($workflowsNames, 'id'),
                        array_column($workflowBucketsName, 'id'),
                        array_column($workflowBalanceName, 'id')
                    )
                );
            }
            if ($attachAssociation) {
                return $workflowsNames;
            }
            $workflowIds = array_keys(array_intersect(
                array_column($allWorkflowsName, 'id'),
                $workflowNameIds
            ));
            return $this->getAssignedMeTasks($allWorkflowsName, $workflowIds);
        }
        return $allWorkflowsName;
    }

    /**
     * @param string $workflowNames
     * @param string $intersection indexed
     * @return array|string|string[]|null
     */
    public function getAssignedMeTasks($allWorkflowsName, $ref)
    {
        $workflows = [];
        foreach ($allWorkflowsName as $key => $names) {
            if (in_array($key, $ref)) {
                $workflows[] = $names;
            }
        }
        return $workflows;
    }

    /**
     * @param string $string
     * @return array|string|string[]|null
     */
    public function clean(string $string)
    {
        $string = str_replace(' ', '-', $string); // Replaces all spaces with hyphens.
        return preg_replace('/[^A-Za-z0-9\-]/', '', $string); // Removes special chars.
    }

    public function convertToZero($value)
    {
        return (trim($value) === '-') ? 0 : $value;
    }

    /**
     * @param $template
     * @param $facility
     * @param $resident
     * @return void
     */
    public function workflowsTriggeredAttachedToResident($template, $facility, $resident)
    {
        if ($template->attached_to != WorkflowTemplate::ATTACHED_TO_RESIDENT) return;
        $this->generateWorkflowDescription($template->code);
        $this->checkDevelopmentRules($template, 'Resident');
        if ($this->developmentRulesState) {
            $this->createWorkflow($template, $facility->company_id, $resident->id, null, $facility->id, false);
        }
    }

    /**
     * @param $template
     * @param $facility
     * @param $resident
     * @return void
     */
    public function workflowsTriggeredAttachedToFacility($template, $facility, $resident, $balance = null)
    {
        if ($template->attached_to != WorkflowTemplate::ATTACHED_TO_FACILITY) return;
        $balance = $balance ? $balance->id : null;
        $this->generateWorkflowDescription($template->code);
        $this->checkDevelopmentRules($template, WorkflowTemplate::ATTACHED_TO_FACILITY);
        if ($this->developmentRulesState) {
            $this->createWorkflow($template, $facility->company_id, $resident->id, $balance, $facility->id, false);
        }
    }

    /**
     * @param $template
     * @param $facility
     * @param $resident
     * @return void
     */
    public function workflowsTriggeredAttachedToCompany($template, $facility, $resident, $company)
    {
        if ($template->attached_to != WorkflowTemplate::ATTACHED_TO_COMPANY) return;
        $this->importData['company'] = $company;
        $this->checkDevelopmentRules($template, WorkflowTemplate::ATTACHED_TO_COMPANY);
        $this->generateWorkflowDescription($template->code);

        if ($this->developmentRulesState) {
            $this->createWorkflow($template, $company->id, $resident->id, null, $facility->id, false);
        }
    }

    /**
     * @param $template
     * @param $facility
     * @param $resident
     * @return void
     */
    public function workflowsTriggeredAttachedToBucket($template, $balance, $facility, $resident, $bucket)
    {
        if ($template->code == 805 || $template->code == 623 || $template->code == 1068) {
            $customRule = $this->customRulesForTemplates($template, $balance, $facility, $resident, $bucket);
            if ($customRule->count()) {
                return;
            }
        }
        $balanceId = $balance->id;
        $companyId = $facility->company_id;
        $residentId = $resident->id;
        $facilityId = $facility->id;
        if ($template->attached_to != WorkflowTemplate::ATTACHED_TO_BUCKET) return;
        $this->developmentRulesState = false;
        $bucketType = $bucket->bucket_name;
        $bucketAttached = $this->getWorkflowBucket($balanceId, $bucketType);

        $this->importData['bucket'] = $bucketAttached;
        $this->generateWorkflowDescription($template->code);
        $this->generateCustomWorkflowDescription($template, $bucket);
        $this->checkDevelopmentRules($template, 'Bucket');
        if (!$this->developmentRulesState) return;
        $workflowBucket = $bucketAttached ? $bucketAttached : $this->createWorkflowBucket($balanceId, $bucketType, $companyId);
        $this->bucketId = $workflowBucket->id;
        $this->createWorkflow($template, $companyId, $residentId, $balanceId, $facilityId, false);
    }

    /**
     * This will check Medicaid ID for existing Residents
     * IF any resident found without Medicaid ID this will update
     * This way no new workflow instance will be created.
     * Reference ticket AW-4135 & AW-4136
     */
    public function customUpdateDetails()
    {
        if ($this->importData['template']->code == 516 || $this->importData['template']->code == 611) {
            $medicaidId = $this->importData['resident']->medicaid_id;
            $workflows = $this->importData['resident']->workflows()
                ->withTrashed()
                ->where('workflow_template_id', $this->importData['template']->id)
                ->get();
            $workflows->each(function ($workflow) use ($medicaidId) {
                if ($workflow->description) {
                    // Check if Medicaid ID is already in the description
                    if (preg_match('/Medicaid ID: (.+)/', $workflow->description, $matches)) {
                        $existingMedicaidId = trim($matches[1]);
                        if (is_null($medicaidId)) {
                            // Remove existing Medicaid ID if its null form PCC
                            $workflow->description = preg_replace('/\.? Medicaid ID: .+/', '', $workflow->description);
                        } elseif ($existingMedicaidId !== $medicaidId) {
                            // Update the existing Medicaid ID if it has changed from PCC
                            $workflow->description = preg_replace('/Medicaid ID: .+/', 'Medicaid ID: ' . $medicaidId, $workflow->description);
                        }
                    } elseif (!is_null($medicaidId)) {
                        // Append Medicaid ID if it does not exist and new value is not null
                        $workflow->description .= '. Medicaid ID: ' . $medicaidId;
                    }
                    // Save the updated description
                    $workflow->update(['description' => $workflow->description]);
                }
            });
        }
    }

    /**
     * @param $facility
     * @param $template
     * @param $resident
     * @param $balance
     * @param $bucket
     * @param $company
     * @return void
     */
    public function createWorkflowOnJobs($facility, $template, $resident, $balance = null, $bucket = null, $company = null)
    {
        $this->importData = [
            'facility' => $facility,
            'resident' => $resident,
            'description' => null,
            'template' => $template
        ];

        switch ($template->attached_to) {
            case WorkflowTemplate::ATTACHED_TO_BUCKET:
                $this->importData['balance'] = $balance;
                $this->importData['bucket'] = null;
                $this->workflowsTriggeredAttachedToBucket($template, $balance, $facility, $resident, $bucket);
                break;
            case WorkflowTemplate::ATTACHED_TO_COMPANY:
                $company = Company::where('id', $company->id)->first();
                if ($company) {
                    $this->workflowsTriggeredAttachedToCompany($template, $facility, $resident, $company);
                }
                break;
            case WorkflowTemplate::ATTACHED_TO_FACILITY:
                $this->workflowsTriggeredAttachedToFacility($template, $facility, $resident, $balance);
                break;
            case WorkflowTemplate::ATTACHED_TO_PAYERTYPE:
                $payerType = PayerType::where('id', $bucket->payer_type_id)->first();
                if ($payerType) {
                    $this->importData['payerType'] = $payerType;
                    $this->createWorkflowsAttachedToPayerType($template, $facility->id, $resident->id, $balance->id, $balance->company_id, false, $bucket->payer_type_id, false);
                }
                break;
            case WorkflowTemplate::ATTACHED_TO_PAYER:
                $payerName = Payer::where('id', $bucket->payer_id)->first();
                if ($payerName) {
                    $this->importData['payer'] = $payerName;
                    $this->createWorkflowsAttachedToPayer($template, $facility->id, $resident->id, $balance->id, $balance->company_id, false, $bucket->payer_id, false);
                }
                break;
            case WorkflowTemplate::ATTACHED_TO_BALANCE:
                $this->createWorkflowsAttachedToBalance($template, $facility->id, $resident->id, $balance->id, $balance->company_id, false, false);
                break;
            default:
                $this->workflowsTriggeredAttachedToResident($template, $facility, $resident);
                break;
        }
    }


    /**
     * @param string $description
     * @return Carbon|false
     */
    public function getAdmitDateFromDescription(string $description)
    {
        $response = preg_match("/(\d{2}.\d{2}.\d{4})/", $description, $match);

        if (!$response) {
            return false;
        }

        $dateFormat = $this->getDateFormatByString($match[0]);
        if ($dateFormat) {
            return Carbon::createFromFormat($dateFormat, $match[0]);
        }

        return false;
    }

    /**
     * @param string $description
     * @return Carbon|false
     */
    public function extractDataFromDescription(string $description, $code)
    {
        switch ($code) {
            case'endDate':
                $response = preg_match("/\b(\d{1,2}\/\d{1,2}\/\d{4})\b/", $description, $match);
                if (!$response) {
                    return false;
                }
                $dateFormat = $this->getDateFormatByString($match[0]);
                if ($dateFormat) {
                    return Carbon::createFromFormat($dateFormat, $match[0]);
                }
                dump('Invalid date format on getAdmitDateFromDescription');
                return false;
                break;
        }
    }

    /**
     * @param $workflowTemplateCode
     */
    private function getEndDate($code)
    {
        switch ($code) {
            case 399: //Re-Auth NC
            case 374: //Re-Auth IN
            case 243: //Re-Auth NE/OK
            case 244: //Re-Auth GA
            case 317: //Re-Auth OK
                return Carbon::parse(trim($this->importData['currentRow'][100]))->format('Y-m-d') ?? null;
                break;

        }
    }

    /**
     * @param $balanceId
     * @param $balanceType
     * @return mixed
     */
    public function getWorkflowBucket($balanceId, $balanceType)
    {
        return WorkflowBucket::where('balance_id', $balanceId)->where('bucket_name_current', $balanceType)->first();
    }

    /**
     * @param $balanceId || $bucketId
     * @param $balanceType
     * @return mixed
     */
    public function workflowExists($templateId, $id, $type)
    {
        $key = 'balance_id';
        if ($type === WorkflowTemplate::ATTACHED_TO_BUCKET) {
            $key = 'bucket_id';
        }
        return Workflow::where('workflow_template_id', $templateId)->where($key, $id)->count();
    }

    /**
     * @param $workflowName || $associateTo
     * @return name
     */
    public static function getNameWithLabel($name, $label = null)
    {
        if (!empty($label)) {
            return $name . $label;
        } else {
            return $name;
        }
    }

    /**
     * @params ResidentId
     * @params CompanyId
     */
    public function residentForSameMonth($residentId, $companyId, $bucketName, array $options = [])
    {
        $applyBucketCondition = $options['apply_bucket'] ?? true;
        $payerDescriptionLike = $options['payer_like'] ?? null;

        $query = DB::table('balances')
        ->select('balances.id as balance_id')
        ->leftJoin('payers', 'balances.payer_id', '=', 'payers.id')
        ->leftJoin('payer_types', 'payer_types.id', '=', 'payers.type_id')
        ->whereNull('balances.deleted_at')
        ->where('balances.company_id', $companyId)
        ->where('balances.resident_id', $residentId);

        if ($payerDescriptionLike) {
            $query->where('payers.desc', 'LIKE', $payerDescriptionLike);
        }

        if ($applyBucketCondition) {
            $query->where("balances.$bucketName", '!=', 0);
        }

        return $query->groupBy('balances.id')->get();
    }

    /**
     * @params ResidentId
     * @params BucketName
     * @params CompanyId
     */
    public function residentForSameMonthMedicareA($residentId, $companyId, $bucketName)
    {
        $balances = DB::table('balances')
            ->select('balances.id as balance_id')
            ->leftJoin('payers', 'balances.payer_id', '=', 'payers.id')
            ->leftJoin('payer_types', 'payer_types.id', '=', 'payers.type_id')
            ->whereNull('balances.deleted_at')
            ->where('balances.company_id', $companyId)
            ->where('balances.' . $bucketName, '>', 1)
            ->where('payers.desc', 'Medicare A')
            ->where('balances.resident_id', $residentId)
            ->groupBy('balances.id')
            ->get();
        return $balances;
    }

    public function customRulesForTemplates($template, $balance, $facility, $resident, $bucket)
    {
        switch ($template->code) {
            case '805':
                return $this->residentForSameMonth($resident->id, $template->company_id, $bucket->bucket_name,[
                    'apply_bucket' => true,
                    'payer_like' => '%Medicare (IP)%',
                ]);
            case '623':
                return $this->residentForSameMonthMedicareA($resident->id, $template->company_id, $bucket->bucket_name);
            case '1068':
                return $this->residentForSameMonth($resident->id, $template->company_id, $bucket->bucket_name, [
                    'apply_bucket' => true,
                    'payer_like' => '%Medicare (AP)%',
                ]);
        }
    }

    /**
     * @param $CSV Row
     * @param $CSV Header
     * @return Array
     */
    public function testTrigger($row, $header, $template)
    {
        AbstractReportImport::$csvHeaders = $header;
        $this->importData['currentRow'] = $row;
        $this->isTestWorkflow = true;
        $this->checkBusinessRules($template->business_rules);
        $output = [
            'rows' => $row,
            'rules' => $this->rulesMatch,
            'matched' => $this->businessRulesState
        ];
        $this->rulesMatch = null;
        return $output;
    }

    /**
     * @param $rules
     * @param $Matched Rules
     */
    public function checkRuleMatch($rules, $checkRules)
    {
        $ruleCode = isset($rules['rule_code']) ? $rules['rule_code'] : 0;
        $this->rulesMatch[] = ['rule_code' => $ruleCode, 'matched' => $checkRules];
    }

    /**
     * @param $template
     * @param $bucket data
     * This is for custom bucket related database values
     * AW-3504
     */
    public function generateCustomWorkflowDescription($template, $bucket)
    {
        switch ($template->code) {
            case '623':
                $payer = $bucket->payer_name;
                $description = [
                    "Payer: " . $payer
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
            case '1071':
                $color_duration = $bucket->color_duration;
                $color_duration = Carbon::parse($color_duration)->format('n/j/Y') ?? null;
                $description = [
                    "Color label was applied on: " . $color_duration
                ];
                $this->importData['description'] = implode(', ', array_filter($description));
                break;
        }
    }

    /**
     * @param $filterCollection
     * @return $data
     */
    public function setWorkflowFilterValue($filterCollection)
    {
        $data = $filterCollection->unique()->values();
        if ($data->first() === null) {
            return collect([]);
        } else {
            return $data;
        }
    }

    public function createWorkflowManualForFacility($facilityId, $workflowName, $companyId, $description = Null)
    {
        $template = $this->workflowTemplateRepository->getWhere(['name' => $workflowName, 'attached_to' => WorkflowTemplate::ATTACHED_TO_FACILITY, 'company_id' => $companyId]);
        $facility = Facility::find($facilityId);
        if (!$facility) {
            return;
        }
        $this->importData['description'] = $description;
        $code = $facility->code . "_" . $facility->code;
        $company = Company::find($companyId);
        $resident = Resident::where('company_id', $companyId)->where('facility_code_resident_id', $code)->first();
        if (!$resident) {
            $resident = $this->createFacilityResident($facility, $company, $code);
        }
        if (!$resident) {
            $resident = Resident::where('company_id', $companyId)->where('facility_id', $facility->id)->first();
        }
        $resident->refresh();
        $workflow = $this->createWorkflow($template, $companyId, $resident->id, null, $facility->id);
        (new WorkflowAssignedNotification())->toMail($workflow);
    }

    public function createFacilityResident($facility, $company, $code)
    {
        $residentData = [
            'resident_id' => $facility->code,
            'facility_code_resident_id' => $code,
            'last_name' => $facility->name,
            'facility_id' => $facility->id,
            'company_id' => $company->id,
        ];
        Log::info("creating {$code}");
        $saveResident = $this->residenceRepository->createNew($residentData);
        $this->residenceRepository->save($saveResident);
        return $saveResident;
    }

    public function createWorkflowManualForCompany($requestCompanyId, $workflowName, $companyId, $description = Null)
    {
        $template = $this->workflowTemplateRepository->getWhere(['name' => $workflowName, 'attached_to' => WorkflowTemplate::ATTACHED_TO_COMPANY, 'company_id' => $companyId]);
        $company = Company::find($requestCompanyId);
        $this->importData['description'] = $description;
        if (!$company) {
            return;
        }
        $resident = Resident::where('company_id', $company->id)->first();
        $facility = $resident->facility;
        $workflow = $this->createWorkflow($template, $company->id, $resident->id, null, $facility->id);
        (new WorkflowAssignedNotification())->toMail($workflow);
    }

    public function createWorkflowManualForPayer($payerId, $workflowName, $companyId, $description = Null)
    {
        $template = $this->workflowTemplateRepository->getWhere(['name' => $workflowName, 'attached_to' => WorkflowTemplate::ATTACHED_TO_PAYER, 'company_id' => $companyId]);
        $this->importData['description'] = $description;
        $this->payerId = $payerId;
        $payer = Payer::find($payerId);
        $balance = Balance::where('company_id', $companyId)->where('payer_id', $payerId)->first();
        if (!empty($payer)) {
            $this->payerTypeId = $payer->type_id;
        }
        $balanceId = null;
        $residentId = null;
        if (!empty($balance)) {
            $balanceId = $balance->id;
            $residentId = $balance->resident_id;
        } else {
            $resident = Resident::where('company_id', $companyId)->first();
            $residentId = $resident->id;
        }
        $workflow = $this->createWorkflow($template, $companyId, $residentId, $balanceId, null);
        (new WorkflowAssignedNotification())->toMail($workflow);
    }

    public function createWorkflowManualForPayerType($payerTypeId, $workflowName, $companyId, $description = Null)
    {
        $template = $this->workflowTemplateRepository->getWhere(['name' => $workflowName, 'attached_to' => WorkflowTemplate::ATTACHED_TO_PAYERTYPE, 'company_id' => $companyId]);
        $this->importData['description'] = $description;
        $this->payerTypeId = $payerTypeId;
        $payer = Payer::where('type_id', $payerTypeId)->where('company_id', $companyId)->first();
        $balance = null;
        if (!empty($payer)) {
            $balance = Balance::where('company_id', $companyId)->where('payer_id', $payer->id)->first();
        }
        $balanceId = null;
        $residentId = null;
        if (!empty($balance)) {
            $balanceId = $balance->id;
            $residentId = $balance->resident_id;
        } else {
            $resident = Resident::where('company_id', $companyId)->first();
            $residentId = $resident->id;
        }
        $workflow = $this->createWorkflow($template, $companyId, $residentId, $balanceId, null);
        (new WorkflowAssignedNotification())->toMail($workflow);
    }

    public function createWorkflowManualForStaff($staffId, $workflowName, $companyId, $description = Null)
    {
        $template = $this->workflowTemplateRepository->getWhere(['name' => $workflowName, 'attached_to' => WorkflowTemplate::ATTACHED_TO_STAFF, 'company_id' => $companyId]);
        $staff = Staff::find($staffId);
        $this->importData['description'] = $description;
        if (!$staff) {
            return;
        }
        $this->staffId = $staff->id;
        $resident = Resident::where('company_id', $companyId)->first();
        $workflow = $this->createWorkflow($template, $companyId, $resident->id, null, null);
        (new WorkflowAssignedNotification())->toMail($workflow);
    }

    public function getTaskTemplateDetails($workflowTemplateId)
    {
        return TaskTemplate::where('workflow_template_id', $workflowTemplateId)->select(['id', 'name', 'description', 'order', 'due_date', 'workflow_template_id as template_id'])->orderBy('order', 'asc')->get();
    }


    public function getWorkflowsByPatient($filters = [])
    {
        $workflows = $this->workflowRepository->getAllWorkflowsByPatient($filters);
        $currentUser = auth()->user();

        return $workflows->map(function ($flow) use ($currentUser) {
            $tasks = $this->getTasks($flow->id);

            $canModify = $currentUser->roles->contains('name', 'admin') ||
                        ($currentUser->trigger_workflow_balance && $currentUser->facilities->contains('id', $flow->balance->facility_id)) ||
                        (!$currentUser->trigger_workflow_balance && $currentUser->id == $flow->user_id);

            return [
                'id' => $flow->id,
                'name' => $flow->name,
                'description' => $flow->description,
                'tasks' => $tasks,
                'user_id' => $flow->user_id,
                'can_modify' => $canModify,
            ];
        })->toArray();
    }

    public function getWorkflowData($workflows, $association, $company){
        $balanceIds = [];
        $residentIds =  array_unique(Arr::pluck($workflows['data'], 'resident_id') ?? []);
        $workflowIds = array_unique(Arr::pluck($workflows['data'], 'workflow_id') ?? []);
        $workflowTemplateIds =  array_unique(Arr::pluck($workflows['data'], 'workflow_template_id') ?? []);
        $balances = $bucketDetails = $balanceBadges = $colorLabels = $colorLabelChangeLogs = $bucketNotes = collect([]);

        if($association == 'Balance' || $association == 'Bucket'){
            $colorLabels = ColorLabel::whereCompanyId($company->id)->get();
            $balanceIds =  Arr::pluck($workflows['data'], 'balance_id');
            $balances = Balance::whereIn('id', $balanceIds)->get();

            if($association == 'Balance'){
                $balanceBadges = BalanceBadges::select(['id', 'balance_color', 'balance_id', 'count_users_watched_notes', 'count_balance_notes', 'count_task_notes'])->whereIn('balance_id', $balanceIds)->get();
            }

            if($association == 'Bucket'){
                $bucketDetails = BucketDetail::whereIn('balance_id', $balanceIds)->get();
                $bucketNames =  Arr::pluck($workflows['data'], 'bucket_name_current');
                $colorLabelChangeLogs = ColorLabelChangeLog::whereIn('log_type_id', $balanceIds)->select(['id', 'additional_data', 'created_at', 'log_type_id'])->get();

                $bucketNotes = BucketNotes::select(
                    'bucket_notes.id',
                    'bucket_notes.note',
                    'bucket_notes.bucket_name_current',
                    'bucket_notes.balance_id',
                    DB::raw("bucket_notes.created_at as created_date"),
                    'users.first_name',
                    'users.last_name')
                    ->whereIn('balance_id', $balanceIds)
                    ->whereIn('bucket_name_current', $bucketNames)
                    ->join('users', 'users.id', '=', 'bucket_notes.user_id')->get();
            }
        }

        $tasksTemplates = TaskTemplate::whereIn('workflow_template_id', $workflowTemplateIds)->get();

        $residentsInfo = ResidentInfo::whereIn('resident_id', $residentIds)->get();

        $oneTimeTasks = Task::whereNull('workflow_id')
        ->where('state', Task::STATE_ACTIVE)
        ->when(!empty($balanceIds), function ($query) use ($balanceIds) {
            $query->whereIn('balance_id', $balanceIds);
        })
        ->when(empty($balanceIds) && !empty($residentIds), function ($query) use ($residentIds) {
            $query->whereIn('resident_id', $residentIds)
                ->whereNull('balance_id');
        })
        ->when(request()->get('assigned_me'), function ($query) {
            $query->where('owner_id', auth()->id());
        })
        ->orderBy('due_date')
        ->get();

        $tasks = Task::withTrashed()->whereIn('workflow_id', $workflowIds)->whereState(Task::STATE_ACTIVE)->orderBy('order')->get();

        $settings = $company->settings()->whereIn('code', [6, 7])->get();

        $tasksIds = $tasks->pluck('id')->merge($oneTimeTasks->pluck('id'));

        $taskNotes = Note::where('notable_type', 'App\\Models\\Task')
            ->whereIn('notable_id', $tasksIds)
            ->orderBy('created_at', 'desc')
            ->with('user')->get();

        for($i = 0; $i < count($workflows['data']); $i++){
            $workflows['data'][$i]->tasks_one_time = $oneTimeTasks->where('resident_id', $workflows['data'][$i]->resident_id)->values();
            $workflows['data'][$i]->bucket_notes = $bucketNotes;
            $workflows['data'][$i]->color_labels = $colorLabels;
            $workflows['data'][$i]->balance_badges = $balanceBadges;
            $workflows['data'][$i]->color_label_change_logs = $colorLabelChangeLogs;
            $workflows['data'][$i]->tasks_templates = $tasksTemplates;
            $workflows['data'][$i]->balances = $balances;
            $workflows['data'][$i]->bucket_details = $bucketDetails;
            $workflows['data'][$i]->resident_info = $residentsInfo;
            $workflows['data'][$i]->tasks = $tasks;
            $workflows['data'][$i]->tasks_notes = $taskNotes;
            $workflows['data'][$i]->company = $company;
            $workflows['data'][$i]->settings = $settings;
        }

        return $workflows;
    }
    /**
     * @param WorkflowId Array
     * @return void
     */
    public function getOnlyUserWorkflows($ids) {
        return Workflow::whereIn('id', $ids)
        ->where('user_id', Auth::id())
        ->pluck('id');
    }
    /**
     * @return void
     */
    public function userCanTriggerWorkflow() {
        $user = Auth::user();
        $userPermissionService = app('App\ARP\User\Services\UserPermissionService');
        $allowed = $userPermissionService->getAllowedPermissionKey(UserPermission::getWorkflowTriggerLabelKeys(), $user->id, $user->permissions);
        return $allowed == UserPermission::TRIGGER_WORKFLOW;
    }
    /**
     * @param $createdBy
     * @return void
     */
    public function userCanDeleteWorkflow($createdBy) {
        $user = Auth::user();
        $userPermissionService = app('App\ARP\User\Services\UserPermissionService');
        $allowed = $userPermissionService->getAllowedPermissionKey(UserPermission::getWorkflowDeleteLabelKeys(), $user->id, $user->permissions);
        if($allowed == UserPermission::DELETE_ALL_WORKFLOWS) {
            return true;
        } else if($allowed == UserPermission::DELETE_CREATED_USER_WORKFLOWS && $user->id == $createdBy) {
            return true;
        } else {
            return false;
        }
    }
}
