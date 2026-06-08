<?php

namespace App\Http\Controllers\API\Filters;

use App\ARP\Task\Services\TaskStatusesService;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Task;
use App\Models\TaskStatuses;
use App\Models\Workflow;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Traits\TableFilters;
use Illuminate\Support\Arr;
use App\Models\Facility;
use Illuminate\Database\Query\Builder;

class InboxTaskAmountController extends Controller
{
    use TableFilters;

    public function __invoke(Request $request, TaskStatusesService $taskStatusesService){
        $data = $this->generateQuery($request);
        $total = $data->sum('count') ?? 0;
        $taskStatuses = array();
        foreach($taskStatusesService->getStatuses() as $status)
        {
            $count = $data->where('status', $status->status->code)->first()->count ?? 0;
            $taskStatuses[] = [
                'code' => $status->status->code,
                'name' => $status->status->name,
                'count' => $count,
                'percent' => $count > 0 && $total > 0 ? round(100*$count/$total, 2) : 0
            ];
        }

        $order = [
            "To Do" => 0,
            "Stuck" => 1,
            "Not needed" => 2,
            "Working" => 3,
            "Done" => 4
        ];

        usort($taskStatuses, function ($a, $b) use ($order) {
            return $order[$a['name']] <=> $order[$b['name']];
        });

        $statusesIdGroupNotDone = $taskStatusesService->getStatusCodesByCategory(TaskStatuses::STATUS_CATEGORY_NOT_DONE);
        $overdue = $this->generateQuery($request, $statusesIdGroupNotDone);

        $amount = [
            'total' => $total,
            'statuses' => $taskStatuses,
            'overdue' => [
                'count' => $overdue,
                'percent' => $overdue > 0 && $total > 0 ? round(100*$overdue/$total, 2) : 0,
            ],
        ];
        return $amount;
    }

