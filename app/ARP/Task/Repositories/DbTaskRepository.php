<?php

namespace App\ARP\Task\Repositories;

use App\Models\Task;
use App\Models\Role;
use App\Models\Company;
use App\Models\Workflow;
use App\Models\UserPermission;
use App\ARP\DbRepository;

use App\Traits\TableFilters;

use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;
use Auth;
use App\ARP\Company\Services\CompanyService;
use App\Models\Facility;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\Balance;
use Illuminate\Support\Facades\Log;
use App\Helpers\ARPCache;

class DbTaskRepository extends DbRepository implements TaskRepository
{
    use TableFilters;

    /** @var  Task $model */
    protected $model;

    public function __construct(Task $model)
    {
        parent::__construct($model);
    }

    /**
     * @param array $workflowIds
     */
    public function toArchiveByWorkflows(array $workflowIds)
    {
        foreach (array_chunk($workflowIds, 1000) as $workflowIdsChunk) {
            $query = Task::whereIn('workflow_id', $workflowIdsChunk);
            $query->update(['state' => Task::STATE_ARCHIVE]);
            $query->delete();
        }
    }

    /**
     * @param array $workflowIds
     * @return void
     */
    public function toArchiveBulkByWorkflows(array $workflowIds)
    {
        return DB::transaction(function () use ($workflowIds) {
            collect($workflowIds)->chunk(1000)->each(function ($chunk) {
                $query = $this->model->whereIn('workflow_id', $chunk);
                $query->update(['state' => Task::STATE_ARCHIVE]);
                $query->delete();
            });
        });
    }

    /**
     * @param array $balanceIds
     */
    /**
     * Archive and delete tasks by given balance IDs and all deleted balances.
     *
     * @param array $balanceIds
     * @return void
     */
    public function toArchiveByBalanceIds(array $balanceIds, $companyId = null)
    {
        if (empty($balanceIds)) {
            return;
        }
        $chunks = array_chunk($balanceIds, 10);
        foreach ($chunks as $balanceIdsChunk) {
            $query = Task::whereIn('balance_id', $balanceIdsChunk);
            $query->update(['state' => Task::STATE_ARCHIVE, 'deleted_at' => Carbon::now()]);
        }
    }

    /**
     * Archive tasks by balance IDs and delete them.
     *
     * @param int $companyId
     * @return void
     */
    public function toArchiveTasksByDeletedBalanceIds($companyId)
    {
        $balanceIds = DB::table('tasks as t')
                    ->join('balances as b', 't.balance_id', '=', 'b.id')
                    ->whereNotNull('b.deleted_at')
                    ->where('t.state', 1)
                    ->whereNotNull('t.balance_id')
                    ->whereNull('t.deleted_at')
                    ->pluck('b.id')
                    ->unique()
                    ->toArray();
        Log::info("Fetching balance IDs for archiving tasks: " . implode(', ', $balanceIds));
        if (empty($balanceIds)) {
            return;
        }
        $this->toArchiveByBalanceIds($balanceIds);
    }


    public function getCompanyId()
    {
        $company = Company::where('id', Auth::user()->company_id)->first();
        $companyId = $company->external_id;
        return $companyId;
    }

