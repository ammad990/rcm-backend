<?php

namespace App\Http\Controllers\API\Filters;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\Facility;
use App\Models\TaskStatuses;
use App\Models\WorkflowTemplate;
use App\Models\UserPermission;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Traits\TableFilters;
use Illuminate\Support\Arr;

class InboxFilterController extends Controller
{
    use TableFilters;

    public function __invoke(Request $request, $filter_type)
    {
        $user = Auth::user();
        $filters = $this->prepareFilters($request->all());
        $query = DB::table('tasks')
            ->leftJoin('users as owners', 'tasks.owner_id', '=', 'owners.id')
            ->leftJoin('users as creators', 'tasks.user_id', '=', 'creators.id')
            ->leftJoin('workflows', 'tasks.workflow_id', '=', 'workflows.id')
            ->leftJoin('residents', 'tasks.resident_id', '=', 'residents.id')
            ->leftJoin('resident_info', 'residents.id', 'resident_info.resident_id')
            ->leftJoin('facilities', 'tasks.facility_id', '=', 'facilities.id')
            ->leftJoin('balances', 'tasks.balance_id', '=', 'balances.id')
            ->leftJoin('balance_badges', 'balances.id', '=', 'balance_badges.balance_id')
            ->leftJoin('payers', 'balances.payer_id', '=', 'payers.id')
            ->leftJoin('task_statuses', 'tasks.status', '=', 'task_statuses.code');
        $enabledFacilities = $this->getEnabledFacilities();
        $permissions = $this->checkFacilityPermissions($user);
        if($permissions == UserPermission::FACILITY_TO_USER) {
            $userEnabledFacilities = Auth::user()->facilities()->get()->pluck('id')->toArray();
            $enabledFacilities = array_intersect($enabledFacilities, $userEnabledFacilities);
            $companies = App('App\ARP\Task\Repositories\TaskRepository')->getTaskCompanies(true);
            $query->whereIn('tasks.company_id', $companies);
        } else {
            $this->filterByRole($query, true);
        }
        $query->whereNull('workflows.deleted_at');
        $query->whereNull('tasks.deleted_at');
        $query->where('tasks.state', Task::STATE_ACTIVE);
        $enabledFacilities[] = -1;
        $query->whereIn('tasks.facility_id', $enabledFacilities);
        if (Arr::has($filters, 'facilities') && !empty(Arr::get($filters, 'facilities')) && $filter_type != 'facilities') {
            $this->filterInField($query, $filters, 'facilities', 'facilities', 'id');
        }
        if (Arr::has($filters, 'created_by_in') && !empty(Arr::get($filters, 'created_by_in')) && $filter_type != 'created_by') {
            $this->filterInField($query, $filters, 'created_by_in', 'creators', 'id');
        }
        if (Arr::has($filters, 'owner_in') && !empty(Arr::get($filters, 'owner_in')) && $filter_type != 'owners') {
            $this->filterInField($query, $filters, 'owner_in', 'owners', 'id');
        }
        if (Arr::has($filters, 'task_in') && !empty(Arr::get($filters, 'task_in')) && $filter_type != 'task_names') {
            $this->filterInField($query, $filters, 'task_in', 'tasks', 'name');
        }
        if (Arr::has($filters, 'due_date_in') && !empty(Arr::get($filters, 'due_date_in')) && $filter_type != 'due_date') {
            $this->filterInField($query, $filters, 'due_date_in', 'tasks', 'due_date');
        }
        $this->filterByAssociation($filters, $filter_type, $query);

        if (Arr::has($filters, 'due_date') && !empty(Arr::get($filters, 'due_date')) && $filter_type != 'due_date') {
            $this->residentDateFilter($query, 'tasks.due_date', $filters, 'due_date');
        }
        if (Arr::has($filters, 'create_date') && !empty(Arr::get($filters, 'create_date'))) {
            $this->residentDateFilter($query, 'tasks.create_date', $filters, 'created_at');
        }
        if (Arr::has($filters, 'status_code') && !empty(Arr::get($filters, 'status_code')) && $filter_type != 'statuses-filter') {
            $this->filterInField($query, $filters, 'status_code', 'task_statuses', 'code');
        }
        if (Arr::has($filters, 'resident_id') && !empty(Arr::get($filters, 'resident_id'))) {

            //$this->filterInField($query, $filters, 'resident_id', 'residents', 'id');
        }
        if (Arr::has($filters, 'task_names') && !empty(Arr::get($filters, 'task_names')) && $filter_type != 'task_names') {
            $this->filterInField($query, $filters, 'task_names', 'tasks', 'name');
        }
        if (Arr::has($filters, 'workflow') && !empty(Arr::get($filters, 'workflow')) && $filter_type != 'workflows-filter') {
            if (Arr::get($filters, 'workflow')[0] == "") {
                $query->whereNull('tasks.workflow_id');
            } else {
                $this->filterInField($query, $filters, 'workflow', 'workflows', 'workflow_template_id');
            }
        }
        if (Arr::has($filters, 'detail') && !empty(Arr::get($filters, 'detail')) && $filter_type != 'detail-filter') {
            if (Arr::get($filters, 'detail')[0] == "") {
                $query->whereNull('workflows.description');
            } else {
                $this->filterInField($query, $filters, 'detail', 'workflows', 'description');
            }
        }
        // Filter for medicaid_id_in
        if (Arr::has($filters, 'medicaid_id_in') && !empty(Arr::get($filters, 'medicaid_id_in')) && $filter_type != 'medicaid-id-filter') {
            $this->filterDynamicField($query, $filters, 'medicaid_id_in', 'residents', 'medicaid_id');
        }
        // Filter for medicaid_id_not_in
        if (Arr::has($filters, 'medicaid_id_not_in') && !empty(Arr::get($filters, 'medicaid_id_not_in')) && $filter_type != 'medicaid-id-filter') {
            $this->filterDynamicField($query, $filters, 'medicaid_id_not_in', 'residents', 'medicaid_id');
        }

        // Filter for medicare_beneficiary_id_in
        if (Arr::has($filters, 'medicare_beneficiary_id_in') && !empty(Arr::get($filters, 'medicare_beneficiary_id_in')) && $filter_type != 'mbi-filter') {
            $this->filterDynamicField($query, $filters, 'medicare_beneficiary_id_in', 'residents', 'medicare_beneficiary_id');
        }
        // Filter for medicare_beneficiary_id_not_in
        if (Arr::has($filters, 'medicare_beneficiary_id_not_in') && !empty(Arr::get($filters, 'medicare_beneficiary_id_not_in')) && $filter_type != 'mbi-filter') {
            $this->filterDynamicField($query, $filters, 'medicare_beneficiary_id_not_in', 'residents', 'medicare_beneficiary_id');
        }
        if (Arr::has($filters, 'resident') && !empty(Arr::get($filters, 'resident'))) {
            $query = $this->filterByResident($filters, $query);
        }
        if (Arr::has($filters, 'discharged_date') && !empty(Arr::get($filters, 'discharge-dates')) && $filter_type != 'discharge-dates') {
            $this->residentDateFilter($query, 'residents.discharged_date', $filters, 'discharged_date');
        }
        if (Arr::has($filters, 'discharged_date_in') && !empty(Arr::get($filters, 'discharged_date_in')) && $filter_type != 'discharge-dates') {
            $dcDates = Arr::get($filters, 'discharged_date_in');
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

        if (Arr::has($filters, 'admit_date') && !empty(Arr::get($filters, 'admit_date')) && $filter_type != 'admit-dates') {
            $this->residentDateFilter($query, 'residents.admit_date', $filters, 'admit');
        }
        if (Arr::has($filters, 'admit_date_in') && !empty(Arr::get($filters, 'admit_date_in')) && $filter_type != 'admit-dates')  {
            $admitDates = Arr::get($filters, 'admit_date_in');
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

        if ($request->is_resident_page && !Arr::has($filters, 'resident') && Arr::has($filters, 'resident_id')) {
            $resident_id = Arr::get($filters, 'resident_id');
            if ($resident_id) {
                $query->where('tasks.resident_id', $resident_id);
            }
        }
        if (Arr::has($filters, 'description') && !empty(Arr::get($filters, 'description'))) {
            $value = Arr::get($filters, 'description');
            $query->where(function ($desc) use ($value) {
                $desc->where('tasks.description', 'like', "%{$value}%");
            });
        }
        if (Arr::has($filters, 'amount_filter')) {
            $this->amountFilter($query, $filters['amount_filter']);
        }
        if (Arr::has($filters, 'create_date_in') && $filters['create_date_in'] && count(Arr::get($filters, 'create_date_in')) > 0 && $filter_type != 'created_date') {
            $value = DB::raw("STR_TO_DATE(tasks.created_at, '%Y-%m-%d')");
            $query->whereIn($value, Arr::get($filters, 'create_date_in'));
        }
        switch ($filter_type) {
            case 'facilities':
                return collect($query->select(['facilities.id as id', 'facilities.name as name'])
                    ->orderBy('facilities.name')->groupBy('facilities.name')->get())
                    ->values()->map(function ($item) {
                        return [
                            'id' => $item->id ?? -1,
                            'code' => $item->id ?? -1,
                            'name' => $item->name ?? 'blank',
                            'toShow' => $item->name ?? '(blank)',
                        ];
                    });

            case 'created_date':
                return collect(
                    $query->pluck('tasks.created_at as date')->map(function ($dateTime) {
                        return Carbon::parse($dateTime)->toDateString();
                    })->unique()->values());
            case 'due_date':
                return collect(
                    $query->pluck('tasks.due_date as date')->map(function ($dateTime) {
                        return Carbon::parse($dateTime)->toDateString();
                    })->unique()->values());
            case 'created_by':
                return collect($query->select(['creators.id as id', DB::raw("CONCAT(creators.first_name, ' ', creators.last_name) AS name")])
                    ->orderBy('creators.first_name')->groupBy('creators.id')->get())
                    ->values()->map(function ($item) {
                        return [
                            'id' => $item->id,
                            'code' => $item->id,
                            'name' => $item->name,
                            'toShow' => $item->name,
                        ];
                    });
            case 'association':
                return $this->getAssociation($query);
            case 'task_names':
                return collect($query->select(['tasks.name as name',])
                    ->orderBy('tasks.name')->groupBy('tasks.name')->get())
                    ->values()->map(function ($item) {
                        return $item->name;
                    });
            case 'owners':
                return collect($query->select(['owners.id as id', DB::raw("CONCAT(owners.first_name, ' ', owners.last_name) AS name")])
                    ->orderBy('name')->groupBy('owners.id')->get())
                    ->values()->map(function ($item) {
                        return [
                            'id' => $item->id,
                            'code' => $item->id,
                            'name' => $item->name,
                            'toShow' => $item->name,
                        ];
                    });
            case 'statuses-filter':
                return App('App\ARP\Task\Services\TaskStatusesService')->getStatuses(['enabled' => true])->map(function ($item) {
                    return [
                        'code' => $item->status->code ?? '',
                        'color' => $item->status->color ?? '',
                        'description' => $item->status->description ?? '',
                        'enabled' => 1,
                        'name' => $item->status->name ?? ''
                    ];
                });
            case 'admit-dates':
                $admit = collect(
                        $query->pluck('residents.admit as date')->map(function ($dateTime) {
                        return Carbon::parse($dateTime)->toDateString();
                    })->unique()->values());
                $admit->push(null);
                return $admit;
            case 'discharge-dates':
                $dischargedDates = collect(
                    $query->pluck('residents.discharged_date as date')->map(function ($dateTime) {
                    return Carbon::parse($dateTime)->toDateString();
                })->unique()->values());
                $dischargedDates->push(null);
                return $dischargedDates;
            case 'workflows-filter':
                return collect($query->select(['workflows.id as id', 'workflows.name as name', 'workflows.workflow_template_id as template_id'])
                    ->orderBy('name')->groupBy('workflows.workflow_template_id')->get())
                    ->values()->map(function ($item) {
                        if (!$item->id) {
                            return [
                                'id' => '',
                                'code' => $item->id,
                                'name' => 'No Workflow',
                                'toShow' => 'No Workflow',
                                'associated' => ''
                            ];
                        }
                        $template = WorkflowTemplate::where('id', $item->template_id)->first();
                        if (!$template) {
                            return [
                                'id' => '',
                                'code' => $item->id,
                                'name' => 'No Workflow',
                                'toShow' => 'No Workflow',
                                'associated' => ''
                            ];
                        }
                        return [
                            'id' => $template->id,
                            'code' => $template->id,
                            'name' => $template->name,
                            'toShow' => $template->name,
                            'associated' => $template->attached_to
                        ];
                    });
                case 'detail-filter':
                $results = collect(
                    $query->select([
                            'workflows.id as id',
                            'workflows.description as detail',
                            'workflows.workflow_template_id as template_id',
                        ])
                        ->orderBy('workflows.description')
                        ->get()
                );
                $unique = $results->unique(function ($item) {
                    return trim($this->cleanHTML($item->detail));
                });
                return $unique->values()->map(function ($item) {
                    return
                        [
                            'id' => $item->detail == '' ? 0 : $item->id,
                            'code' => $item->detail == '' ? 0 : $item->id,
                            'name' => $item->detail == '' ? '(blank)' : $item->detail,
                            'toShow' => $item->detail == '' ? '(blank)' : $this->cleanHTML($item->detail)
                        ];
                });

                case 'medicaid-id-filter':
                return collect($query->select(['residents.id as id', 'residents.medicaid_id as medicaid_id'])
                    ->orderBy('residents.medicaid_id')->groupBy('residents.medicaid_id')->groupBy('residents.medicaid_id')->get())
                    ->values()->map(function ($item) {
                        return [
                            'id' => $item->medicaid_id ?? -1,
                            'code' => $item->medicaid_id ?? -1,
                            'name' => $item->medicaid_id ?? 'blank',
                            'toShow' => $item->medicaid_id ?? '(blank)',
                        ];
                    });
                case 'mbi-filter':
                return collect($query->select(['residents.id as id', 'residents.medicare_beneficiary_id as medicare_beneficiary_id'])
                    ->orderBy('residents.medicare_beneficiary_id')->groupBy('residents.medicare_beneficiary_id')->groupBy('residents.medicare_beneficiary_id')->get())
                    ->values()->map(function ($item) {
                        return [
                            'id' => $item->medicare_beneficiary_id ?? -1,
                            'code' => $item->medicare_beneficiary_id ?? -1,
                            'name' => $item->medicare_beneficiary_id ?? 'blank',
                            'toShow' => $item->medicare_beneficiary_id ?? '(blank)',
                        ];
                    });
        }
    }
    private function prepareFilters($filters = []): array
    {
        $newData = [];
        foreach ($filters as $item) {
            $filter = Arr::get($item, 'filter');
            $value = Arr::get($item, 'value');

            if ($filter === 'resident' || $filter === 'description' || $filter === 'association_in') {
                $newData[$filter] = $value;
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
        if (!$amountFilter) {
            return;
        }
        $compare = [
            'greater_than' => '>',
            'less_than' => '<',
            'not_equal' => '!=',
            'equal' => '='
        ];
        foreach ($amountFilter as $amount_filter) {
            if (!$amount_filter['type']) {
                continue;
            }
            $column = "balances.{$amount_filter['column']}";
            $value_from = $amount_filter['value_from'] ?? null;
            $value_to = $amount_filter['value_to'] ?? null;

            if (empty($value_from) && empty($value_to)) {
                continue;
            }

            $column_floored = ($value_from !== null && strpos($value_from, '.') === false)
                ? DB::raw("FLOOR({$column})")
                : $column;
            if (Arr::has($compare, $amount_filter['type'])) {
                $query->where($column, Arr::get($compare, $amount_filter['type'], '='), $column_floored);
            } elseif ($amount_filter['type'] == 'between') {
                $query->whereBetween($column, [$amount_filter['value_from'], $amount_filter['value_to']]);
            }
        }
        return $query;
    }

    private function residentDateFilter($query, $field, $filters, $columnName = null)
    {
        if (Arr::has($filters, $field)) {

            $filter = Arr::get($filters, $field);
            $dateForm = Carbon::parse($filter['value_from'])->toDateString();
            if ($columnName) {
                $field = $columnName;
            }
            $value = DB::raw("STR_TO_DATE($field, '%Y-%m-%d')");
            switch ($filter['type']) {
                case 'greater_than':
                    $query->whereDate($value, '>=', $dateForm);
                    break;
                case 'less_than':
                    $query->whereDate($value, '<=', $dateForm);
                case 'between':
                    if (isset($filter['value_to'])) {
                        $dateTo = Carbon::parse($filter['value_to'])->toDateString();
                        $query->whereBetween($value, [$dateForm, $dateTo]);
                    }
                    break;
            }
        }
        return $query;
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
     * @param array $filters
     * @param $filter_type
     * @param mixed $query
     * @return void
     */
    public function filterByAssociation(array $filters, $filter_type, mixed $query): void
    {
        if (Arr::has($filters, 'association_in') && !empty(Arr::get($filters, 'association_in')) && $filter_type != 'association') {
            $query->where(function ($cquery) use ($filters) {
                $associationFilters = json_decode(Arr::get($filters, 'association_in'));
                foreach ($associationFilters as $associationIn) {
                    $cquery->orWhere('tasks.association_label', $associationIn);
                }
            });
        }
    }

    /**
     * @param mixed $query
     * @return \Illuminate\Support\Collection
     */
    public function getAssociation(mixed $query)
    {
        return collect($query->select(['tasks.association_label'])
            ->whereNotNull('tasks.association_label')
            ->orderBy('tasks.association_label')->get())
            ->values()->map(function ($item) {
                $label = $item->association_label == 'Resident' ? 'Patient' : $item->association_label;
                return [
                    'id' => $item->association_label,
                    'code' => $item->association_label,
                    'name' => $label,
                    'toShow' => $label
                ];
            })->unique()->values();
    }
    /**
     * @param HTML
     * @return Text
     */
    public function cleanHTML($text) {
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5);
        $text = strip_tags($text);
        return $text;

    }

}