    public function generateQuery(Request $request, $overdue = null)
    {
        $filters = $this->prepareFilters($request->filters ?? []);
        $query = DB::table('tasks')
            ->leftJoin('users as owners', 'tasks.owner_id', '=', 'owners.id')
            ->leftJoin('facilities', 'facilities.id', 'tasks.facility_id')
            ->leftJoin('balances', 'tasks.balance_id', '=', 'balances.id')
            ->leftJoin('payers', 'balances.payer_id', '=', 'payers.id')
            ->leftJoin('workflows', 'tasks.workflow_id', '=', 'workflows.id')
            ->leftJoin('residents', 'tasks.resident_id', '=', 'residents.id')
            ->leftJoin('task_statuses', 'tasks.status', '=', 'task_statuses.code')
            ->whereNull('tasks.deleted_at')
            ->where('tasks.state', Task::STATE_ACTIVE);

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

        if (Arr::has($filters, 'created_by_in') && !empty(Arr::get($filters, 'created_by_in'))) {
            $query->whereIn('tasks.user_id', Arr::get($filters, 'created_by_in'));
        }

        if (Arr::has($filters, 'owner_in') && !empty(Arr::get($filters, 'owner_in'))) {
            $query->whereIn('tasks.owner_id', Arr::get($filters, 'owner_in'));
        }

        if (Arr::has($filters, 'task_in') && !empty(Arr::get($filters, 'task_in'))) {
            $this->filterInField($query, $filters, 'task_in', 'tasks', 'name');
        }

        if (Arr::has($filters, 'due_date_in') && !empty(Arr::get($filters, 'due_date_in')) && $overdue == null) {
            $this->filterInField($query, $filters, 'due_date_in', 'tasks', 'due_date');
        }

        if (Arr::has($filters, 'status_code') && !empty(Arr::get($filters, 'status_code'))) {
            $this->filterInField($query, $filters, 'status_code', 'task_statuses', 'code');
        }

        $this->filterByAssociation($filters, $query);

        $enabledFacilities = $this->getEnabledFacilities();
        if(Auth::user()->isStaff()) {
            $userEnabledFacilities = Auth::user()->facilities()->get()->pluck('id')->toArray();
            $enabledFacilities = array_intersect($enabledFacilities, $userEnabledFacilities);
            $companies = $this->getTaskCompanies(true);
            $query->whereIn('tasks.company_id', $companies);
        } else {
            $this->filterByRole($query, true);
        }
        $enabledFacilities[] = -1;
        if (Arr::has($filters, 'facilities') && !empty(Arr::get($filters, 'facilities'))) {
            if(!is_array($filters['facilities']) && strpos($filters['facilities'], '[') !== false){
                $filters['facilities'] = json_decode($filters['facilities']);
            }
            $enabledFacilities = array_intersect($enabledFacilities, $filters['facilities']);
        }
        $query->whereIn('tasks.facility_id', $enabledFacilities);

        if (Arr::has($filters, 'task_names') && !empty(Arr::get($filters, 'task_names'))) {
            $this->filterInField($query, $filters, 'task_names', 'tasks', 'name');
        }
        if (Arr::has($filters, 'workflows') && !empty(Arr::get($filters, 'workflows'))) {
            if (Arr::get($filters, 'workflows')[0] == null) {
                $query->whereNull('tasks.workflow_id');
            } else {
                $ids = Arr::get($filters, 'workflows');
                $workflowTempIds = DB::table('workflow_templates')->whereIn('id', $ids)->pluck('id');
                $workflowIds = DB::table('workflows')->whereIn('workflow_template_id', $workflowTempIds)->pluck('id');
                $query->where(function($q) use ($workflowIds, $ids){
                    $q->whereIn('tasks.workflow_id', $workflowIds);
                    if(in_array(null, $ids)){
                        $q->orWhereNull('tasks.workflow_id');
                    }
                });
            }
        }
        if (Arr::has($filters, 'resident') && !empty(Arr::get($filters, 'resident'))) {
            //Check and Extract resident id
            $resident_id = null;
            if (preg_match_all('/\b\d+\b/', $filters['resident'], $matches)) {
                $resident_id = $matches[0];
            }
            $value = Arr::get($filters, 'resident');
            $query->where(function ($resident) use ($value, $resident_id) {
                $resident->where('residents.first_name', 'like', "%{$value}%")
                    ->orWhere('residents.last_name', 'like', "%{$value}%")
                    ->orWhere('residents.resident_id', 'like', "%{$value}%");
                    if($resident_id){
                        $resident->orWhere('residents.resident_id', $resident_id);
                    }
            });
        }

        if (Arr::has($filters, 'detail') && !empty(Arr::get($filters, 'detail'))) {
            $value = Arr::get($filters, 'detail');
            $query->leftJoin('workflows', 'tasks.workflow_id', '=', 'workflows.id');
            $query->leftJoin('payers', 'balances.payer_id', '=', 'payers.id');
            $query->whereNull('workflows.deleted_at');
            $query->where(function ($detail) use ($value) {
                $detail->where('payers.desc', 'like', "%$value%")
                ->orWhere('workflows.description', 'like', "%$value%");
            });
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
        if (Arr::has($filters, 'description') && !empty(Arr::get($filters, 'description'))) {
            $value = Arr::get($filters, 'description');
            $query->where(function ($desc) use ($value) {
                $desc->where('tasks.description', 'like', "%$value%");
            });
        }
        if (Arr::has($filters, 'amount_filter')) {
            $this->amountFilter($query, $filters['amount_filter']);
        }

        if (Arr::has($filters, 'create_date_in') && $filters['create_date_in'] && count(Arr::get($filters, 'create_date_in')) > 0) {
            $value = DB::raw("STR_TO_DATE(tasks.created_at, '%Y-%m-%d')");
            $query->whereIn($value, Arr::get($filters, 'create_date_in'));
        }

        if (Arr::has($filters, 'medicaid_id') && !empty(Arr::get($filters, 'medicaid_id'))) {
            $query->where(function ($query) use ($filters) {
                $query->where('residents.medicaid_id', 'like', "%{$filters['medicaid_id']}%");
            });
        }

        if (Arr::has($filters, 'medicare_beneficiary_id') && !empty(Arr::get($filters, 'medicare_beneficiary_id'))) {
            $query->where(function ($query) use ($filters) {
                $query->where('residents.medicare_beneficiary_id', 'like', "%{$filters['medicare_beneficiary_id']}%");
            });
        }

        if (Arr::has($filters, 'medicare_beneficiary_id_in') && !empty(Arr::get($filters, 'medicare_beneficiary_id_in'))) {
            $this->filterDynamicField($query, $filters, 'medicare_beneficiary_id_in', 'residents', 'medicare_beneficiary_id');
        }
        if (Arr::has($filters, 'medicare_beneficiary_id_not_in') && !empty(Arr::get($filters, 'medicare_beneficiary_id_not_in'))) {
            $this->filterDynamicField($query, $filters, 'medicare_beneficiary_id_not_in', 'residents', 'medicare_beneficiary_id');
        }
        if (Arr::has($filters, 'medicaid_id_in') && !empty(Arr::get($filters, 'medicaid_id_in'))) {

            $this->filterDynamicField($query, $filters, 'medicaid_id_in', 'residents', 'medicaid_id');
        }
        if (Arr::has($filters, 'medicaid_id_not_in') && !empty(Arr::get($filters, 'medicaid_id_not_in'))) {
            $this->filterDynamicField($query, $filters, 'medicaid_id_not_in', 'residents', 'medicaid_id');
        }

        $this->taskDateFilter($query, 'discharged_date', $filters, 'residents.discharged_date');
        $this->taskDateFilter($query, 'admit_date', $filters, 'residents.admit');

        if (Arr::has($filters, 'discharged_date_in') && !empty(Arr::get($filters, 'discharged_date_in'))) {
            $dcDates = Arr::get($filters, 'discharged_date_in') ?? [];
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

        if (Arr::has($filters, 'admit_date_in') && !empty(Arr::get($filters, 'admit_date_in'))) {
            $admitDates = Arr::get($filters, 'admit_date_in') ?? [];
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

        $query->distinct();
        if($overdue){
            $query->where('tasks.due_date', '>=', Carbon::now()->toDateTimeString());
            $query->whereIn('tasks.status', $overdue);
            return $query->count();
        }else{
            $query->select('status', DB::raw('count(*) as count'));
            $query->groupBy('status');
            return $query->get();
        }
    }

    public function getCompanyId()
    {
        $company = Company::where('id', Auth::user()->company_id)->first();
        $companyId = $company->external_id;

        return $companyId;
    }

    private function prepareFilters($filters = []): array
    {
        $newData = [];
        if(empty($filters)){
            return $newData;
        }
        foreach ($filters as $filter => $value) {
            if ($filter === 'resident' || $filter === 'detail' || $filter === 'description' || $filter === 'association_in') {
                $newData[$filter] = $value;
            } else if ($filter === 'search') {
                $newData[$filter] = explode(' ', $value);
            } else {
                if (!empty($filter)) {
                    if (is_string($value)) {
                        $decodedValue = json_decode($value, true); // Try to decode the value as an array
                        if (json_last_error() === JSON_ERROR_NONE) {
                            $newData[$filter] = $decodedValue; // If successful, update the value
                        }
                    } else {
                        $newData[$filter] = $value;
                    }
                }
            }
        }
        return $newData;
    }

    private function amountFilter($query, $amountFilter = [])
    {
        $compare = [
            'greater_than' => '>',
            'less_than' => '<',
            'not_equal' => '!=',
            'equal' => '='
        ];
        foreach ($amountFilter as $amount_filter) {
            if ($amount_filter['column'] == "bucket_subTotal") {
                continue;
            }
            if (!$amount_filter['type']) {
                continue;
            }
            $column = "balances.{$amount_filter['column']}";
            $value_from = $amount_filter['value_from'] ?? null;
            $value_to = $amount_filter['value_to'] ?? null;
            if (!isset($value_from) && !isset($value_to)) {
                continue;
            }
            if (is_numeric($value_from)) {
                $value_from = $this->formatToTwoDecimals($value_from);
            } else {
                $value_from = null;
            }
            if (is_numeric($value_to)) {
                $value_to = $this->formatToTwoDecimals($value_to);
            } else {
                $value_to = null;
            }
            $column_floored = ($value_from !== null && strpos($value_from, '.') === false)
                ? DB::raw("FLOOR({$column})")
                : $column;

            switch($amount_filter['type']) {
                case 'greater_than':
                    case 'less_than':
                    $query->where($column, Arr::get($compare, $amount_filter['type'], '='), $value_from);
                    break;
                case 'not_equal':
                case 'equal':
                    $query->where($column_floored, Arr::get($compare, $amount_filter['type'], '='), $value_from);
                    break;
                case 'between':
                    $query->whereBetween($column, [$value_from, $value_from]);
                    break;
            }
        }
        return $query;
    }

    /**
     * @param array $filters
     * @param $filter_type
     * @param mixed $query
     * @return void
     */
    public function filterByAssociation(array $filters, mixed $query): void
    {
        if (Arr::has($filters, 'association_in') && !empty(Arr::get($filters, 'association_in'))) {
            $query->where(function ($cquery) use ($filters) {
                $associationFilters = json_decode(Arr::get($filters, 'association_in'));
                foreach ($associationFilters as $associationIn) {
                    $cquery->orWhere('tasks.association_label', $associationIn);
                }
            });
        }
    }

    private function getTaskCompanies($taskCompany = false) {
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

    private function getEnabledFacilities()
    {
        return DB::table('facilities')
            ->where('company_id', Auth::user()->company_id)
            ->where('enabled', Facility::FACILITY_ENABLED)
            ->pluck('id')
            ->toArray();
    }

    private function taskDateFilter(Builder $query, string $field, array $filters, $columnName = null): Builder
    {
        if (Arr::has($filters, $field)) {
            $dateData = $filters[$field];
            $dateForm = Carbon::parse($dateData['value_from'])->toDateString();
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
            switch ($dateData['type']) {
                case 'greater_than':
                    $query->whereDate($value, '>=', $dateForm);
                    break;
                case 'less_than':
                    $query->whereDate($value, '<=', $dateForm);
                    break;
                case 'between':
                    $dateTo = Carbon::parse($dateData['value_to'])->toDateString();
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
}
