<?php namespace App\ARP\Workflow\Repositories;

use App\Models\Workflow;
use App\Models\Task;
use App\Models\Balance;
use App\Models\TaskStatuses;
use App\Models\WorkflowTemplate;
use App\Models\Company;
use App\Models\WorkflowBucket;
use App\Models\UserPermission;
use App\ARP\DbRepository;

use App\Traits\TableFilters;

use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Auth;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use App\ARP\Company\Services\CompanyService;
use Illuminate\Support\Str;
use App\Models\Facility;

class DbWorkflowRepository extends DbRepository implements WorkflowRepository
{
    use TableFilters;

    /** @var  User $model */
    protected $model;
    public $workflow_attach_to;

    public function __construct(Workflow $model)
    {
        parent::__construct($model);
    }

    /**
     * @param array $balancesId
     * @return mixed
     */
    public function toArchiveByBalances(array $balanceIds)
    {
        $query = Workflow::whereIn('balance_id', $balanceIds);
        $query->delete();
        return $query->withTrashed()->get();
    }

    /**
     * @param array $balancesId
     * @return mixed
     */
    public function toArchiveByBuckets(array $balanceIds)
    {
        $buckets = WorkflowBucket::whereIn('balance_id', $balanceIds);
        $workflows = Workflow::whereIn('bucket_id', $buckets->pluck('id')->toArray());
        $workflows->delete();
        return $workflows->withTrashed()->get();
    }

    /**
     * @param array $balancesId
     * @return mixed
     */
    public function toArchiveById($id)
    {
        $query = Workflow::where('id', $id);
        $query->delete();
        return $query->withTrashed()->get();
    }

    public function toArchiveBulk(array $ids): array
    {
        return DB::transaction(function () use ($ids) {
            $this->model
                ->whereIn('id', $ids)
                ->delete();

            return $ids;
        });
    }

    public function getCompanyId()
    {
        $company = Company::where('id', Auth::user()->company_id)->first();
        $companyId = $company->external_id;

        return $companyId;
    }

    /**
     * @param array $filters
     * @return mixed
     */
    public function fetchAllForRole($filters = [])
    {
        $columns = [
            DB::raw('MAX(tasks.due_date) as workflow_due_date'),
            'workflows.id as workflow_id',
            'workflows.name as workflow_name',
            'workflows.workflow_template_id',
            'workflows.description as workflow_description',
            'workflows.color as workflow_color',
            'workflows.bucket_id as workflow_bucket_id',
            'workflows.balance_id as workflow_balance_id',
            'residents.id as resident_id',
            'residents.first_name as resident_first_name',
            'residents.last_name as resident_last_name',
            'residents.resident_id as import_resident_id',
            'residents.birth_date as resident_birth_date',
            'residents.discharged_date as resident_discharged_date',
            'residents.admit as resident_admit',
            'residents.medicaid_id',
            'residents.medicare_beneficiary_id',
            'residents.contact_number as contact_number',
            'residents.contact_first_name as contact_first_name',
            'residents.contact_last_name as contact_last_name',
            'facilities.id as facility_id',
            'facilities.name as facility_name',
            'facilities.address as facility_address',
            'facilities.npi as facility_npi',
            'facilities.tax_id as facility_tax_id',
            'balances.id as balance_id',
            'balances.insurance_co as balance_insurance_co',
            'balances.policy_number as balance_policy_number',
            'balances.count_emr_notes as balance_count_emr_notes',
            'payer_types.id as payer_type_id_new',
            'payer_types.name as payer_type',
            'companies.name as company_name',
            'staff.first_name as employee_first_name',
            'staff.last_name as employee_last_name',
            'staff.id as employee_id',
            'workflow_templates.attached_to as workflow_association',
            DB::raw('COALESCE(payers.id, workflow_payers.id) as payer_id'),
            DB::raw('COALESCE(payers.code, workflow_payers.code) as payer_code'),
            DB::raw('COALESCE(payers.code2, workflow_payers.code2) as payer_code2'),
            DB::raw('COALESCE(payers.desc, workflow_payers.desc) as payer_name'),
            DB::raw('COALESCE(payers.type_id, workflow_payers.type_id) as payer_type_id'),
        ];
        if ($this->workflow_attach_to === WORKFLOW::WORKFLOW_BUCKET) {
            array_push($columns, 'workflow_buckets.bucket_name_current as bucket_name_current');
            array_push($columns, 'workflow_buckets.bucket_balance as balance_total');
            array_push($columns, 'workflow_buckets.created_at as bucket_period');
            array_push($columns, 'workflow_buckets.bucket_date as bucket_date');
        } else {
            array_push($columns, 'balances.total as balance_total');
        }
        $query = DB::table('workflows')->select($columns);
        $query->leftJoin('tasks', 'workflows.id', '=', 'tasks.workflow_id');
        $query->leftJoin('residents', 'workflows.resident_id', '=', 'residents.id');
        $query->leftJoin('facilities', 'residents.facility_id', '=', 'facilities.id');
        $query->leftJoin('companies', 'workflows.company_id', '=', 'companies.id');
        $query->leftJoin('staff', 'workflows.staff_id', '=', 'staff.id');
        $query->leftJoin('workflow_templates', 'workflows.workflow_template_id', '=', 'workflow_templates.id');
        if ($this->workflow_attach_to === WORKFLOW::WORKFLOW_BUCKET) {
            $query->leftJoin('workflow_buckets', 'workflow_buckets.id', '=', 'workflows.bucket_id');
            $query->leftJoin('balances', 'workflow_buckets.balance_id', '=', 'balances.id');
        } else {
            $query->leftJoin('balances', 'workflows.balance_id', '=', 'balances.id');
        }
        $query->leftJoin('payers', 'balances.payer_id', '=', 'payers.id');
        $query->leftJoin('payers as workflow_payers', 'workflows.payer_id', '=', 'workflow_payers.id');
        $query->leftJoin('payer_types', 'payers.type_id', '=', 'payer_types.id');
        $query->whereNull('workflows.deleted_at');
        $query->whereNull('balances.deleted_at');
        $query->where('facilities.enabled', Facility::FACILITY_ENABLED);
        $this->filterByRole($query);

        $this->filterByWorkflowName($query, $filters);
        $this->filterSearchByResident($query, $filters);

        if (Arr::has($filters, 'due_date_in') && !empty($filters['due_date_in'])) {
            if (is_array($filters['due_date_in']) && count($filters['due_date_in']) > 0) {
                $dueDates = array_filter($filters['due_date_in'], function ($date) {
                    return !is_null($date) && strtolower(trim($date)) !== 'null';
                });
                if (!empty($dueDates)) {
                    $query->whereIn('tasks.due_date', $dueDates);
                }
            }
        }
        $this->filterSearchByWorkflowDetail($query, $filters);
        if ((!Arr::has($filters, 'return_filters_by')) || ($filters['return_filters_by'][0] !== 'facility_id')) {
            $this->filterInField($query, $filters, 'facilities', 'facilities', 'id');
        }
        $this->searchByField($query, $filters, 'facility', 'facilities', 'name');
        if (Arr::has($filters, 'workflow_id')) {
            $query->whereIn('workflows.workflow_template_id', $filters['workflow_id']);
        }
        $workflowIds = collect();
        if (Arr::has($filters, 'tasks')) {
            $workflowIds = $this->filterByTasksStatuses($filters);
        }

        if(isset($filters['not_triggered_status']) && $filters['not_triggered_status'] && (!isset($filters['statuses']) || count($filters['statuses']) == 0)){
            $taskState = Arr::has($filters, 'task_state') ? $filters['task_state'] : 1;
            $query->whereNotExists(function ($query) use ($taskState) {
                $query->select(DB::raw(1))
                    ->from('tasks')
                    ->whereRaw('tasks.workflow_id = workflows.id')
                    ->where('tasks.state', $taskState);
            });
        }

        if (Arr::has($filters, 'statuses') && count($filters['statuses']) > 0) {
            $taskStatus = TaskStatuses::all()->pluck('name', 'code');
            $intStatuses = $filters['statuses'];

            // Convert integer statuses to string statuses using mapping array
            $stringStatuses = array_map(function ($status) use ($taskStatus) {
                return $taskStatus[$status];
            }, $intStatuses);

            $query->havingRaw('CASE
                WHEN MAX(IF(tasks.status = 0 AND tasks.deleted_at IS NULL, 1, 0)) = 1 THEN "To Do"
                WHEN MAX(IF(tasks.status = 1 AND tasks.deleted_at IS NULL, 1, 0)) = 1 THEN "Stuck"
                WHEN MAX(IF(tasks.status = 2 AND tasks.deleted_at IS NULL, 1, 0)) = 1 THEN "Working"
                WHEN MAX(IF(tasks.status = 4 AND tasks.deleted_at IS NULL, 1, 0)) = 1 AND MAX(IF(tasks.status <> 4 AND tasks.deleted_at IS NULL, 1, 0)) = 0 THEN "Not Needed"
                WHEN MAX(IF(tasks.status NOT IN (3, 4) AND tasks.deleted_at IS NULL, 1, 0)) = 0 THEN "Done"
                ELSE "Unknown"
            END IN (' . implode(',', array_map(function ($status) {
                    return "'" . $status . "'";
                }, $stringStatuses)) . ')');

