<?php

namespace App\Http\Controllers\API\Filters;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;

class WorkflowFilterController extends Controller
{
    public function __invoke(Request $request, $filter_type)
    {
        $filters = $this->prepareFilters($request->all());

        // Building the query for fetching all unique due dates related to workflows
        $query = DB::table('tasks')
            ->select([
                DB::raw('DISTINCT(tasks.due_date) as workflow_due_date')
            ])
            ->leftJoin('workflows', 'tasks.workflow_id', '=', 'workflows.id')
            ->leftJoin('workflow_templates', 'workflows.workflow_template_id', '=', 'workflow_templates.id')
            ->leftJoin('residents', 'workflows.resident_id', '=', 'residents.id')
            ->leftJoin('facilities', 'residents.facility_id', '=', 'facilities.id')
            ->leftJoin('companies', 'workflows.company_id', '=', 'companies.id')
            ->leftJoin('staff', 'workflows.staff_id', '=', 'staff.id')
            ->leftJoin('balances', 'workflows.balance_id', '=', 'balances.id')
            ->leftJoin('payers', 'balances.payer_id', '=', 'payers.id')
            ->leftJoin('payer_types', 'payers.type_id', '=', 'payer_types.id')
            ->whereNull('workflows.deleted_at')
            ->whereNull('tasks.deleted_at')
            ->where('facilities.enabled', 1);

        if ($request->has('workflow_id') && !empty($request->workflow_id)) {
            $query->where('workflow_templates.id', $request->workflow_id);
        }
            
        // Apply due date filter if it exists
        if (Arr::has($filters, 'due_date') && !empty(Arr::get($filters, 'due_date'))) {
            $this->workflowDateFilter($query, 'due_date', $filters, 'tasks.due_date');
        }

        // If specific due dates are passed, filter based on them
        if (Arr::has($filters, 'due_date_in') && !empty(Arr::get($filters, 'due_date_in'))) {
            $this->filterInField($query, $filters, 'due_date_in', 'tasks', 'due_date');
        }

        // Return all unique due dates
        switch ($filter_type) {
            case 'due_date':
                return collect(
                    $query->pluck('workflow_due_date')->map(function ($dateTime) {
                        return Carbon::parse($dateTime)->toDateString();
                    })->unique()->values()
                );
        }
    }

    private function prepareFilters($filters = []): array
    {
        $newData = [];
        foreach ($filters as $item) {
            $filter = Arr::get($item, 'filter');
            $value = Arr::get($item, 'value');

            if ($filter === 'due_date') {
                $newData[$filter] = $value;
            } else {
                if (!empty($filter)) {
                    if (is_string($value)) {
                        $decodedValue = json_decode($value, true);
                        if (json_last_error() === JSON_ERROR_NONE) {
                            $newData[$filter] = $decodedValue;
                        }
                    } else {
                        $newData[$filter] = $value;
                    }
                }
            }
        }
        return $newData;
    }

    private function workflowDateFilter($query, $field, $filters, $columnName = null)
    {
        if (Arr::has($filters, $field)) {
            $filter = Arr::get($filters, $field);
            $dateFrom = Carbon::parse($filter['value_from'])->toDateString();

            if ($columnName) {
                $field = $columnName;
            }
            $value = DB::raw("STR_TO_DATE($field, '%Y-%m-%d')");

            switch ($filter['type']) {
                case 'greater_than':
                    $query->whereDate($value, '>=', $dateFrom);
                    break;
                case 'less_than':
                    $query->whereDate($value, '<=', $dateFrom);
                    break;
                case 'between':
                    if (isset($filter['value_to'])) {
                        $dateTo = Carbon::parse($filter['value_to'])->toDateString();
                        $query->whereBetween($value, [$dateFrom, $dateTo]);
                    }
                    break;
            }
        }
        return $query;
    }

    private function filterInField($query, $filters, $filterKey, $table, $column)
    {
        if (Arr::has($filters, $filterKey) && !empty(Arr::get($filters, $filterKey))) {
            $query->whereIn("$table.$column", Arr::get($filters, $filterKey));
        }
    }
}