    /**
     * @param array $filters
     * @return $this
     */
    private function fetchAllForRoleMainQuery($filters = [])
    {
        if (CompanyService::is24BucketCompany($this->getCompanyId())) {
            $query = DB::table('tasks')
                ->select('tasks.id as task_id',
                    'tasks.name as task_name',
                    'tasks.description as task_description',
                    'tasks.association as task_association',
                    'tasks.association_label as task_association_label',
                    'tasks.bucket_name_current as task_bucket_name',
                    'tasks.status as task_status',
                    'task_statuses.name as task_status_name',
                    'task_statuses.color as task_status_color',
                    'tasks.due_date as task_due_date',
                    'tasks.created_at as task_create_date',
                    'tasks.order as task_order',
                    'tasks.user_id as task_user_id',
                    'tasks.badge as task_badge',
                    'tasks.task_template_id as task_template_id',
                    'tasks.staff_id as task_staff_id',
                    'creators.id as creator_id',
                    'creators.first_name as creator_first_name',
                    'creators.last_name as creator_last_name',
                    'creators.deleted_at as creator_deleted_at',
                    'owners.id as owner_id',
                    'owners.first_name as owner_first_name',
                    'owners.last_name as owner_last_name',
                    'owners.deleted_at as owner_deleted_at',
                    'workflows.id as workflow_id',
                    'workflows.name as workflow_name',
                    'workflows.description as workflow_description',
                    'workflows.color as workflow_color',
                    'workflows.workflow_template_id as workflow_template_id',
                    'residents.id as resident_id',
                    'residents.first_name as resident_first_name',
                    'residents.last_name as resident_last_name',
                    'residents.resident_id as import_resident_id',
                    'residents.birth_date as resident_birth_date',
                    'residents.discharged_date as resident_discharged_date',
                    'residents.admit as resident_admit',
                    'residents.medicaid_id',
                    'residents.medicare_beneficiary_id',
                    'residents.contact_first_name as contact_first_name',
                    'residents.contact_last_name as contact_last_name',
                    'residents.contact_number as contact_number',
                    'resident_info.summary as resident_info_summary',
                    'resident_info.creator_id as resident_info_creator_id',
                    'resident_info.editor_id as resident_info_editor_id',
                    'resident_info.created_at as resident_info_created_at',
                    'resident_info.updated_at as resident_info_updated_at',
                    'facilities.id as facility_id',
                    'facilities.name as facility_name',
                    'facilities.address as facility_address',
                    'facilities.npi as facility_npi',
                    'facilities.tax_id as facility_tax_id',
                    'balances.id as balance_id',
                    'balances.total as balance_total',
                    'balances.current as balance_current',
                    'balances.bucket_30 as balance_bucket_30',
                    'balances.bucket_60 as balance_bucket_60',
                    'balances.bucket_90 as balance_bucket_90',
                    'balances.bucket_120 as balance_bucket_120',
                    'balances.bucket_150 as balance_bucket_150',
                    'balances.bucket_180 as balance_bucket_180',
                    'balances.bucket_210 as balance_bucket_210',
                    'balances.bucket_240 as balance_bucket_240',
                    'balances.bucket_270 as balance_bucket_270',
                    'balances.bucket_300 as balance_bucket_300',
                    'balances.bucket_330 as balance_bucket_330',
                    'balances.bucket_360 as balance_bucket_360',
                    'balances.bucket_390 as balance_bucket_390',
                    'balances.bucket_420 as balance_bucket_420',
                    'balances.bucket_450 as balance_bucket_450',
                    'balances.bucket_480 as balance_bucket_480',
                    'balances.bucket_510 as balance_bucket_510',
                    'balances.bucket_540 as balance_bucket_540',
                    'balances.bucket_570 as balance_bucket_570',
                    'balances.bucket_600 as balance_bucket_600',
                    'balances.bucket_630 as balance_bucket_630',
                    'balances.bucket_660 as balance_bucket_660',
                    'balances.bucket_690 as balance_bucket_690',
                    'balances.insurance_co as balances_insurance_co',
                    'balances.policy_number as balances_policy_number',
                    'balances.count_emr_notes as balance_count_emr_notes',
                    'balance_badges.count_balance_notes as balance_count_notes',
                    'balance_badges.count_task_notes as balance_count_task_notes',
                    'balance_badges.count_users_watched_notes as balance_count_users_watched_notes',
                    'balance_badges.balance_color as balance_color',
                    'balances.deleted_at as balance_deleted_at',
                    'payers.id as payer_id',
                    'payers.desc as payer_desc',
                    'payers.code as payer_code',
                    'payers.code2 as payer_code2',
                    'payers.active_ar_sum as payer_active_ar_sum',
                    'payer_types.name as payer_types_name'
                )
                ->leftJoin('users as owners', 'tasks.owner_id', '=', 'owners.id')
                ->leftJoin('users as creators', 'tasks.user_id', '=', 'creators.id')
                ->leftJoin('workflows', 'tasks.workflow_id', '=', 'workflows.id')
                ->leftJoin('residents', 'tasks.resident_id', '=', 'residents.id')
                ->leftJoin('resident_info', 'residents.id', 'resident_info.resident_id')
                ->leftJoin('facilities', 'facilities.id', 'tasks.facility_id')
                ->leftJoin('balances', 'tasks.balance_id', '=', 'balances.id')
                ->leftJoin('balance_badges', 'balances.id', '=', 'balance_badges.balance_id')
                ->leftJoin('payers', 'balances.payer_id', '=', 'payers.id')
                ->leftJoin('task_statuses', 'tasks.status', '=', 'task_statuses.code')
                ->leftJoin('payer_types', 'payers.type_id', '=', 'payer_types.id');
        } else {
            $query = DB::table('tasks')
                ->select('tasks.id as task_id',
                    'tasks.name as task_name',
                    'tasks.description as task_description',
                    'tasks.association as task_association',
                    'tasks.association_label as task_association_label',
                    'tasks.bucket_name_current as task_bucket_name',
                    'tasks.status as task_status',
                    'task_statuses.name as task_status_name',
                    'task_statuses.color as task_status_color',
                    'tasks.due_date as task_due_date',
                    'tasks.created_at as task_create_date',
                    'tasks.order as task_order',
                    'tasks.user_id as task_user_id',
                    'tasks.badge as task_badge',
                    'tasks.task_template_id as task_template_id',
                    'tasks.staff_id as task_staff_id',
                    'creators.id as creator_id',
                    'creators.first_name as creator_first_name',
                    'creators.last_name as creator_last_name',
                    'creators.deleted_at as creator_deleted_at',
                    'owners.id as owner_id',
                    'owners.first_name as owner_first_name',
                    'owners.last_name as owner_last_name',
                    'owners.deleted_at as owner_deleted_at',
                    'workflows.id as workflow_id',
                    'workflows.name as workflow_name',
                    'workflows.description as workflow_description',
                    'workflows.color as workflow_color',
                    'workflows.workflow_template_id as workflow_template_id',
                    'residents.id as resident_id',
                    'residents.first_name as resident_first_name',
                    'residents.last_name as resident_last_name',
                    'residents.resident_id as import_resident_id',
                    'residents.birth_date as resident_birth_date',
                    'residents.discharged_date as resident_discharged_date',
                    'residents.admit as resident_admit',
                    'residents.medicaid_id',
                    'residents.medicare_beneficiary_id',
                    'residents.contact_first_name as contact_first_name',
                    'residents.contact_last_name as contact_last_name',
                    'residents.contact_number as contact_number',
                    'resident_info.summary as resident_info_summary',
                    'resident_info.creator_id as resident_info_creator_id',
                    'resident_info.editor_id as resident_info_editor_id',
                    'resident_info.created_at as resident_info_created_at',
                    'resident_info.updated_at as resident_info_updated_at',
                    'facilities.id as facility_id',
                    'facilities.name as facility_name',
                    'facilities.address as facility_address',
                    'facilities.npi as facility_npi',
                    'facilities.tax_id as facility_tax_id',
                    'balances.id as balance_id',
                    'balances.total as balance_total',
                    'balances.current as balance_current',
                    'balances.bucket_30 as balance_bucket_30',
                    'balances.bucket_60 as balance_bucket_60',
                    'balances.bucket_90 as balance_bucket_90',
                    'balances.bucket_120 as balance_bucket_120',
                    'balances.bucket_150 as balance_bucket_150',
                    'balances.bucket_180 as balance_bucket_180',
                    'balances.bucket_210 as balance_bucket_210',
                    'balances.bucket_240 as balance_bucket_240',
                    'balances.bucket_270 as balance_bucket_270',
                    'balances.bucket_300 as balance_bucket_300',
                    'balances.bucket_330 as balance_bucket_330',
                    'balances.bucket_360 as balance_bucket_360',
                    'balances.insurance_co as balances_insurance_co',
                    'balances.policy_number as balances_policy_number',
                    'balances.count_emr_notes as balance_count_emr_notes',
                    'balance_badges.count_balance_notes as balance_count_notes',
                    'balance_badges.count_task_notes as balance_count_task_notes',
                    'balance_badges.count_users_watched_notes as balance_count_users_watched_notes',
                    'balance_badges.balance_color as balance_color',
                    'balances.deleted_at as balance_deleted_at',
                    'payers.id as payer_id',
                    'payers.desc as payer_desc',
                    'payers.code as payer_code',
                    'payers.code2 as payer_code2',
                    'payers.active_ar_sum as payer_active_ar_sum',
                    'payer_types.name as payer_types_name'
                )
                ->leftJoin('users as owners', 'tasks.owner_id', '=', 'owners.id')
                ->leftJoin('users as creators', 'tasks.user_id', '=', 'creators.id')
                ->leftJoin('workflows', 'tasks.workflow_id', '=', 'workflows.id')
                ->leftJoin('residents', 'tasks.resident_id', '=', 'residents.id')
                ->leftJoin('resident_info', 'residents.id', 'resident_info.resident_id')
                ->leftJoin('facilities', 'facilities.id', 'tasks.facility_id')
                ->leftJoin('balances', 'tasks.balance_id', '=', 'balances.id')
                ->leftJoin('balance_badges', 'balances.id', '=', 'balance_badges.balance_id')
                ->leftJoin('payers', 'balances.payer_id', '=', 'payers.id')
                ->leftJoin('task_statuses', 'tasks.status', '=', 'task_statuses.code')
                ->leftJoin('payer_types', 'payers.type_id', '=', 'payer_types.id');
        }
        $query->whereNull('tasks.deleted_at');
        $query->whereNull('workflows.deleted_at');
        $query->where('tasks.state', Task::STATE_ACTIVE);
        /*
        * Now we have introduced tasks that can be associated to no facilities
        * Staff can also see the no facilities along with the enabled facilities
        * Admin can see all enabled facilties
        * By applying filter we need to show only filtered facilities
        * array_intersect is filtering enabled facilities with filtered
        */
        $user = Auth::user();
        $enabledFacilities = $this->getEnabledFacilities();
        $permissions = $this->checkFacilityPermissions($user);
        if($permissions == UserPermission::FACILITY_TO_USER) {
            $userEnabledFacilities = Auth::user()->facilities()->get()->pluck('id')->toArray();
            $enabledFacilities = array_intersect($enabledFacilities, $userEnabledFacilities);
            $companies = $this->getTaskCompanies(true);
            $query->whereIn('tasks.company_id', $companies);
        } else {
            $this->filterByRole($query, true);
        }
        $enabledFacilities[] = -1;
        if (Arr::has($filters, 'facilities')) {
            if (!is_array($filters['facilities']) && strpos($filters['facilities'], '[') !== false) {
                $filters['facilities'] = json_decode($filters['facilities']);
            }
            $enabledFacilities = array_intersect($enabledFacilities, $filters['facilities']);
        }
        $query->whereIn('tasks.facility_id', $enabledFacilities);

        //check status_code for enabled or disabled statuses
        if(Arr::has($filters, 'status_code')) {
            $statusCode = Arr::get($filters, 'status_code', []);
            $companyStatuses = app('App\ARP\Task\Services\TaskStatusesService')->getStatuses(['enabled' => 1]);
            $companyStatuses = $companyStatuses->pluck('status.code')->toArray();
            $statusCode = array_intersect($statusCode, $companyStatuses);
            $query->whereIn('tasks.status', $statusCode);
        }
        $this->searchByField($query, $filters, 'task', 'tasks', 'name');
        $this->searchByField($query, $filters, 'description', 'tasks', 'description');
        $this->searchByField($query, $filters, 'workflow', 'workflows', 'workflow_template_id');
        $this->searchByField($query, $filters, 'description', 'tasks', 'description');
        $this->searchByField($query, $filters, 'medicaid_id', 'residents', 'medicaid_id');
        $this->searchByField($query, $filters, 'medicare_beneficiary_id', 'residents', 'medicare_beneficiary_id');

        if (Arr::has($filters, 'detail')) {
            foreach ($filters['detail'] as $value) {
                $query->where(function ($query) use ($value) {
                    $query->where('payers.desc', 'LIKE', "%$value%");
                    $query->orWhere('workflows.description', 'LIKE', "%$value%");
                });
            }
        }

        if (Arr::has($filters, 'workflows') && in_array(null, $filters['workflows'])) {
            $query->where(function ($query) use ($filters) {
                $this->filterInField($query, $filters, 'workflows', 'workflows', 'workflow_template_id');
                $query->orWhere('tasks.workflow_id', null);
            });
        } else {
            $this->filterInField($query, $filters, 'workflows', 'workflows', 'workflow_template_id');
        }
        $this->filterSearchByResident($query, $filters);
        $this->filterByTaskOwner($query, $filters);
        $this->filterByCreatedBy($query, $filters);
        $this->searchByField($query, $filters, 'facility', 'facilities', 'name');
        if (Arr::has($filters, 'search')) {
            foreach ($filters['search'] as $value) {
                $value = preg_replace('/[,\s]+/', '', trim($value));
                $query->where(function ($query) use ($value) {
                    $query->where(DB::raw("CONCAT(
                        owners.first_name, ' ', owners.last_name
                    )"), 'like', "%$value%");
                    $query->orWhere(function ($query) use ($value) {
                        $query->where("residents.first_name", 'like', "%$value%");
                        $query->orWhere("residents.last_name", 'like', "%$value%");
                        $query->orWhere("residents.resident_id", 'like', "%$value%");
                    });
                    $query->orWhere('payers.desc', 'like', "%$value%");
                    $query->orWhere('tasks.name', 'like', "%$value%");
                    $query->orWhere('tasks.description', 'like', "%$value%");
                    $query->orWhere('workflows.name', 'like', "%$value%");
                    $query->orWhere('facilities.name', 'like', "%$value%");
                    $query->orWhere('workflows.description', 'like', "%$value%");
                    $this->searchBalanceFields($query, $value);
                });
            }
        }

        if (Arr::has($filters, 'created_by_in')) {
            $created_by_in = json_decode(Arr::get($filters, 'created_by_in'));
            if (is_array($created_by_in) && count($created_by_in) > 0) {
                $query->whereIn('creators.id', $created_by_in);
            }
        }

        if (Arr::has($filters, 'task_in')) {
            if (!is_array($filters['task_in'])) {
                $filters['task_in'] = json_decode($filters['task_in']);
            }
            if (count(Arr::get($filters, 'task_in')) > 0) {
                $query->whereIn('tasks.name', Arr::get($filters, 'task_in'));
            }
        }
        foreach (['detail_in', 'detail_not_in'] as $key) {
            if (!Arr::has($filters, $key)) {
                continue;
            }
            $details = Arr::get($filters, $key);
            if (!is_array($details)) {
                $details = json_decode($details, true);
            }
            if (empty($details)) {
                continue;
            }
            $emptyDescription = in_array(0, $details);
            $rawDescriptions = Workflow::whereIn('id', $details)->pluck('description')->toArray();
            $query->where(function ($q) use ($rawDescriptions, $emptyDescription, $key) {
                if ($key === 'detail_in') {
                    $q->whereIn('workflows.description', $rawDescriptions);

                    if ($emptyDescription) {
                        $q->orWhereNull('workflows.description')
                          ->orWhere('workflows.description', '');
                    }
                } elseif ($key === 'detail_not_in') {
                    $q->where(function ($subQ) use ($rawDescriptions) {
                        $subQ->whereNotIn('workflows.description', $rawDescriptions);
                    });

                    if ($emptyDescription) {
                        $q->where(function ($subQ) {
                            $subQ->whereNotNull('workflows.description')
                                 ->where('workflows.description', '!=', '');
                        });
                    }
                }
            });
        }
        if (Arr::has($filters, 'medicare_beneficiary_id_in')){
            $this->filterDynamicField($query, $filters, 'medicare_beneficiary_id_in', 'residents', 'medicare_beneficiary_id');
        }
        if (Arr::has($filters, 'medicare_beneficiary_id_not_in')){
            $this->filterDynamicField($query, $filters, 'medicare_beneficiary_id_not_in', 'residents', 'medicare_beneficiary_id');
        }
        if (Arr::has($filters, 'medicaid_id_in')){

            $this->filterDynamicField($query, $filters, 'medicaid_id_in', 'residents', 'medicaid_id');
        }
        if (Arr::has($filters, 'medicaid_id_not_in')){
            $this->filterDynamicField($query, $filters, 'medicaid_id_not_in', 'residents', 'medicaid_id');
        }

        if (Arr::has($filters, 'task_not_in')) {
            if (!is_array($filters['task_not_in'])) {
                $filters['task_not_in'] = json_decode($filters['task_not_in']);
            }
            if (count(Arr::get($filters, 'task_not_in')) > 0) {
                $query->whereNotIn('tasks.name', Arr::get($filters, 'task_not_in'));
            }
        }

        if (Arr::has($filters, 'owner_in')) {
            $ownerIn = json_decode(Arr::get($filters, 'owner_in'));
            if (is_countable($ownerIn) && count($ownerIn) > 0) {
                $query->whereIn('owners.id', $ownerIn);
            }
        }

        if (Arr::has($filters, 'bucket_color')) {
            $fillBucketsBalanceIds = [];
            $bucketsNamesNotFill = [];
            foreach ($filters['bucket_color'] as $bucket => $color) {

                if ($color != 'ffffff') {
                    $includeBalanceIds = DB::table('bucket_details')
                        ->select('bucket_details.balance_id')
                        ->from('bucket_details')
                        ->join('balances', 'bucket_details.balance_id', '=', 'balances.id')
                        ->where('balances.company_id', Auth::user()->company_id)
                        ->where('bucket_details.bucket_name_current', $bucket)
                        ->whereNotNull('bucket_details.color')
                        ->where('bucket_details.color', "#{$color}");
                    $includeBalanceIds = $includeBalanceIds->pluck('balance_id')->toArray();

                    empty($includeBalanceIds) ?: (
                    $fillBucketsBalanceIds = empty($fillBucketsBalanceIds) ?
                        $includeBalanceIds : array_intersect($fillBucketsBalanceIds, $includeBalanceIds));
                } else {
                    $bucketsNamesNotFill[] = $bucket;
                }

            }

            $fillBucketsBalanceIds = array_unique($fillBucketsBalanceIds);
            empty($fillBucketsBalanceIds) ?: $query->whereIn('balances.id', $fillBucketsBalanceIds);
            if (!empty($bucketsNamesNotFill)) {
                $excludeBalanceIds = DB::table('bucket_details')
                    ->select('bucket_details.balance_id')
                    ->from('bucket_details')
                    ->join('balances', 'bucket_details.balance_id', '=', 'balances.id')
                    ->where('balances.company_id', Auth::user()->company_id)
                    ->whereIn('bucket_details.bucket_name_current', $bucketsNamesNotFill)
                    ->whereNotNull('bucket_details.color')
                    ->where('bucket_details.color', '!=', '#ffffff');
                $bucketsNotFill = $excludeBalanceIds->pluck('balance_id');
                !$bucketsNotFill->count() ?: $query->whereNotIn('balances.id', $bucketsNotFill);
            }

            count($filters['bucket_color']) && empty($fillBucketsBalanceIds) && empty($bucketsNamesNotFill) ? $query->where('balances.id', -1) : null;
        }
        
        $this->filterByAssociation($filters, $query);

        $this->taskDateFilter($query, 'create_date', $filters, 'tasks.created_at');
        $this->taskDateFilter($query, 'due_date', $filters, 'tasks.due_date');
        $this->taskDateFilter($query, 'discharged_date', $filters, 'residents.discharged_date');
        $this->taskDateFilter($query, 'admit_date', $filters, 'residents.admit');

        if (Arr::has($filters, 'create_date_in') && count(json_decode(Arr::get($filters, 'create_date_in'))) > 0) {
            $value = DB::raw("STR_TO_DATE(tasks.created_at, '%Y-%m-%d')");
            $query->whereIn($value, json_decode(Arr::get($filters, 'create_date_in')));
        }

        if (Arr::has($filters, 'due_date_in') && count(json_decode(Arr::get($filters, 'due_date_in'))) > 0) {
            $query->whereIn('tasks.due_date', json_decode(Arr::get($filters, 'due_date_in')));
        }

        if (Arr::has($filters, 'discharged_date_in')) {
            $dcDates = json_decode(Arr::get($filters, 'discharged_date_in'), true);
            if (!empty($dcDates)) {
                $query->where(function($q) use ($dcDates) {
                    if (in_array("null", $dcDates) || in_array(null, $dcDates)) {
                        $q->whereNull('residents.discharged_date');
                        $dcDates = array_filter($dcDates, fn($date) => $date !== "null" && $date !== null);
                    }
                    if (!empty($dcDates)) {
                        $q->orWhereIn('residents.discharged_date', $dcDates);
                    }
                });
            }
        }

        if (Arr::has($filters, 'admit_date_in')) {
            $admitDates = json_decode(Arr::get($filters, 'admit_date_in'), true);
            if (!empty($admitDates)) {
                $query->where(function($q) use ($admitDates) {
                    if (in_array("null", $admitDates) || in_array(null, $admitDates)) {
                        $q->whereNull('residents.admit');
                        $admitDates = array_filter($admitDates, fn($date) => $date !== "null" && $date !== null);
                    }
                    if (!empty($admitDates)) {
                        $q->orWhereIn(DB::raw("DATE(STR_TO_DATE(residents.admit, '%Y-%m-%d'))"), $admitDates);
                    }
                });
            }
        }

        $query = $this->amountFilter($query, $filters);
        return $query;
    }

    /**
     * @param array $filters
     * @return \Illuminate\Support\Collection
     */
    public function fetchAllForRole($filters = [])
    {
        $query = $this->fetchAllForRoleMainQuery($filters);
        $query->distinct();
        if (Arr::has($filters, 'order_by') && count($filters['order_by'])) {
            $this->taskOrderBy($query, $filters, 'order_by');
        } else {
            $query->orderBy('tasks.due_date', 'asc');
            $query->orderBy('balances.total', 'desc');
            $query->orderBy('residents.first_name', 'asc');
            $query->orderBy('tasks.order', 'asc');
        }
        $customTotal = $this->getBucketsCustomTotal($query, $filters);
        $tasksQuery = clone $query;
        $tasksQuery = $tasksQuery->select('tasks.id as task_id');
        $wheres = $this->processWheres($tasksQuery->wheres);
        $orders = array_merge_recursive(...array_map(function ($order) {
            $result = [];
            if (isset($order['column'])) {
                $result[] = $order['column'];
            }
            return $result;
        }, $tasksQuery->orders));
        $whereOrders = array_merge($wheres, $orders);
        $removes = [];
        foreach (array_reverse($tasksQuery->joins) as $key => $join) {
            $table = strtok($join->table, ' ');
            $tableExist = array_filter($whereOrders, function ($element) use ($table) {
                return strpos($element, $table . '.') !== false;
            });
            if (!$tableExist) {
                if ($table !== $join->table) {
                    $parts = explode(' as ', $join->table);
                    $alias = $parts[1];
                    $tableExist = array_filter($whereOrders, function ($element) use ($alias) {
                        return strpos($element, $alias . '.') !== false;
                    });
                }
            }
            if (!$tableExist) {
                $removes[] = count($tasksQuery->joins) - 1 - $key;
            } else {
                foreach ($join->wheres as $where) {
                    if (isset($where['first'])) {
                        $whereOrders[] = $where['first'];
                    }
                    if (isset($where['second'])) {
                        $whereOrders[] = $where['second'];
                    }
                }
            }
        }
        foreach ($removes as $remove) {
            unset($tasksQuery->joins[$remove]);
        }
        $total = $tasksQuery->count();

        $pagination = ((isset($filters['per_page'])) && (isset($filters['page'])) && $filters['per_page'] > 0);
        if ($pagination) {
            $tasksQuery = $tasksQuery->skip(($filters['page'] - 1) * $filters['per_page'])->take($filters['per_page']);
        }

        $tasksPaginate = $tasksQuery->get()->toArray();
        $tasksData = array_map(function ($item) {
            return $item->task_id;
        }, $tasksPaginate);
        $query->wheres = [];

        $query->bindings['where'] = [];
        $query->whereIn('tasks.id', $tasksData);
        $paginateData = $query->get();

        if ($pagination) {
            return $this->customPaginationResult($paginateData, $filters, $total, $customTotal);
        } else {
            return collect([
                'customTotal' => $customTotal,
                'total' => $total,
                'data' => $paginateData,
            ])->toArray();
        }
    }

    function processWheres($wheres)
    {
        return array_merge_recursive(...array_map(function ($where) {
            $result = [];
            if (isset($where['type']) && ($where['type'] === 'Nested')) {
                $result = $this->processWheres($where['query']->wheres);
            } else {
                if (isset($where['column'])) {
                    $result[] = $where['column'];
                }
                if (isset($where['value'])) {
                    if (is_array($where['value'])) {
                        $result[] = join(',', $where['value']);
                    } else {
                        $result[] = (string)$where['value'];
                    }
                }
                if (isset($where['sql'])) {
                    $result[] = (string)$where['sql'];
                }
            }
            return $result;
        }, $wheres));
    }

    /**
     * @param array $filters
     * @return mixed
     */
    public function fetchAllForResidentLastNameThenWorkflow($filters = [])
    {
        $query = $this->fetchAllForRoleMainQuery($filters);
        $query->distinct();

        if (Arr::has($filters, 'order_by') && count($filters['order_by'])) {
            $this->taskOrderBy($query, $filters, 'order_by');
        } else {
            $query->orderBy('residents.last_name', 'asc');
            $query->orderBy('tasks.due_date', 'asc');
            $query->orderBy('balances.total', 'desc');
            $query->orderBy('tasks.order', 'asc');
        }

        $filters['due_dates'] = $query->pluck('task_due_date')->unique()->values();
        $customTotal = $this->getBucketsCustomTotal($query, $filters);
        $pagination = ((isset($filters['per_page'])) && (isset($filters['page'])) && $filters['per_page'] > 0);
        $paginateData = $query->get();
        if ($pagination) {
            $paginator = $query->paginate($filters['per_page']);
            $results  = array_merge($paginator->toArray(), [
                'customTotal' => $customTotal,
            ]);
            return $results;
        } else {
            $paginateData = $query->get();
            $total = $query->count();
            return collect([
                'customTotal' => $customTotal,
                'total' => $total,
                'data' => $paginateData,
            ])->toArray();
        }
    }

    private function taskOrderBy($query, $filters, $filterName)
    {
        if (Arr::has($filters, $filterName) && count($filters[$filterName])) {
            foreach ($filters[$filterName] as $item) {
                if (Arr::has($item, 'column')) {
                    $order = $item['order'] ?? 'desc';
                    if ($item['column'] === 'workflows.name') {
                        $query->orderByRaw("ISNULL(workflows.name), workflows.name $order")->orderBy('tasks.order', $order);
                    } elseif ($item['column'] === 'tasks.description') {
                        $query->orderByRaw("ISNULL(tasks.description), tasks.description $order");
                    } elseif ($item['column'] === 'residents.first_name') {
                        $query->orderBy('residents.last_name', $order)->orderBy('residents.first_name', $order);
                    } elseif ($item['column'] === 'owners.first_name') {
                        $query->orderBy('owners.first_name', $order)->orderBy('owners.last_name', $order);
                    } elseif ($item['column'] === 'workflows.description') {
                        $query->orderByRaw("ISNULL(workflows.description), workflows.description $order");
                    } elseif ($item['column'] === 'creators.first_name') {
                        $query->orderBy('creators.first_name', $order)->orderBy('creators.last_name', $order);
                    } elseif ($item['column'] === 'tasks.association') {
                        $query->orderBy('tasks.association', $order)->orderBy('tasks.bucket_name_current', $order);
                    } else {
                        $query->orderBy($item['column'], $item['order'] ?? 'desc');
                    }
                }
            }
        }
        return $query;
    }

    /**
     * @param array $filters
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function fetchAllForRoleGroupedOrder($filters = [])
    {
//        $groupStatusesDone = App('App\ARP\Task\Services\TaskStatusesService')->getStatusCodesByCategory(TaskStatuses::STATUS_CATEGORY_DONE);
//        $groupStatusesNotDone = App('App\ARP\Task\Services\TaskStatusesService')->getStatusCodesByCategory(TaskStatuses::STATUS_CATEGORY_NOT_DONE);

//        $group_1 = $this->fetchAllForRoleMainQuery($filters)
//            ->where('tasks.due_date', '<', NOW())
//            ->whereIn('tasks.status', $groupStatusesNotDone)
//            ->where('balances.total', '>', '3000')
//            ->distinct()
//            ->orderBy('due_date', 'asc')
//            ->orderBy('total', 'desc')
//            ->orderBy('residents.first_name', 'asc')
//            ->orderBy('tasks.order', 'asc');
//
//        $group_2 = $this->fetchAllForRoleMainQuery($filters)
//            ->where('tasks.due_date', '<', NOW())
//            ->whereIn('tasks.status', $groupStatusesNotDone)
//            ->whereNull('tasks.balance_id')
//            ->distinct()
//            ->orderBy('due_date', 'asc')
//            ->orderBy('residents.first_name', 'asc')
//            ->orderBy('tasks.order', 'asc');
//
//        $group_3_1 = $this->fetchAllForRoleMainQuery($filters)
//            ->where('tasks.due_date', '<', NOW())
//            ->whereIn('tasks.status', $groupStatusesDone)
//            ->where('balances.total', '>', '3000')
//            //TODO Payer (Payers are sorted by the sum of AR ($) for that Payer), then by
//            ->distinct()
//            ->orderBy('due_date', 'asc')
//            ->orderBy('total', 'desc')
//            ->orderBy('residents.first_name', 'asc')
//            ->orderBy('tasks.order', 'asc');
//
//        $group_3_2 = $this->fetchAllForRoleMainQuery($filters)
//            ->where('tasks.due_date', '>=', NOW())
//            ->where('balances.total', '>', '3000')
//            //TODO Payer (Payers are sorted by the sum of AR ($) for that Payer), then by
//            ->distinct()
//            ->orderBy('due_date', 'asc')
//            ->orderBy('total', 'desc')
//            ->orderBy('residents.first_name', 'asc')
//            ->orderBy('tasks.order', 'asc');
//
//
//        $group_4_1 = $this->fetchAllForRoleMainQuery($filters)
//            ->where('tasks.due_date', '<', NOW())
//            ->whereIn('tasks.status', $groupStatusesDone)
//            ->whereNull('tasks.balance_id')
//            ->distinct()
//            ->orderBy('due_date', 'asc')
//            ->orderBy('total', 'desc')
//            ->orderBy('residents.first_name', 'asc')
//            ->orderBy('tasks.order', 'asc');
//
//        $group_4_2 = $this->fetchAllForRoleMainQuery($filters)
//            ->where('tasks.due_date', '>=', NOW())
//            ->whereNull('tasks.balance_id')
//            ->distinct()
//            ->orderBy('due_date', 'asc')
//            ->orderBy('total', 'desc')
//            ->orderBy('residents.first_name', 'asc')
//            ->orderBy('tasks.order', 'asc');
//
//
//        $group_5 = $this->fetchAllForRoleMainQuery($filters)
//            ->where('tasks.due_date', '<', NOW())
//            ->whereIn('tasks.status', $groupStatusesNotDone)
//            ->where('balances.total', '<=', '3000')
//            ->distinct()
//            ->orderBy('due_date', 'asc')
//            ->orderBy('total', 'desc')
//            ->orderBy('residents.first_name', 'asc')
//            ->orderBy('tasks.order', 'asc');
//
//        $group_6_1 = $this->fetchAllForRoleMainQuery($filters)
//            ->where('tasks.due_date', '<', NOW())
//            ->whereIn('tasks.status', $groupStatusesDone)
//            ->where('balances.total', '<=', '3000')
//            ->distinct()
//            ->orderBy('due_date', 'asc')
//            ->orderBy('total', 'desc')
//            ->orderBy('residents.first_name', 'asc')
//            ->orderBy('tasks.order', 'asc');
//
//        $group_6_2 = $this->fetchAllForRoleMainQuery($filters)
//            ->where('tasks.due_date', '>=', NOW())
//            ->where('balances.total', '<=', '3000')
//            ->distinct()
//            ->orderBy('due_date', 'asc')
//            ->orderBy('total', 'desc')
//            ->orderBy('residents.first_name', 'asc')
//            ->orderBy('tasks.order', 'asc');
//
//        $group_1->unionAll($group_2)
//            ->unionAll($group_3_1)->unionAll($group_3_2)
//            ->unionAll($group_4_1)->unionAll($group_4_2)
//            ->unionAll($group_5)
//            ->unionAll($group_6_1)
//            ->unionAll($group_6_2);


        $group_1 = $this->fetchAllForRoleMainQuery($filters)
            ->where('tasks.due_date', '<', NOW())
            ->where('balances.total', '>', '3000')
            ->distinct()
            ->orderBy('tasks.due_date', 'asc')
            ->orderBy('balances.total', 'desc')
            ->orderBy('residents.first_name', 'asc')
            ->orderBy('tasks.order', 'asc');

        $group_2 = $this->fetchAllForRoleMainQuery($filters)
            ->where('tasks.due_date', '<', NOW())
            ->whereNull('tasks.balance_id')
            ->distinct()
            ->orderBy('tasks.due_date', 'asc')
            ->orderBy('residents.first_name', 'asc')
            ->orderBy('tasks.order', 'asc');

        $group_3 = $this->fetchAllForRoleMainQuery($filters)
            ->where('tasks.due_date', '>=', NOW())
            ->where('balances.total', '>', '3000')
            ->distinct()
            ->orderBy('payers.active_ar_sum', 'desc')
            ->orderBy('tasks.due_date', 'asc')
            ->orderBy('balances.total', 'desc')
            ->orderBy('residents.first_name', 'asc')
            ->orderBy('tasks.order', 'asc');

        $group_4 = $this->fetchAllForRoleMainQuery($filters)
            ->where('tasks.due_date', '>=', NOW())
            ->whereNull('tasks.balance_id')
            ->distinct()
            ->orderBy('tasks.due_date', 'asc')
            ->orderBy('balances.total', 'desc')
            ->orderBy('residents.first_name', 'asc')
            ->orderBy('tasks.order', 'asc');

        $group_5 = $this->fetchAllForRoleMainQuery($filters)
            ->where('tasks.due_date', '<', NOW())
            ->where('balances.total', '<=', '3000')
            ->distinct()
            ->orderBy('tasks.due_date', 'asc')
            ->orderBy('balances.total', 'desc')
            ->orderBy('residents.first_name', 'asc')
            ->orderBy('tasks.order', 'asc');

        $group_6 = $this->fetchAllForRoleMainQuery($filters)
            ->where('tasks.due_date', '>=', NOW())
            ->where('balances.total', '<=', '3000')
            ->distinct()
            ->orderBy('tasks.due_date', 'asc')
            ->orderBy('balances.total', 'desc')
            ->orderBy('residents.first_name', 'asc')
            ->orderBy('tasks.order', 'asc');

//        $group_1->unionAll($group_2)->unionAll($group_3)->unionAll($group_4)->unionAll($group_5)->unionAll($group_6);
//        return $group_1->paginate($filters['per_page']);

        $groups = $group_1->get();
        $groups = $groups->merge($group_2->get());
        $groups = $groups->merge($group_3->get());
        $groups = $groups->merge($group_4->get());
        $groups = $groups->merge($group_5->get());
        $groups = $groups->merge($group_6->get());

        if ($filters['per_page']) {
            $paginator =  new LengthAwarePaginator($groups->forPage($filters['page'], $filters['per_page']),
                $groups->count(), $filters['per_page'], $filters['page'], []);
            return $paginator->toArray();
        }
        return $groups->toArray();
    }

    /**
     * @param $userId
     * @param null $status
     * @return int
     */
    public function getCountTasksForUser($userId, $status = null)
    {
        $query = DB::table('tasks')
            ->where('tasks.owner_id', $userId)
            ->whereNull('deleted_at')
            ->where('tasks.state', Task::STATE_ACTIVE);
        is_null($status) ?: $query->where('status', $status);
        return $query->count();
    }

    /**
     * @param $userId
     * @param array $statusesCode
     * @return mixed
     */
    public function getCountTasksByStatusesForUser($userId, $statusesCode = [])
    {
        $query = DB::table('tasks')
            ->where('owner_id', $userId)
            ->where('state', Task::STATE_ACTIVE)
            ->whereIn('status', $statusesCode)
            ->where('due_date', '<', Carbon::now()->toDateTimeString());
        return $query->count();
    }

    /**
     * @param array $ownerIds
     * @param array $statusesCode
     * @return \Illuminate\Support\Collection|mixed
     */
    public function findUserWithMinCountTasks($ownerIds = [], $statusesCode = [])
    {
        $query = DB::table('tasks')
            ->select('tasks.owner_id',
                DB::raw("COUNT(tasks.owner_id) as tasks_count"))
            ->whereIn('tasks.owner_id', $ownerIds)
            ->whereIn('tasks.status', $statusesCode)
            ->where('tasks.state', Task::STATE_ACTIVE)
            ->groupBy('tasks.owner_id');

        return $query->get();
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function tasksBalanceTotal($filters = [], $statusesCode = [])
    {
        $query = DB::table('tasks')
            ->select('tasks.name', DB::raw("SUM(balances.total) as total"))
            ->join('balances', 'tasks.balance_id', '=', 'balances.id')
            ->join('residents', 'tasks.resident_id', '=', 'residents.id');
        if(Arr::has($filters, 'facilities')) {
            $query->join('facilities', 'residents.facility_id', '=', 'facilities.id');
            $query = $this->filterByRole($query);
            $query = $this->filterInField($query, $filters, 'facilities', 'facilities', 'id');
        }
        $query->where('balances.total', '>', 0);
        $query->where('tasks.state', Task::STATE_ACTIVE);
        $query->whereIn('tasks.status', $statusesCode);
        $query->groupBy('tasks.name');
        $query->orderBy('total', 'desc');

        return $query->get();
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function taskBalanceTotalDetailed($filters = [], $statusesCode = [])
    {
        if (CompanyService::is24BucketCompany($this->getCompanyId())) {
            $query = DB::table('tasks')
                ->select(
                    'workflows.name as workflow_name',
                    DB::raw("count(tasks.id) as count_tasks_in_workflow"),
                    'tasks.order as task_order',
                    'owners.first_name as owner_first_name',
                    'owners.last_name as owner_last_name',
                    'residents.first_name as resident_first_name',
                    'residents.last_name as resident_last_name',
                    'residents.resident_id as import_resident_id',
                    'payers.desc as payer_desc',
                    'tasks.name as task_name',
                    'tasks.status as task_name',
                    'tasks.due_date as task_due_date',
                    'balances.total as balance_total',
                    'balances.current as balance_current',
                    'balances.bucket_30 as balance_bucket_30',
                    'balances.bucket_60 as balance_bucket_60',
                    'balances.bucket_90 as balance_bucket_90',
                    'balances.bucket_120 as balance_bucket_120',
                    'balances.bucket_150 as balance_bucket_150',
                    'balances.bucket_180 as balance_bucket_180',
                    'balances.bucket_210 as balance_bucket_210',
                    'balances.bucket_240 as balance_bucket_240',
                    'balances.bucket_270 as balance_bucket_270',
                    'balances.bucket_300 as balance_bucket_300',
                    'balances.bucket_330 as balance_bucket_330',
                    'balances.bucket_360 as balance_bucket_360',
                    'balances.bucket_390 as balance_bucket_390',
                    'balances.bucket_420 as balance_bucket_420',
                    'balances.bucket_450 as balance_bucket_450',
                    'balances.bucket_480 as balance_bucket_480',
                    'balances.bucket_510 as balance_bucket_510',
                    'balances.bucket_540 as balance_bucket_540',
                    'balances.bucket_570 as balance_bucket_570',
                    'balances.bucket_600 as balance_bucket_600',
                    'balances.bucket_630 as balance_bucket_630',
                    'balances.bucket_660 as balance_bucket_660',
                    'balances.bucket_690 as balance_bucket_690',
                    'balances.insurance_co as balances_insurance_co',
                    'balances.policy_number as balances_policy_number',
                    'users.first_name as user_first_name',
                    'users.last_name as user_last_name',
                    'tasks.created_at as task_created_at'
                )
                ->join('residents', 'tasks.resident_id', '=', 'residents.id')
                ->join('balances', 'tasks.balance_id', '=', 'balances.id')
                ->join('payers', 'balances.payer_id', '=', 'payers.id')
                ->leftJoin('workflows', 'tasks.workflow_id', '=', 'workflows.id')
                ->leftJoin('tasks as workflowTasks', 'workflows.id', '=', 'workflowTasks.workflow_id')
                ->join('users as owners', 'owners.id', '=', 'tasks.owner_id')
                ->join('users', 'users.id', '=', 'tasks.user_id');
        } else {
            $query = DB::table('tasks')
                ->select(
                    'workflows.name as workflow_name',
                    DB::raw("count(tasks.id) as count_tasks_in_workflow"),
                    'tasks.order as task_order',
                    'owners.first_name as owner_first_name',
                    'owners.last_name as owner_last_name',
                    'residents.first_name as resident_first_name',
                    'residents.last_name as resident_last_name',
                    'residents.resident_id as import_resident_id',
                    'payers.desc as payer_desc',
                    'tasks.name as task_name',
                    'tasks.status as task_name',
                    'tasks.due_date as task_due_date',
                    'balances.total as balance_total',
                    'balances.current as balance_current',
                    'balances.bucket_30 as balance_bucket_30',
                    'balances.bucket_60 as balance_bucket_60',
                    'balances.bucket_90 as balance_bucket_90',
                    'balances.bucket_120 as balance_bucket_120',
                    'balances.bucket_150 as balance_bucket_150',
                    'balances.bucket_180 as balance_bucket_180',
                    'balances.bucket_210 as balance_bucket_210',
                    'balances.bucket_240 as balance_bucket_240',
                    'balances.bucket_270 as balance_bucket_270',
                    'balances.bucket_300 as balance_bucket_300',
                    'balances.bucket_330 as balance_bucket_330',
                    'balances.bucket_360 as balance_bucket_360',
                    'balances.insurance_co as balances_insurance_co',
                    'balances.policy_number as balances_policy_number',
                    'users.first_name as user_first_name',
                    'users.last_name as user_last_name',
                    'tasks.created_at as task_created_at'
                )
                ->join('residents', 'tasks.resident_id', '=', 'residents.id')
                ->join('balances', 'tasks.balance_id', '=', 'balances.id')
                ->join('payers', 'balances.payer_id', '=', 'payers.id')
                ->leftJoin('workflows', 'tasks.workflow_id', '=', 'workflows.id')
                ->leftJoin('tasks as workflowTasks', 'workflows.id', '=', 'workflowTasks.workflow_id')
                ->join('users as owners', 'owners.id', '=', 'tasks.owner_id')
                ->join('users', 'users.id', '=', 'tasks.user_id');
        }
            if(Arr::has($filters, 'facilities')) {
                $query->join('facilities', 'residents.facility_id', '=', 'facilities.id');
                $query = $this->filterByRole($query);
                $query = $this->filterInField($query, $filters, 'facilities', 'facilities', 'id');

            }
        $query->where('tasks.state', Task::STATE_ACTIVE);
        $query->whereIn('tasks.status', $statusesCode);
        $query->groupBy('tasks.id');
        $query->orderBy('total', 'desc');

        return $query->get();
    }

    /**
     * @param array $filters
     * @return \Illuminate\Support\Collection
     */
    public function countActiveTasksPerBalances($filters = [])
    {
        $query = DB::table('tasks')
            ->select('balances.id as balance_id', 'balances.total as balance_total',
                DB::raw("Count(tasks.id) as tasks_count")
            )
            ->join('balances', 'tasks.balance_id', '=', 'balances.id')
            ->join('residents', 'tasks.resident_id', '=', 'residents.id')
            ->join('facilities', 'residents.facility_id', '=', 'facilities.id')
            ->join('users as owners', 'tasks.owner_id', '=', 'owners.id');

        $query = $this->filterByRole($query);
        $query = $this->filterInField($query, $filters, 'facilities', 'facilities', 'id');

        $query->where('balances.total', '>', 0);
        $query->whereNull('balances.deleted_at');
        $query->where('tasks.state', Task::STATE_ACTIVE);

        $query->groupBy('balances.id');
        return $query->get();
    }

    /**
     * @param array $filters
     * @return \Illuminate\Support\Collection
     */
    public function countTaskIncompletePerStaffBalances($filters = [], $dueDateType = '', $statusesCode = [])
    {
        $query = DB::table('tasks')
            ->select('owners.id as owner_id', 'owners.first_name', 'owners.last_name', 'balances.id as balance_id', 'balances.total',
                DB::raw("Count(tasks.id) as tasks_count")
            )
            ->join('balances', 'tasks.balance_id', '=', 'balances.id')
            ->join('residents', 'tasks.resident_id', '=', 'residents.id')
            ->join('facilities', 'residents.facility_id', '=', 'facilities.id')
            ->join('users as owners', 'tasks.owner_id', '=', 'owners.id')
            ->where('balances.deleted_at', Null)
            ->where('balances.total', '>', 0)
            ->where('tasks.state', Task::STATE_ACTIVE)
            ->whereIn('tasks.status', $statusesCode);

        $query = $this->filterByRole($query);
        $query = $this->filterInField($query, $filters, 'facilities', 'facilities', 'id');

        switch ($dueDateType) {
            case 'ontime':
                $query->where('due_date', '>=', Carbon::now()->toDateString());
                break;
            case 'overdue':
                $query->where('due_date', '<', Carbon::now()->toDateString());
                break;
        }

        $query->groupBy('owners.id', 'balances.id');
        return $query->get();
    }

    /**
     * @param array $filters
     * @return \Illuminate\Support\Collection
     */
    public function countTaskPerStaff($filters = [], $dueDateType = '', $statusesCode = [])
    {
        $query = DB::table('tasks')
            ->select('owners.id as owner_id', 'owners.first_name', 'owners.last_name',
                DB::raw("Count(tasks.id) as count_" . $dueDateType)
            )
            ->join('residents', 'tasks.resident_id', '=', 'residents.id')
            ->join('facilities', 'residents.facility_id', '=', 'facilities.id')
            ->join('users as owners', 'tasks.owner_id', '=', 'owners.id')
            ->where('tasks.state', Task::STATE_ACTIVE)
            ->where('facilities.enabled', Facility::FACILITY_ENABLED)
            ->whereIn('tasks.status', $statusesCode);

        $query = $this->filterByRole($query);
        $query = $this->filterInField($query, $filters, 'facilities', 'facilities', 'id');

        switch ($dueDateType) {
            case 'ontime':
                $query->where('due_date', '>=', Carbon::now()->toDateString());
                break;
            case 'overdue':
                $query->where('due_date', '<', Carbon::now()->toDateString());
                break;
        }

        $query->groupBy('owners.id');
        return $query->get();
    }

    /**
     * @param $filters
     * @return \Illuminate\Support\Collection
     */
    public function countTasksByUsers($filters)
    {
        $subQuery = DB::table('logs')
            ->select(
                'tasks.owner_id',
                'task_id',
                DB::raw('MAX(logs.created_at) as created_at'))
            ->join('tasks', 'task_id', 'tasks.id')
            ->join('residents', 'tasks.resident_id', '=', 'residents.id')
            ->join('facilities', 'residents.facility_id', '=', 'facilities.id')
            ->join('role_user', 'tasks.owner_id', 'role_user.user_id')
            ->where('event', 'status')
            ->whereBetween('logs.created_at', $filters['period']);
        if (Arr::has($filters, 'statuses')) {
            $subQuery->where(function ($query) use ($filters) {
                foreach ($filters['statuses'] as $key => $value) {
                    $key ? $query->orWhere('detail', 'LIKE', '%->' . $value) : $query->where('detail', 'LIKE', '%->' . $filters['statuses'][0]);
                }
            });
        }
        if (Arr::has($filters, 'roles') && count($filters['roles'])) {
            $rolesId = [];
            foreach ($filters['roles'] as $key => $roleName) {
                $rolesId[] = Role::getRoleId($roleName);
            }
            $subQuery->whereIn('role_user.role_id', $rolesId);
        }
        $subQuery = $this->filterByRole($subQuery);
        $subQuery = $this->filterInField($subQuery, $filters, 'facilities', 'facilities', 'id');
        $subQuery = $this->filterInField($subQuery, $filters, 'statuses', 'tasks', 'status');
        $subQuery->groupBy('task_id', 'tasks.owner_id');


        return DB::table(DB::raw("({$subQuery->toSql()}) as sub"))
            ->select(
                'owner_id',
                DB::raw('COUNT( task_id ) as count'))
            ->mergeBindings($subQuery)
            ->groupBy('owner_id')
            ->get();
    }
    public function completedTasksByStaff($filters)
    {
        $latestLogs = DB::table('logs')
            ->select('task_id', DB::raw('MAX(created_at) as created_at'))
            ->whereIn('event', ['create', 'status'])
            ->groupBy('task_id');

        $query = DB::table('tasks')
            ->select(
                'tasks.id as task_id',
                'tasks.created_at as tasks_created_at',
                'tasks.updated_at as tasks_updated_at',
                'latest_logs.created_at as log_created_at',
                DB::raw('ROUND(TIMESTAMPDIFF(second, tasks.created_at, latest_logs.created_at)/ (24 * 60 * 60),2) AS time_taken'),
                'users.first_name',
                'users.last_name',
                'tasks.name as task_name',
                'workflows.name as workflows_name',
                'task_statuses.name as task_statuses_name',
                'tasks.state'
            )
            ->join('workflows', 'tasks.workflow_id', 'workflows.id')
            ->join('residents', 'tasks.resident_id', 'residents.id')
            ->leftJoin('facilities', 'residents.facility_id', '=', 'facilities.id')
            ->join('task_statuses', 'tasks.status', 'task_statuses.code')
            ->join('users', 'tasks.owner_id', 'users.id')
            ->leftJoinSub($latestLogs, 'latest_logs', function ($join) {
                $join->on('tasks.id', '=', 'latest_logs.task_id');
            });
        $query->where(function ($query) use ($filters) {
            !Arr::has($filters, 'statuses') ?: $query->whereIn('task_statuses.code', $filters['statuses']);
        });
        !Arr::has($filters, 'date_from') ?: $query->where('latest_logs.created_at', '>=', $filters['date_from']);
        !Arr::has($filters, 'date_to') ?: $query->where('latest_logs.created_at', '<=', $filters['date_to']);

        $this->filterByRole($query);
        $this->filterInField($query, $filters, 'facilities', 'facilities', 'id');
        $query->orderBy('users.last_name');
        return $query->get();
    }

    private function amountFilter(Builder $query, $filters): Builder
    {

        foreach ($filters as $key => $filter) {
            $columnName = $this->getAmountColumnFromParameter($key);
            if ($columnName) {
                $searchString = explode(',', $filter[0]);
                if (!isset($searchString[0], $searchString[1]) || ($searchString[0] === '' && $searchString[1] === '')) {
                     continue;
                 }
                $searchString[0] = $this->formatToTwoDecimals($searchString[0]);
                $column = "balances.{$columnName}";
                $value = strpos($searchString[0], '.') === false ? DB::raw("FLOOR({$column})") : $column;
                if (str_ends_with($key, '_greater_than')) {
                    $query->where($column, '>', $searchString[0]);
                } elseif (str_ends_with($key, '_less_than')) {
                    $query->where($column, '<', $searchString[0]);
                } elseif (str_ends_with($key, '_between')) {
                    $query->whereBetween($column, $searchString);
                } elseif (str_ends_with($key, '_not_equal')) {
                    $query->where($value, '!=', $searchString[0]);
                } elseif (str_ends_with($key, '_equal')) {
                    $query->where($value, '=', $searchString[0]);
                }
            }
        }
        return $query;
    }

    private function taskDateFilter(Builder $query, string $field, array $filters, $columnName = null): Builder
    {
        if (Arr::has($filters, $field)) {

            $dateData = explode(',', $filters[$field][0]);
            $dateForm = Carbon::parse($dateData[1])->toDateString();
            $value = null;

            if ($columnName) {
                $field = $columnName;
                if(strpos($columnName, '.') !== false) {
                    $value = $field;
                }
            }

            if(!$value) {
                $value = "tasks.$field";
            }
            switch ($dateData[0]) {
                case 'greater_than':
                    $query->whereDate($value, '>=', $dateForm);
                    break;
                case 'less_than':
                    $query->whereDate($value, '<=', $dateForm);
                    break;
                case 'between':
                    $dateTo = Carbon::parse($dateData[2])->toDateString();
                    $query->whereBetween($value, [$dateForm, $dateTo]);
                    break;
                case 'equal':
                    $query->whereDate($value, $dateForm);
                    break;
                case 'not_equal':
                    $query->whereDate($value, '!=', $dateForm);
                    break;
            }
        }
        return $query;
    }

    private function customPaginationResult($data, $filters, $totalItems, $customTotal)
    {
        $currentPage = $filters['page'];
        $perPage = $filters['per_page'];
        $lastPage = ($perPage && $perPage > 0) ? ceil($totalItems / $perPage) : 1;
        $baseUrl = env('app.APP_URL') . '/api/get-tasks';
        $firstPageUrl = $baseUrl . '?page=1';
        $lastPageUrl = $baseUrl . '?page=' . $lastPage;
        $nextPageUrl = $currentPage < $lastPage ? $baseUrl . '?page=' . ($currentPage + 1) : null;
        $prevPageUrl = $currentPage > 1 ? $baseUrl . '?page=' . ($currentPage - 1) : null;
        $from = ($currentPage - 1) * $perPage + 1;
        $to = min($totalItems, $currentPage * $perPage);
        return collect([
            'customTotal' => $customTotal,
            'total' => $totalItems,
            'per_page' => $perPage,
            'current_page' => $currentPage,
            'last_page' => $lastPage,
            'first_page_url' => $firstPageUrl,
            'last_page_url' => $lastPageUrl,
            'next_page_url' => $nextPageUrl,
            'prev_page_url' => $prevPageUrl,
            'path' => $baseUrl,
            'from' => $from,
            'to' => $to,
            'data' => $data,
        ])->toArray();
    }

    private function getEnabledFacilities()
    {
        return DB::table('facilities')
            ->where('company_id', Auth::user()->company_id)
            ->where('enabled', Facility::FACILITY_ENABLED)
            ->pluck('id')
            ->toArray();
    }

    /**
     * @param array $workflowTemplateId
     * @param array $statuses
     * @return mixed
     */
    public function getTaskCountByWorkflowTemplateId($templateId, $statuses)
    {
        $taskCount = Task::select('task_templates.id', \DB::raw('COUNT(tasks.id) as task_count'))
            ->join('task_templates', 'tasks.task_template_id', '=', 'task_templates.id')
            ->where('task_templates.id', '=', $templateId)
            ->whereIn('tasks.status', $statuses)
            ->first();
        return $taskCount;
    }

    /**
     * @param array $filters
     * @param Builder $query
     * @return void
     */
    public function filterByAssociation(array $filters, Builder $query): void
    {
        if (Arr::has($filters, 'association_in')) {
            $query->where(function ($cquery) use ($filters) {
                $associationFilters = json_decode(Arr::get($filters, 'association_in'));
                foreach ($associationFilters as $associationIn) {
                    $cquery->orWhere('tasks.association_label', $associationIn);
                }
            });
        }
    }

    public function getTaskCompanies($taskCompany = false)
    {
        $companies = [];
        $userCompany = Auth::user()->company_id;
        if ($taskCompany) {
            $companies[] = $userCompany;
            $companies[] = -1;
        } else {
            $companies[] = $userCompany;
        }
        return $companies;
    }

    public function getResidentBalanceDetails($residentId,$payerTypeIds,$payerIds)
    {
        $baseBuckets = Balance::BUCKET12LIST;
        if (CompanyService::is24BucketCompany($this->getCompanyId())) {
            $baseBuckets = Balance::BUCKET24LIST;
        }
        $selectFields = [
            'balances.id as balance_id',
            DB::raw('SUM(balances.total) as balance_total'),
            DB::raw('SUM(balances.current) as balance_current'),
            'balances.insurance_co as balances_insurance_co',
            'balances.policy_number as balances_policy_number',
            'balances.deleted_at as balance_deleted_at',
            'payers.type_id as payer_type_id'
        ];

        foreach ($baseBuckets as $bucket) {
            $selectFields[] = DB::raw("SUM(balances.bucket_{$bucket}) as balance_bucket_{$bucket}");
        }
        $query = DB::table('balances')
            ->select($selectFields)
            ->join('payers', 'balances.payer_id', '=', 'payers.id');
        if (!is_null($payerIds)) {
            $query->WhereIn('balances.payer_id',$payerIds);
        }
        if (!is_null($payerTypeIds)) {
            $query->WhereIn('payers.type_id',$payerTypeIds);
        }
        $query->whereNull('balances.deleted_at')
        ->where('resident_id', $residentId);
        return $query->first();
    }
    public function getBucketsTotal($results)
    {
        $is24Bucket = CompanyService::is24BucketCompanyByDbId(Auth::user()->company_id);
        $buckets = $is24Bucket ? Balance::BUCKET24LIST : Balance::BUCKET12LIST;
        $bucketArr = [];
        foreach ($buckets as $bucket) {
            $sum = number_format($results->sum('balance_bucket_' . $bucket), 2, '.', '');
            $bucketArr['bucket_' . $bucket] = $sum;
        }
        return $bucketArr;
    }
    public function getBucketsCustomTotal($queryResults, $filters)
    {
        $user = Auth::user();
        $companyId = $user->company_id;
        $user_id = $user->id;
        $aggregationFilters = unserialize(serialize($filters));
        $rootCacheKey = "INBOX_BALANCE_CACHE_AGGREGATED_{$companyId}";
        $paramsKey = serialize([
            $aggregationFilters,
            "user_id" => $user_id,
        ]);
        $allResults = $queryResults->get();
        $totalBalance = $allResults->sum('balance_total');

        $totalData = [
            'row_title' => 'Total',
            'row_subtitle' => 'for all pages',
            'balance' => number_format($totalBalance, 2, '.', ''),
            'current' => number_format($allResults->sum('balance_current'), 2, '.', ''),
            'bucket_subTotal' => number_format($totalBalance, 2, '.', ''),
        ];
        $totalData = collect($totalData)->merge($this->getBucketsTotal($allResults));

        $perPage = $filters['per_page'] ?? 25;
        $currentPage = $filters['page'] ?? 1;
        $paginatedResults = $allResults->forPage($currentPage, $perPage);
        $subtotalBalance = $paginatedResults->sum('balance_total');

        $subtotalData = [
            'row_title' => 'Subtotal',
            'row_subtitle' => 'for this page',
            'balance' => number_format($subtotalBalance, 2, '.', ''),
            'current' => number_format($paginatedResults->sum('balance_current'), 2, '.', ''),
            'bucket_subTotal' => number_format($subtotalBalance, 2, '.', ''),
        ];
        $subtotalData = collect($subtotalData)->merge($this->getBucketsTotal($paginatedResults));
        $customTotal = [$subtotalData, $totalData];
        return $customTotal;
    }

    public function getCompanyBucketList(): array
    {
        return CompanyService::is24BucketCompany($this->getCompanyId())
            ? Balance::BUCKET24LIST
            : Balance::BUCKET12LIST;
    }

    /** Safe float cast */
    public function toFloat($v): float
    {
        return (float) (is_numeric($v) ? $v : 0);
    }

    /** Money/string format */
    public function fmt2($n): string
    {
        return number_format((float)$n, 2, '.', '');
    }
    /**
     * Compute a per-row DELTA between current task row values and the new $balanceInfo.
     */
    public function computeResidentBalanceDelta(object $row, object $balanceInfo, array $buckets): array
    {
        $delta = [
            'balance' => $this->toFloat($balanceInfo->balance_total   ?? null) - $this->toFloat($row->balance_total   ?? null),
            'current' => $this->toFloat($balanceInfo->balance_current ?? null) - $this->toFloat($row->balance_current ?? null),
        ];
        foreach ($buckets as $b) {
            $prev = $this->toFloat($row->{"balance_bucket_{$b}"} ?? null);
            $next = $this->toFloat($balanceInfo->{"balance_bucket_{$b}"} ?? null);
            $delta["bucket_{$b}"] = $next - $prev;
        }
        return $delta;
    }

    /**
     * Patch Total  / Subtotal
     */
    public function patchCustomTotalsArray(array &$tasks, array $delta, array $buckets): void
    {
        if (!isset($tasks['customTotal'][0]) || !isset($tasks['customTotal'][1])) {
            $blank = [
                'row_title'       => '',
                'row_subtitle'    => '',
                'balance'         => '0.00',
                'current'         => '0.00',
                'bucket_subTotal' => '0.00',
            ];
            foreach ($buckets as $b) { $blank["bucket_{$b}"] = '0.00'; }
            $tasks['customTotal'][0] = collect($blank);
            $tasks['customTotal'][1] = collect($blank);
        }
        foreach ([0, 1] as $idx) {
            $row = $tasks['customTotal'][$idx];
            $arr = $row instanceof \Illuminate\Support\Collection ? $row->toArray() : (array)$row;

            $arr['balance']         = $this->fmt2($this->toFloat($arr['balance'] ?? 0) + ($delta['balance'] ?? 0));
            $arr['current']         = $this->fmt2($this->toFloat($arr['current'] ?? 0) + ($delta['current'] ?? 0));
            // Treat bucket_subTotal the same as balance
            $arr['bucket_subTotal'] = $this->fmt2($this->toFloat($arr['bucket_subTotal'] ?? 0) + ($delta['balance'] ?? 0));

            foreach ($buckets as $b) {
                $k = "bucket_{$b}";
                $arr[$k] = $this->fmt2($this->toFloat($arr[$k] ?? 0) + ($delta[$k] ?? 0));
            }
            if ($idx === 0) {
                $arr['row_title']    = 'Subtotal';
                $arr['row_subtitle'] = 'for this page';
            } else {
                $arr['row_title']    = 'Total';
                $arr['row_subtitle'] = 'for all pages';
            }
            $tasks['customTotal'][$idx] = collect($arr);
        }
    }
    /**
     * Get dependent tasks for a given task.
     *
     * @param  $templateId
     * @param  $order
     * @param  $status
     * @return $Query results
     */
    public function getDependentTasksByTriggerRules($order, $status, $templateId) {
        $rows = DB::table('task_templates as tt')
                ->leftJoin('task_owner_rules as tor', 'tor.id', '=', 'tt.owner_rule_id')
                ->whereRaw(
                    "JSON_CONTAINS(tt.trigger_rules, JSON_OBJECT('taskItem', ?), '$')",
                    [$order]
                )
                ->whereRaw(
                    "JSON_CONTAINS(tt.trigger_rules, JSON_OBJECT('status', ?), '$')",
                    [$status]
                )
                ->where('tt.workflow_template_id', $templateId)
                ->select([
                    'tt.id',
                    'tt.workflow_template_id',
                    'tt.name as task_name',
                    'tt.deleted_at as deleted_at',
                    'tor.id as owner_rule_id',
                    'tor.name as owner_rule_name',
                ])
                ->get();
        return $rows;
    }
}