            if(isset($filters['not_triggered_status']) && $filters['not_triggered_status']){
                $query->orHavingRaw(' MAX(IF(tasks.workflow_id IS NULL, 1, 0)) = 1 ');
            }
        }
        if (Arr::has($filters, 'tasks')) {
            $query->whereIn('workflows.id', $workflowIds);
        }

        if (Arr::has($filters, 'assigned_me') && $filters['assigned_me']) {
            $workflowIds = $this->filterByAuthOwner($filters);
            $query->whereIn('workflows.id', $workflowIds);
        }
        if (Arr::has($filters, 'bucket_date_in') && $this->workflow_attach_to === WORKFLOW::WORKFLOW_BUCKET) {
            $bucketDateIn = Arr::get($filters, 'bucket_date_in');
            if (count($bucketDateIn) > 0) {
                if ((!Arr::has($filters, 'return_filters_by')) || ($filters['return_filters_by'][0] !== 'bucket_date')) {
                    $dates = trim($bucketDateIn[0], '[]');
                    if ($dates != '') {
                        $dates = explode(",", $dates);
                        $value = DB::raw("STR_TO_DATE(workflow_buckets.bucket_date, '%Y-%m-%d')");
                        $query->whereIn($value, $dates);
                    }
                }
            }
        }
        if (Arr::has($filters, 'workflow_bucket') && $this->workflow_attach_to === WORKFLOW::WORKFLOW_BUCKET) {
            $bucketDateIn = Arr::get($filters, 'workflow_bucket');
            if (count($bucketDateIn) > 0) {
                $dates = trim($bucketDateIn[0], '[]');
                if ($dates != '') {
                    $dates = explode(",", $dates);
                    $search = [];
                    foreach ($dates as $date) {
                        if ($date != 'current') {
                            $date = 'bucket_' . $date;
                        }
                        $search[] = $date;
                    }
                    if ((!Arr::has($filters, 'return_filters_by')) || ($filters['return_filters_by'][0] !== 'bucket_name_current')) {
                        $query->whereIn('workflow_buckets.bucket_name_current', $search);
                    }
                }
            }
        }
        if (Arr::has($filters, 'payer_name')) {
            $payerFilter = $filters['payer_name'];
            if (!empty($payerFilter) && trim($payerFilter) !== '') {
                $array = json_decode($payerFilter, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    if (count($array) > 0) {
                        if ((!Arr::has($filters, 'return_filters_by')) || ($filters['return_filters_by'][0] !== 'payer_name')) {
                            $query->whereIn('payers.desc', $array);
                        }
                    }
                }
            }
        }
        if (Arr::has($filters, 'payer_type')) {
            $payerFilter = $filters['payer_type'];
            $payerFilter = trim($payerFilter, "[]");
            if ($payerFilter !== "") {
                $payerFilter = explode(",", $payerFilter);
                if ((!Arr::has($filters, 'return_filters_by')) || ($filters['return_filters_by'][0] !== 'payer_type')) {
                    $query->whereIn('payer_types.name', $payerFilter);
                }
            }
        }
        $this->workflowDateFilter($query, 'due_date', $filters, 'tasks.due_date');
        if ($this->workflow_attach_to === WORKFLOW::WORKFLOW_BUCKET) {
            $this->workflowAmountFilter($query, 'total', $filters, 'workflow_buckets.bucket_balance', true);
        } else {
            $this->workflowAmountFilter($query, 'total', $filters, 'balances.total', true);
        }

        // For Bucket Workflows we need to get distinct balance against Bucket current name
        if ($this->workflow_attach_to === WORKFLOW::WORKFLOW_BUCKET) {
            $query->groupBy('workflow_buckets.balance_id');
            $query->groupBy('workflow_buckets.bucket_name_current');
        } else {
            $query->groupBy('workflows.id');
        }
        if (Arr::has($filters, 'order_by') && count($filters['order_by'])) {
            foreach ($filters['order_by'] as $item) {
                if (Arr::has($item, 'column')) {
                    $column = $item['column'];
                    if ($column == 'bucket_date' && $this->workflow_attach_to != WORKFLOW::WORKFLOW_BUCKET) {
                        continue;
                    } else if ($column == 'bucket_name_current' && $this->workflow_attach_to != WORKFLOW::WORKFLOW_BUCKET) {
                        continue;
                    }
                    $order = $item['order'] ?? 'desc';
                    if ($column === 'balances.total') {
                        if ($this->workflow_attach_to === WORKFLOW::WORKFLOW_BUCKET) {
                            $query->orderByRaw("CAST(workflow_buckets.bucket_balance AS DECIMAL(10, 2)) $order");
                        } else {
                            $query->orderByRaw("CAST(balances.total AS DECIMAL(10, 2)) $order");
                        }
                    } else if ($column == 'bucket_name_current') {
                        $this->filterByBucketName($order, $query);
                    } else {
                        $query->orderBy($column, $order);
                    }
                }
            }
        }

        $query->orderBy('workflow_due_date', 'asc');
        $query->orderBy('total', 'desc');
        $query->orderBy('residents.last_name', 'asc');

        if (Arr::has($filters, 'return_filters_by')) {
            return $query->pluck($filters['return_filters_by'][0]);
        }
        if ($this->workflow_attach_to === WORKFLOW::WORKFLOW_BUCKET && !Arr::has($filters, 'file_extension')) {
            $records = $this->getBucketsTotal($query, $filters);
            return Arr::has($records, 'bucket_total_balance') ? $records : $query->get();
        }
        if (in_array($this->workflow_attach_to, [WorkflowTemplate::ATTACHED_TO_BALANCE, WorkflowTemplate::ATTACHED_TO_BUCKET,
                WorkflowTemplate::ATTACHED_TO_COMPANY, WorkflowTemplate::ATTACHED_TO_RESIDENT, WorkflowTemplate::ATTACHED_TO_STAFF,
                WorkflowTemplate::ATTACHED_TO_FACILITY, WorkflowTemplate::ATTACHED_TO_PAYER, WorkflowTemplate::ATTACHED_TO_PAYERTYPE])
            && !Arr::has($filters, 'file_extension')
        ) {
            $arrData = [];
            if (Arr::has($filters, 'page')) {
                $perPage = $filters['per_page'] ?? 25;
                $page = request()->input('page', 1);
                $arrResults = $query->paginate($perPage, ['*'], 'page', $page);
            } else {
                $arrResults = $query->get();
            }

            $arrData['is_bucket'] = 0;
            $arrData['workflow_type'] = $this->workflow_attach_to;
            $custom = collect($arrData);
            return $custom->merge($arrResults);
        }
        $paginatedResult = $query->paginate($filters['per_page']);
        if (count($paginatedResult) == 0) {
            $paginatedResult = $query->paginate($filters['per_page'], '', '', 1);
        }
        return $paginatedResult;
    }

    public function filterByBucketName($order, $query)
    {
        $is24Bucket = CompanyService::is24BucketCompany($this->getCompanyId());
        $bucketsList = $is24Bucket ? Balance::BUCKET24LIST : Balance::BUCKET12LIST;
        $caseStatement = '';
        foreach ($bucketsList as $bucket) {
            if ($bucket === 'current') {
                $priority = 0;
            } else {
                preg_match('/(\d+)$/', $bucket, $matches);
                $priority = isset($matches[1]) ? (int)$matches[1] : null; // Extracted numeric value
            }
            if ($priority !== null) {
                $caseStatement .= "WHEN 'bucket_{$bucket}' THEN {$priority} ";
            }
        }
        $caseStatement .= "ELSE " . (count($bucketsList) + 1) . " END {$order}";
        $sortedResults = $query->orderByRaw(DB::raw("CASE workflow_buckets.bucket_name_current {$caseStatement}"));
    }

    public function getBucketsTotal($query, $filters)
    {
        $arrData = [];
        $arrQuery = $query->get();
        $arrResults = collect();
        if (Arr::has($filters, 'page')) {
            $perPage = max(1, (int) ($filters['per_page'] ?? 25));
            $arrResults = $query->paginate($perPage);
        }
        else {
            $arrResults = $arrQuery;
        }
        $arrData['is_bucket'] = 1;
        $arrData['workflow_type'] = $this->workflow_attach_to;
        $arrData['bucket_total_balance'] = number_format($arrQuery->sum('balance_total'), 2, '.', '');
        $custom = collect($arrData);
        $records = $custom->merge($arrResults);
        return $records;
    }

    public function getTotalWorkflowsBalances($filters = [])
    {
        $query = Workflow::query()
            ->leftJoin('tasks', 'workflows.id', '=', 'tasks.workflow_id')
            ->leftJoin('residents', 'workflows.resident_id', '=', 'residents.id')
            ->leftJoin('facilities', 'residents.facility_id', '=', 'facilities.id')
            ->leftJoin('balances', 'workflows.balance_id', '=', 'balances.id')
            ->leftJoin('payers', 'balances.payer_id', '=', 'payers.id');

        $query->whereNull('workflows.deleted_at');
        $query->where('facilities.enabled', Facility::FACILITY_ENABLED);

        $this->filterByRole($query);
        $this->filterByField($query, $filters, 'task_state', 'tasks', 'state');
        $this->filterByWorkflowName($query, $filters);
        $this->filterSearchByResident($query, $filters);
        $this->filterInField($query, $filters, 'facilities', 'facilities', 'id');
        $this->searchByField($query, $filters, 'facility', 'facilities', 'name');
        $workflowIds = collect();
        if (Arr::has($filters, 'statuses')) {//category done: 3 - done, 4  - not needed
            $workflowIdsByStatuses = collect();
            $groupStatusesDone = App('App\ARP\Task\Services\TaskStatusesService')->getStatusCodesByCategory(TaskStatuses::STATUS_CATEGORY_DONE);
            $groupStatusesNotDone = App('App\ARP\Task\Services\TaskStatusesService')->getStatusCodesByCategory(TaskStatuses::STATUS_CATEGORY_NOT_DONE);

            $subQuery = DB::table('workflows')
                ->select('workflows.id')
                ->selectRaw('COUNT(tasks.id) as tasks_state_count')
                ->leftJoin('tasks', 'workflows.id', '=', 'tasks.workflow_id')
                ->leftJoin('residents', 'workflows.resident_id', '=', 'residents.id')
                ->leftJoin('facilities', 'residents.facility_id', '=', 'facilities.id')
                ->whereNull('workflows.deleted_at')
                ->groupBy('workflows.id')
                ->whereIn('tasks.status', $filters['statuses'])
                ->where('tasks.state', 1)
                ->where('facilities.enabled', Facility::FACILITY_ENABLED);

            if (!(count(array_intersect($filters['statuses'], $groupStatusesNotDone)) && !count(array_intersect($filters['statuses'], $groupStatusesDone)))) {
                $countTasks = Arr::has($filters, 'workflow_name') ? WorkflowTemplate::firstWhere(['name' => $filters['workflow_name'], 'company_id' => auth()->user()->company_id])->taskTemplates->count() : 0;
                $subQuery->having('tasks_state_count', '=', $countTasks);
            }

            $subQuery = $this->filterByRole($subQuery);
            !Arr::has($filters, 'workflow_name') ?: $subQuery->where('workflows.name', $filters['workflow_name']);
            if (Arr::has($filters, 'workflow_id')) {
                $subQuery->whereIn('workflows.workflow_template_id', $filters['workflow_id']);
            }
            $workflowIdsByStatuses = $subQuery->distinct()->get()->pluck('id');

            if ($workflowIdsByStatuses->isNotEmpty()) {
                Arr::has($filters, 'tasks') ?
                    ($workflowIds = $workflowIds->isEmpty() ? $workflowIdsByStatuses : $workflowIds->intersect($workflowIdsByStatuses->unique())) :
                    $workflowIds = $workflowIdsByStatuses->unique();
            }
        }
        if (Arr::has($filters, 'tasks') || (Arr::has($filters, 'statuses'))) {
            $query->whereIn('workflows.id', $workflowIds);
        }

        $query->distinct();
        return floatval($query->sum('balances.total'));
    }

    /**
     * @param $filters
     * @return static
     */
    public function fetchAllForBalance($filters)
    {
        $query = Workflow::select(
            'id',
            'name',
            'description',
            'balance_id',
            'bucket_id',
            'user_id'
        )->whereNull('deleted_at');
        $this->excludeWorkflow($query, 'name');
        $query->orderBy('id', 'desc');
        $this->filterByWorkflowBalnce($query, $filters);
        if ($filters['limit'] > 0) {
            $result = $query->get()->take($filters['limit']);
        } else {
            $result = $query->get();
        }
        return $result;
    }

    /**
     * @param $id
     * @return Workflow Object
     */
    public function getWorkflowById($id)
    {
        $workflow = Workflow::where('id', $id)->first();
        return $workflow;
    }

    /**
     * @param $filters
     * @return static
     */

    private function filterByTasksStatuses($filters)
    {
        $query = null;
        $workflowId = $filters['workflow_id'][0] ?? null;
        $workflowIds = [];
        foreach ($filters['tasks'] as $key => $task) {
            $subquery = Workflow::select('workflows.id')
                ->leftJoin('tasks', 'tasks.workflow_id', '=', 'workflows.id')
                ->leftJoin('residents', 'residents.id', '=', 'workflows.resident_id')
                ->whereNull('workflows.deleted_at')
                ->where('tasks.state', 1)
                ->where('tasks.order', $task['order'])
                ->whereIn('tasks.status', $task['statuses'])
                ->where('residents.company_id', auth()->user()->company_id);

            if (Arr::has($filters, 'workflow_name')) {
                $subquery->where('workflows.name', $filters['workflow_name']);
            }
            if(isset($task['deleted_status']) && $task['deleted_status']){
                $deletedTasks = Workflow::select('workflows.id')
                ->leftJoin('tasks', 'tasks.workflow_id', '=', 'workflows.id')
                ->whereNull('workflows.deleted_at')
                ->where('tasks.state', 1)
                ->where('workflows.workflow_template_id', $workflowId)
                ->where('tasks.order', $task['order'])
                ->whereNotNull('tasks.deleted_at')->pluck('id');
                $workflowIds = array_merge($workflowIds, $deletedTasks->toArray());
            }

            if(isset($task['not_triggered_status']) && $task['not_triggered_status']){
                $notTriggeredTasks = Workflow::select('workflows.id')
                ->leftJoin('tasks', 'tasks.workflow_id', '=', 'workflows.id')
                ->whereNull('workflows.deleted_at')
                ->where('workflows.workflow_template_id', $workflowId)
                ->whereNotExists(function ($q) use ($task) {
                    $q->select(DB::raw(1))
                        ->from('tasks')
                        ->whereRaw('tasks.workflow_id = workflows.id')
                        ->where('tasks.order', $task['order'])
                        ->where('tasks.state', 1);
                })
                ->pluck('id');
                $workflowIds = array_merge($workflowIds, $notTriggeredTasks->toArray());
            }

            if ($key === 0) {
                $query = $subquery;
            } else {
                $query->joinSub($subquery, 'q' . $key, 'q' . $key . '.id', '=', 'workflows.id');
            }
        }
        $ids = array_merge($query->pluck('id')->toArray(), $workflowIds);
        return array_unique($ids);
    }

    /**
     * @param $filters
     * @return \Illuminate\Support\Collection
     */
    private function filterByAuthOwner($filters): \Illuminate\Support\Collection
    {
        $query = Task::query()
            ->select('workflows.id as id')
            ->join('workflows', function ($join) {
                $join->on('workflows.id', '=', 'tasks.workflow_id')
                    ->whereNull('workflows.deleted_at');
            })
            ->join('residents', function ($join) {
                $join->on('workflows.resident_id', '=', 'residents.id');
            })
            ->whereHas('taskTemplate', function ($taskTemplatesQuery) {
                $taskTemplatesQuery->whereNull('deleted_at');
            })
            ->where('tasks.owner_id', Auth::user()->id);

        if (Arr::has($filters, 'workflow_name')) {
            $query->where('workflows.name', $filters['workflow_name']);
        }
        if (Arr::has($filters, 'workflow_id')) {
            $query->whereIn('workflows.workflow_template_id', $filters['workflow_id']);
        }

        $query->distinct();

        return $query->get()->pluck('id');
    }

    /**
     * @param $balanceId
     * @return mixed
     */
    public function getActiveWorkflowByBalance($balanceId)
    {
        return Workflow::where(['balance_id' => $balanceId]);
    }

    public function workflowsBalancesBucketsTotalSum($filters, $statusesCode = [], $forBucket = true, $forDetailedReport = false)
    {
        $user = auth()->user();
        $columns = 'SELECT w.id, w.name,  w.balance_id,
                    f.id as facility_id, f.name as facility_name,
            w.bucket_id,
            w.workflow_template_id, b.current ';

        if($forDetailedReport){
            $columns .= ', r.resident_id, r.first_name as resident_first_name, r.last_name as resident_last_name, p.desc as payer_name, pt.name as payer_type ';
        }else{
            $columns .= ', b.bucket_30, b.bucket_60,
            b.bucket_90, b.bucket_120, b.bucket_150,
            b.bucket_180, b.bucket_210, b.bucket_240,
            b.bucket_270,b.bucket_300, b.bucket_330, b.bucket_360,
            b.bucket_390,b.bucket_420, b.bucket_450, b.bucket_480,
            b.bucket_510,b.bucket_540, b.bucket_570, b.bucket_600,
            b.bucket_630,b.bucket_660, b.bucket_690 ';
        }

        if ($forBucket) {
            $columns .= ',wb.bucket_balance as total, wb.bucket_name_current as bucket_name ';
        } else {
            $columns .= ',b.total as total ';
        }

        $conditions = 'FROM workflows w
                 JOIN workflow_templates wt ON wt.id = w.workflow_template_id
                 JOIN residents r ON r.id = w.resident_id
                 JOIN facilities f ON f.id = r.facility_id
                 RIGHT JOIN tasks t ON t.workflow_id = w.id';


        if ($forBucket) {
            $conditions .= ' JOIN workflow_buckets wb ON wb.id = w.bucket_id
                            LEFT JOIN balances b ON b.id = wb.balance_id ';
        } else {
            $conditions .= ' LEFT JOIN balances b ON b.id = w.balance_id ';
        }

        if($forDetailedReport){
            $conditions .= ' LEFT JOIN payers p ON p.id = b.payer_id
            LEFT JOIN payer_types pt ON pt.id = p.type_id ';
        }

        $conditions .= ' WHERE b.deleted_at IS NULL AND f.enabled = 1 AND t.deleted_at IS NULL AND w.deleted_at IS NULL';

        if ($forBucket) {
            $conditions .= ' AND wt.attached_to = "Bucket"';
        } else {
            $conditions .= ' AND wt.attached_to = "Balance"';
        }
        $permissions = $this->checkFacilityPermissions($user);
        if($permissions == UserPermission::FACILITY_TO_ALL) {
            $conditions .= ' AND r.company_id =' . $user->company_id;
        } elseif (!Arr::has($filters, 'facilities')) {
            $conditions .= $user->facilities()->count() ? ' AND f.id in (' . implode(',', $this->getUserFacilityIds($user)) . ')' : ' AND f.id in ("")';
        }
        if (Arr::has($filters, 'facilities')) {
            $conditions .= ' AND f.id in (' . implode(',', $filters['facilities']) . ')';
        }

        $taskCountQuery = $columns . $conditions . ' AND t.status in (' . implode(',', $statusesCode) . ')';

        if ($forBucket) {
            $taskCountQuery .= ' GROUP BY wb.balance_id, wb.bucket_name_current';
        } else {
            $taskCountQuery .= ' GROUP BY w.id';
        }
        $query = DB::table(DB::raw('(' . $taskCountQuery . ') AS q0'));
        return $query->get();
    }

    /**
     * @param $filters
     * @param WorkflowTemplate $workflowTemplate
     * @return mixed
     */
    public function workflowsBalancesBucketWithoutTasks($filters, $workflowTemplates = null, $forDetailedReport = false)
    {

        $bucketTemplates = $workflowTemplates->where('attached_to', WorkflowTemplate::ATTACHED_TO_BUCKET);
        $balanceTemplates = $workflowTemplates->where('attached_to', WorkflowTemplate::ATTACHED_TO_BALANCE);
        $bucketWorkflows = collect();
        $balanceWorkflows = collect();
        $selectColumns = "balances.current as current, workflows.bucket_id, workflows.balance_id, workflows.id, workflows.name, workflows.workflow_template_id";

        if($forDetailedReport){
            $selectColumns .= ", residents.id as resident_id, residents.first_name as resident_first_name, residents.last_name as resident_last_name, payers.desc as payer_name, payer_types.name as payer_type ";
        }else{
            $selectColumns .= ", balances.bucket_30 as bucket_30, balances.bucket_60 as bucket_60, balances.bucket_90 as bucket_90, balances.bucket_120 as bucket_120, balances.bucket_150 as bucket_150, balances.bucket_180 as bucket_180, balances.bucket_210 as bucket_210, balances.bucket_240 as bucket_240, balances.bucket_270 as bucket_270, balances.bucket_300 as bucket_300, balances.bucket_330 as bucket_330, balances.bucket_360 as bucket_360, balances.bucket_390 as bucket_390, balances.bucket_420 as bucket_420, balances.bucket_450 as bucket_450, balances.bucket_480 as bucket_480, balances.bucket_510 as bucket_510, balances.bucket_540 as bucket_540, balances.bucket_570 as bucket_570, balances.bucket_600 as bucket_600, balances.bucket_630 as bucket_630, balances.bucket_660 as bucket_660, balances.bucket_690 as bucket_690 ";
        }

        if ($bucketTemplates->isNotEmpty()) {
            $query = $this->model
                ->select(
                    DB::raw($selectColumns),
                    DB::raw('workflow_buckets.bucket_balance as total, workflow_buckets.bucket_name_current as bucket_name')
                )
                ->leftJoin('workflow_buckets', 'workflows.bucket_id', '=', 'workflow_buckets.id')
                ->leftJoin('balances', 'balances.id', '=', 'workflow_buckets.balance_id');

            if($forDetailedReport){
                $query->leftJoin('payers', 'payers.id', '=', 'balances.payer_id')
                    ->leftJoin('payer_types', 'payer_types.id', '=', 'payers.type_id');
            }

            $query->join('residents', 'workflows.resident_id', '=', 'residents.id')
                ->join('facilities', 'residents.facility_id', '=', 'facilities.id')
                ->where('facilities.enabled', Facility::FACILITY_ENABLED)
                ->whereNull('workflows.deleted_at')
                ->whereNull('balances.deleted_at')
                ->whereIn('workflows.workflow_template_id', $bucketTemplates->pluck('id'))
                ->doesntHave('tasks');

            $this->filterByRole($query);
            $this->filterInField($query, $filters, 'facilities', 'facilities', 'id');
            $query->groupBy('workflows.workflow_template_id');
            $query->groupBy('workflow_buckets.balance_id');
            $query->groupBy('workflow_buckets.bucket_name_current');
            $bucketWorkflows = $query->get();
        }

        if ($balanceTemplates->isNotEmpty()) {
            $query = $this->model
                ->select(
                    DB::raw($selectColumns),
                    DB::raw('balances.total as total')
                )
                ->leftJoin('balances', 'balances.id', '=', 'workflows.balance_id');

            if($forDetailedReport){
                $query->leftJoin('payers', 'payers.id', '=', 'balances.payer_id')
                    ->leftJoin('payer_types', 'payer_types.id', '=', 'payers.type_id');
            }

            $query->join('residents', 'workflows.resident_id', '=', 'residents.id')
                ->join('facilities', 'residents.facility_id', '=', 'facilities.id')
                ->where('facilities.enabled', Facility::FACILITY_ENABLED)
                ->whereNull('workflows.deleted_at')
                ->whereNull('balances.deleted_at')
                ->whereIn('workflows.workflow_template_id', $balanceTemplates->pluck('id'))
                ->doesntHave('tasks');

            $this->filterByRole($query);
            $this->filterInField($query, $filters, 'facilities', 'facilities', 'id');
            $query->groupBy('workflows.id');
            $balanceWorkflows = $query->get();
        }

        return $bucketWorkflows->merge($balanceWorkflows);
    }

    /**
     * @param $filters
     * @param string $stateType
     * @param string $dueDateType
     * @return \Illuminate\Support\Collection
     */
    public function workflowsBalancesTotalSum($filters, $stateType = '', $dueDateType = '', $statusesCode = [])
    {
        $user = auth()->user();
        if (CompanyService::is24BucketCompany($this->getCompanyId())) {
            $columns = 'SELECT w.id, w.name,  w.balance_id,
                           f.id as facility_id, f.name as facility_name,
                           CASE
                            WHEN w.bucket_id IS NULL THEN b.total
                            ELSE wb.bucket_balance
                            END AS total,wb.bucket_balance, w.bucket_id, w.workflow_template_id, b.current, b.bucket_30, b.bucket_60,
                           b.bucket_90, b.bucket_120, b.bucket_150,
                           b.bucket_180, b.bucket_210, b.bucket_240,
                           b.bucket_270,b.bucket_300, b.bucket_330, b.bucket_360,
                           b.bucket_390,b.bucket_420, b.bucket_450, b.bucket_480,
                           b.bucket_510,b.bucket_540, b.bucket_570, b.bucket_600,
                           b.bucket_630,b.bucket_660, b.bucket_690,
                           wb.bucket_name_current as bucket_name,
                           COUNT(t.id) as ';
        } else {
            $columns = 'SELECT w.id, w.name,  w.balance_id,
                           f.id as facility_id, f.name as facility_name,
                           CASE
                            WHEN w.bucket_id IS NULL THEN b.total
                            ELSE wb.bucket_balance
                            END AS total, wb.bucket_balance, w.bucket_id, w.workflow_template_id, b.current, b.bucket_30, b.bucket_60,
                           b.bucket_90, b.bucket_120, b.bucket_150,
                           b.bucket_180, b.bucket_210, b.bucket_240,
                           b.bucket_270,b.bucket_300, b.bucket_330, b.bucket_360,
                           wb.bucket_name_current as bucket_name,
                           COUNT(t.id) as ';
        }

        $conditions = 'FROM workflows w
                 left join workflow_buckets wb  ON wb.id = w.bucket_id
                 left join balances b ON b.id = w.balance_id or b.id = wb.balance_id
                 JOIN residents r ON r.id = w.resident_id
                 JOIN facilities f ON f.id = r.facility_id
                 RIGHT JOIN tasks t ON t.workflow_id = w.id';
        $conditions .= ' WHERE b.total > 0 AND f.enabled=1 AND w.deleted_at is null AND w.deleted_at IS NULL AND t.state=' . Task::STATE_ACTIVE;

        $permissions = $this->checkFacilityPermissions($user);
        if($permissions == UserPermission::FACILITY_TO_ALL) {
            $conditions .= ' AND r.company_id =' . $user->company_id;
        } elseif (!Arr::has($filters, 'facilities')) {
            $conditions .= $user->facilities()->count() ? ' AND f.id in (' . implode(',', $this->getUserFacilityIds($user)) . ')' : ' AND f.id in ("")';
        }

        if (Arr::has($filters, 'facilities')) {
            $conditions .= ' AND f.id in (' . implode(',', $filters['facilities']) . ')';
        }
        $groupBy = ' GROUP BY w.id';

        $taskCountQuery = $columns . 'tasks_count ' . $conditions;
        $taskStateCountQuery = $columns . 'tasks_state_count ' . $conditions;

        switch ($stateType) {
            case 'incomplete':
                $taskCountQuery .= ' AND t.status in (' . implode(',', $statusesCode) . ')';
                $taskStateCountQuery .= ' AND t.status in (' . implode(',', $statusesCode) . ')';
                break;
            case 'complete':
                $taskStateCountQuery .= ' AND t.status in (' . implode(',', $statusesCode) . ')';
                break;
        }
        switch ($dueDateType) {
            case 'ontime':
                $taskStateCountQuery .= ' AND t.due_date >= "' . Carbon::now()->toDateString() . '"';
                break;
            case 'overdue':
                $taskStateCountQuery .= ' AND t.due_date < "' . Carbon::now()->toDateString() . '"';
                break;
        }

        $taskCountQuery .= $groupBy;
        $taskStateCountQuery .= $groupBy;

        $query = DB::table(DB::raw('(' . $taskCountQuery . ') AS q0'))
            ->join(DB::raw('(' . $taskStateCountQuery . ') AS q1'), 'q1.id', '=', 'q0.id');
        return $query->get();
    }

    /**
     * @param $filters
     * @param array $includeWorkflowTemplateId
     * @param array $excludeWorkflowTemplateId
     * @return mixed
     */
    public function workflowsBalancesTotalSumWithoutTasksByTemplate($filters, $includeWorkflowTemplateId = [], $excludeWorkflowTemplateId = [])
    {

        if (CompanyService::is24BucketCompany($this->getCompanyId())) {
            $query = $this->model
                ->select(
                    DB::raw("CASE
                    WHEN workflows.bucket_id IS NULL THEN SUM(balances.total)
                    ELSE SUM(workflow_buckets.bucket_balance)
                    END AS total"),
                    DB::raw("SUM(balances.current) as current"),
                    DB::raw("SUM(balances.bucket_30) as bucket_30"),
                    DB::raw("SUM(balances.bucket_60) as bucket_60"),
                    DB::raw("SUM(balances.bucket_90) as bucket_90"),
                    DB::raw("SUM(balances.bucket_120) as bucket_120"),
                    DB::raw("SUM(balances.bucket_150) as bucket_150"),
                    DB::raw("SUM(balances.bucket_180) as bucket_180"),
                    DB::raw("SUM(balances.bucket_210) as bucket_210"),
                    DB::raw("SUM(balances.bucket_240) as bucket_240"),
                    DB::raw("SUM(balances.bucket_270) as bucket_270"),
                    DB::raw("SUM(balances.bucket_300) as bucket_300"),
                    DB::raw("SUM(balances.bucket_330) as bucket_330"),
                    DB::raw("SUM(balances.bucket_360) as bucket_360"),
                    DB::raw("SUM(balances.bucket_390) as bucket_390"),
                    DB::raw("SUM(balances.bucket_420) as bucket_420"),
                    DB::raw("SUM(balances.bucket_450) as bucket_450"),
                    DB::raw("SUM(balances.bucket_480) as bucket_480"),
                    DB::raw("SUM(balances.bucket_510) as bucket_510"),
                    DB::raw("SUM(balances.bucket_540) as bucket_540"),
                    DB::raw("SUM(balances.bucket_570) as bucket_570"),
                    DB::raw("SUM(balances.bucket_600) as bucket_600"),
                    DB::raw("SUM(balances.bucket_630) as bucket_630"),
                    DB::raw("SUM(balances.bucket_660) as bucket_660"),
                    DB::raw("SUM(balances.bucket_690) as bucket_690"),
                    DB::raw("workflow_buckets.bucket_balance"),
                    DB::raw("workflows.bucket_id"),
                    DB::raw("workflows.workflow_template_id"))
                ->leftJoin('workflow_buckets', 'workflows.bucket_id', '=', 'workflow_buckets.id')
                ->leftJoin('balances', function ($join) {
                    $join->on('workflows.balance_id', '=', 'balances.id')
                        ->orOn('balances.id', '=', 'workflow_buckets.balance_id');
                })
                ->join('residents', 'workflows.resident_id', '=', 'residents.id')
                ->join('facilities', 'residents.facility_id', '=', 'facilities.id')
                ->where('facilities.enabled', Facility::FACILITY_ENABLED)
                ->where('balances.total', '>', 0)
                ->where('workflows.deleted_at', '=', null)
                ->doesntHave('tasks');
        } else {
            $query = $this->model
                ->select(
                    DB::raw("CASE
                    WHEN workflows.bucket_id IS NULL THEN SUM(balances.total)
                    ELSE SUM(workflow_buckets.bucket_balance)
                    END AS total"),
                    DB::raw("SUM(balances.current) as current"),
                    DB::raw("SUM(balances.bucket_30) as bucket_30"),
                    DB::raw("SUM(balances.bucket_60) as bucket_60"),
                    DB::raw("SUM(balances.bucket_90) as bucket_90"),
                    DB::raw("SUM(balances.bucket_120) as bucket_120"),
                    DB::raw("SUM(balances.bucket_150) as bucket_150"),
                    DB::raw("SUM(balances.bucket_180) as bucket_180"),
                    DB::raw("SUM(balances.bucket_210) as bucket_210"),
                    DB::raw("SUM(balances.bucket_240) as bucket_240"),
                    DB::raw("SUM(balances.bucket_270) as bucket_270"),
                    DB::raw("SUM(balances.bucket_300) as bucket_300"),
                    DB::raw("SUM(balances.bucket_330) as bucket_330"),
                    DB::raw("SUM(balances.bucket_360) as bucket_360"),
                    DB::raw("workflow_buckets.bucket_balance"),
                    DB::raw("workflows.bucket_id"),
                    DB::raw("workflows.workflow_template_id"))
                ->leftJoin('workflow_buckets', 'workflows.bucket_id', '=', 'workflow_buckets.id')
                ->leftJoin('balances', function ($join) {
                    $join->on('workflows.balance_id', '=', 'balances.id')
                        ->orOn('balances.id', '=', 'workflow_buckets.balance_id');
                })
                ->join('residents', 'workflows.resident_id', '=', 'residents.id')
                ->join('facilities', 'residents.facility_id', '=', 'facilities.id')
                ->where('facilities.enabled', Facility::FACILITY_ENABLED)
                ->where('balances.total', '>', 0)
                ->where('workflow_buckets.bucket_balance', '>', 0)
                ->where('workflows.deleted_at', '=', null)
                ->doesntHave('tasks');
        }

        !$includeWorkflowTemplateId ?: $query->whereIn('workflows.workflow_template_id', $includeWorkflowTemplateId);
        !$excludeWorkflowTemplateId ?: $query->whereNotIn('workflows.workflow_template_id', $excludeWorkflowTemplateId);

        $this->filterByRole($query);
        $this->filterInField($query, $filters, 'facilities', 'facilities', 'id');
        $query->groupBy('workflows.workflow_template_id');
        return $query->get();
    }

    /**
     * This query returns sum of balances that are not associated to any workflows
     * @param $filters
     * @param CompanyId
     * @return queryResults
     */
    public function getBalancesWithNoWorkflows($filters, $companyId)
    {

        $query = DB::table('balances')
            ->select(DB::raw('SUM(balances.total) as total'))
            ->join('residents', 'balances.resident_id', '=', 'residents.id')
            ->join('facilities', 'residents.facility_id', '=', 'facilities.id')
            ->where('facilities.enabled', Facility::FACILITY_ENABLED)
            ->where('balances.total', '>', 0)
            ->whereNull('balances.deleted_at')
            ->whereNotIn('balances.id', function ($subquery) use ($companyId) {
                $subquery->select('balance_id')
                    ->from('workflows')
                    ->where('company_id', $companyId)
                    ->whereNotNull('balance_id')
                    ->whereNull('deleted_at');
            });
        $this->filterByRole($query);
        $this->filterInField($query, $filters, 'facilities', 'facilities', 'id');
        return $query;
    }

    /**
     * @param $filters
     * @param $workflowTemplate
     * @return mixed
     */
    public function workflowsBalancesTotalSumWithoutTasksByTemplateGroupByFacility($filters, $workflowTemplate)
    {
        $query = DB::table('workflows')
            ->select('facilities.id as facility_id', 'facilities.name as facility_name',
                DB::raw("CASE
                    WHEN workflows.bucket_id IS NULL THEN SUM(balances.total)
                    ELSE SUM(workflow_buckets.bucket_balance)
                    END AS total"))
            ->leftjoin('workflow_buckets', 'workflows.bucket_id', '=', 'workflow_buckets.id')
            ->leftJoin('balances', function ($join) {
                $join->on('workflows.balance_id', '=', 'balances.id')
                    ->orOn('balances.id', '=', 'workflow_buckets.balance_id');
            })
            ->join('residents', 'workflows.resident_id', '=', 'residents.id')
            ->join('facilities', 'residents.facility_id', '=', 'facilities.id')
            ->where('facilities.enabled', Facility::FACILITY_ENABLED)
            ->where('balances.total', '>', 0)
            ->whereNull('workflows.deleted_at')
            ->where('workflows.workflow_template_id', '=', $workflowTemplate->id);

        $query = $this->filterByRole($query);
        $query = $this->filterInField($query, $filters, 'facilities', 'facilities', 'id');
        $query->groupBy('workflows.workflow_template_id');
        $query->groupBy('facilities.id');
        return $query->get();
    }

    /**
     * @param bool $ownerId
     * @return static
     */
    public function getExistsWorkflowsName($companyId, $ownerId = null, $assignedMe = null)
    {
        $user = auth()->user();
        $columns = ['workflows.workflow_template_id as id', 'workflows.name'];

        $query = DB::table('workflows')->select($columns);

        if ($ownerId && $assignedMe) {
            $query->join('tasks', 'workflows.id', '=', 'tasks.workflow_id')
                ->where('tasks.owner_id', $ownerId);
        } else {
            $query->join('residents', 'workflows.resident_id', '=', 'residents.id')
                ->where('residents.company_id', $companyId);
        }
        if ($user->isStaff() && !$assignedMe) {
            $query->leftJoin('facilities', 'residents.facility_id', '=', 'facilities.id');
            $query->whereIn('facilities.id', $this->getUserFacilityIds($user));
        }

        $query->whereNull('workflows.deleted_at');
        $query->groupBy('workflows.workflow_template_id');
        return $query->get();
    }

    public function getWorkflowsNameWithAssociation($companyId, $ownerId = null, $assignedMe = null)
    {
        $user = auth()->user();
        $columns = ['workflows.workflow_template_id as id', 'workflows.name', 'wt.attached_to'];
        $query = DB::table('workflows')->select($columns);

        if ($ownerId && $assignedMe) {
            $query->join('tasks', 'workflows.id', '=', 'tasks.workflow_id')
                ->where('tasks.owner_id', $ownerId);
        }

        $query->whereNull('workflows.deleted_at');
        $query->where('workflows.company_id', $companyId);
        $query->leftJoin('workflow_templates as wt', 'wt.id', '=', 'workflows.workflow_template_id');
        $query->leftJoin('residents as r', 'r.id', '=', 'workflows.resident_id');
        $query->leftJoin('facilities as f', 'f.id', '=', 'r.facility_id');
        if ($user->isStaff()) {
            $query->whereIn('f.id', $this->getUserFacilityIds($user));
        }
        $query->whereNull('wt.deleted_at');
        $query->where('f.enabled', 1);
        $query->orderBy('wt.name', 'asc');
        $query->groupBy('workflows.workflow_template_id');
        $wts = $query->get();

        $wtsIds = $wts->pluck('id')->toArray();
        $queryForBuckets = $queryForBalances = [];
        if ($wts->where('attached_to', 'Bucket')->count() > 0) {
            $queryForBuckets = DB::table('workflows')
                ->select(['workflows.workflow_template_id', DB::raw('COUNT(`workflows`.`id`) as count')])
                ->whereIn('workflow_template_id', $wtsIds)
                ->join('workflow_buckets as wb', 'wb.id', '=', 'workflows.bucket_id')
                ->join('balances as b', 'b.id', '=', 'wb.balance_id')
                ->whereNull('b.deleted_at')
                ->whereNull('workflows.deleted_at')
                ->groupBy('workflows.workflow_template_id')
                ->get();
        }

        if ($wts->where('attached_to', 'Balance')->count() > 0) {
            $queryForBalances = DB::table('workflows')
                ->select(['workflows.workflow_template_id', DB::raw('COUNT(`workflows`.`id`) as count')])
                ->whereIn('workflow_template_id', $wtsIds)
                ->join('balances as b', 'b.id', '=', 'workflows.balance_id')
                ->whereNull('b.deleted_at')
                ->whereNull('workflows.deleted_at')
                ->groupBy('workflows.workflow_template_id')
                ->get();
        }

        $workflowTemplates = [];

        foreach ($wts as $workflowTemplate) {
            switch ($workflowTemplate->attached_to) {
                case "Bucket":
                    $count = $queryForBuckets->where('workflow_template_id', $workflowTemplate->id)->first()->count ?? 0;
                    if ($count > 0) {
                        $workflowTemplates[] = $workflowTemplate;
                    }
                    break;
                case 'Balance':
                    $count = $queryForBalances->where('workflow_template_id', $workflowTemplate->id)->first()->count ?? 0;
                    if ($count > 0) {
                        $workflowTemplates[] = $workflowTemplate;
                    }
                    break;
                default:
                    $workflowTemplates[] = $workflowTemplate;
                    break;
            }
        }
        return $workflowTemplates;
    }

    public function getExistsWorkflowBucketsName($ownerId)
    {
        $user = auth()->user();
        $query = DB::table('workflows')->select('workflows.workflow_template_id as id', 'workflows.name');
        $query->join('workflow_buckets', 'workflows.bucket_id', '=', 'workflow_buckets.id');
        $query->leftJoin('balances', 'workflow_buckets.balance_id', '=', 'balances.id');
        $query->leftJoin('residents', 'balances.resident_id', '=', 'residents.id');
        $query->leftJoin('facilities', 'residents.facility_id', '=', 'facilities.id');
        if ($user->isStaff()) {
            $query->whereIn('facilities.id', $this->getUserFacilityIds($user));
        }
        if ($ownerId) {
            $query->join('tasks', 'workflows.id', '=', 'tasks.workflow_id')
                ->where('tasks.owner_id', $ownerId);
        }
        $query->whereNull('workflows.deleted_at');
        $query->groupBy('workflows.workflow_template_id');
        return $query->get();
    }

    public function getExistsWorkflowBalanceName($ownerId)
    {
        $user = auth()->user();
        $query = DB::table('workflows')->select('workflows.workflow_template_id as id', 'workflows.name');
        $query->leftJoin('balances', 'workflows.balance_id', '=', 'balances.id');
        $query->leftJoin('residents', 'balances.resident_id', '=', 'residents.id');
        $query->leftJoin('facilities', 'residents.facility_id', '=', 'facilities.id');
        if ($user->isStaff()) {
            $query->whereIn('facilities.id', $this->getUserFacilityIds($user));
        }
        if ($ownerId) {
            $query->join('tasks', 'workflows.id', '=', 'tasks.workflow_id')
                ->where('tasks.owner_id', $ownerId);
        }
        $query->whereNull('workflows.deleted_at');
        $query->groupBy('workflows.workflow_template_id');
        return $query->get();
    }

    /**
     * @param $residentId
     * @return \Illuminate\Support\Collection
     */
    public function getWorkflowsNameByResident($residentId)
    {
        $query = DB::table('workflows')->select('name')
            ->whereNull('deleted_at')
            ->where('resident_id', $residentId)
            ->distinct()
            ->get();
        return $query->pluck('name');
    }

    /**
     * @param $residentId
     * @return \Illuminate\Support\Collection
     */
    public function getWorkflowsByResident($residentId)
    {
        $result = DB::table('workflows as w')
            ->select('w.workflow_template_id as id', 'w.name', 'wt.attached_to')
            ->join('residents as r', 'w.resident_id', '=', 'r.id')
            ->join('workflow_templates as wt', 'wt.id', '=', 'w.workflow_template_id')
            ->whereNull('w.deleted_at')
            ->where('w.resident_id', $residentId)
            ->groupBy('w.workflow_template_id');
        $this->excludeWorkflow($result, 'w.name');
        return $result->get();
    }

    public function setWorkflowAttachTo($attachTo)
    {
        $this->workflow_attach_to = $attachTo;
    }

    private function workflowDateFilter(Builder $query, string $field, array $filters, string $columnName = null)
    {
        if (Arr::has($filters, $field)) {
            $dateData = explode(',', $filters[$field][0]);
            $dateForm = Carbon::parse($dateData[1])->toDateString();

            if ($columnName) {
                $field = $columnName;
            }

            switch ($dateData[0]) {
                case 'greater_than':
                    $query->whereDate($field, '>=', $dateForm);
                    break;
                case 'less_than':
                    $query->whereDate($field, '<=', $dateForm);
                    break;
                case 'between':
                    $dateTo = Carbon::parse($dateData[2])->toDateString();
                    $query->whereBetween($field, [$dateForm, $dateTo]);
                    break;
            }

            return $query;
        }
    }

    private function workflowAmountFilter(Builder $query, string $field, array $filters, string $columnName = null, bool $castAsDecimal = false)
    {
        if (Arr::has($filters, $field)) {
            $searchString = explode(',', $filters[$field][0]);
            $amountFrom = $searchString[1];
            if ($columnName) {
                $field = $columnName;
            }
            if ($castAsDecimal) {
                $field = DB::raw("CAST($field AS DECIMAL(10,2))");
            }
            $value = strpos($amountFrom, '.') === false ? DB::raw("FLOOR({$field})") : $field;

            switch ($searchString[0]) {
                case 'greater_than';
                    $query->where($field, '>', $amountFrom);
                    break;
                case 'less_than':
                    $query->where($field, '<', $amountFrom);
                    break;
                case 'between':
                    $amountTo = $searchString[2];
                    $query->whereBetween($field, [$amountFrom, $amountTo]);
                    break;
                case 'not_equal':
                    $query->where($value, '!=', $amountFrom);
                    break;
                case 'equal':
                    $query->where($value, $amountFrom);
                    break;
            }
            return $query;
        }
    }

    private function getUserFacilityIds($user)
    {
        return $user->facilities()->get()->pluck('id')->toArray();
    }

    public function getActiveTasksCount($workflowTemplateId)
    {
        $query = Task::select('tasks.id')
            ->join('workflows', 'workflows.id', '=', 'tasks.workflow_id')
            ->where('workflows.workflow_template_id', $workflowTemplateId)
            ->where('tasks.state', Task::STATE_ACTIVE)
            ->groupBy('tasks.id');
        return $query->count();
    }

    public function getAllWorkflowsByPatient($filters)
    {
        $query = DB::table('workflows as w')
            ->select('w.id', 'w.name', 'wt.attached_to', 'w.description', 'w.user_id')
            ->join('residents as r', 'w.resident_id', '=', 'r.id')
            ->join('workflow_templates as wt', 'wt.id', '=', 'w.workflow_template_id')
            ->whereNull('w.deleted_at')
            ->where('w.resident_id', $filters['resident_id'])
            ->groupBy('w.workflow_template_id');
        $this->excludeWorkflow($query, 'w.name');
        $result = $query->get();
        return $filters['limit'] > 0 ? $result->take($filters['limit']) : $result;
    }
}
