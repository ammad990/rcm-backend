<?php

namespace App\Traits;

use App\Models\Balance;
use App\Models\UserPermission;
use App\ARP\Company\Services\CompanyService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;
use Auth;
use Illuminate\Support\Str;

trait  TableFilters
{
    /**
     * @param $filters
     * @return mixed
     */
    private function prepareFilters($filters)
    {
        foreach ($filters as $key => $value) {
            if (!in_array($key, ['page',
                'per_page',
                'statuses',
                'workflow_name',
                'payer_types',
                'workflows',
                'payer_type',
                'tasks',
                'facilities',
                'insurance_companies',
                'discharged_date_type',
                'assigned_me',
                'period',
                'roles',
                'resident',
                'name',
                'sorting_id',
                'attached_to',
                'report_id',
                'creator_id',
                'payers',
                'enabled',
                'active',
                'order_by',
                'buckets_colors',
                'category_name',
                'all',
                'custom_filter',
                'discharged_date_in',
                'discharge_date_in',
                'admit_date_in',
                'created_by_in',
                'create_date_in',
                'due_date_in',
                'task_in',
                'detail_in',
                'detail_not_in',
                'medicaid_id_in',
                'medicaid_id_not_in',
                'medicare_beneficiary_id_in',
                'medicare_beneficiary_id_not_in',
                'task_not_in',
                'owner_in',
                'association_in',
                'status_code',
                'bucket_color',
                'payer_name',
                'workflow_filter',
                'task_state'])) {
                $value = preg_replace("/[^A-Za-z0-9()-_$\/., ]/", '', trim(strip_tags($value)));
                $filters[$key] = explode(' ', $value);
            } elseif (in_array($key, ['payer_type'])) {
                $value = preg_replace("/[^A-Za-z0-9()-_$\/., ]/", '', trim(strip_tags($value)));
                $filters[$key] = $value;
            } elseif (in_array($key, ['resident', 'name'])) {
                $value = preg_replace("/[^a-zA-Z0-9\s]/", " ", trim(strip_tags($value)));
                $filters[$key] = array_filter(explode(' ', $value));
            }

        }
//        if(Arr::has($filters, 'statuses')){
//            foreach ($filters['statuses'] as $key => $value) {
//                $filters['statuses'][$key] = Task::getStatusIdByName($value);
//            }
//        }
        if (Arr::has($filters, 'tasks')) {
            foreach ($filters['tasks'] as $key => $task) {
                foreach ($task['statuses'] as $key2 => $status) {
//                    $filters['tasks'][$key]['statuses'][$key2] = Task::getStatusIdByName($status);
                    $filters['tasks'][$key]['statuses'][$key2] = $status;
                }
            }
        }
        if (!Arr::has($filters, 'per_page')) {
            $filters['per_page'] = env('DEFAULT_PER_PAGE');
        }

        if (Arr::has($filters, ['workflow_name', 'category_name'])) {
            $filters['workflow_name'] = trim(strip_tags($filters['workflow_name']));
        }

        return $filters;
    }

    private function filterByCompany($query, $companyId = false, $table = '')
    {
        !$table ?: $table = $table . '.';
        return $query->where($table . 'company_id', $companyId ? $companyId : Auth::user()->company_id);
    }

    private function filterByBalance($query, $filters)
    {
        return Arr::has($filters, 'balance_id') ?
            $query->where('balances.id', $filters['balance_id']) : $query;
    }

    /**
     * @param $query
     * @return mixed
     */
    private function filterByRole($query, $taskCompany = false, $facilityId = 'facilities.id')
    {
            $user = Auth::user();
            $userPermissionService = $this->initiateUserPermission();
            if ($taskCompany) {
                $companies = [$user->company_id, -1];
                $query->whereIn('tasks.company_id', $companies);
            } else {
                $query->where('residents.company_id', $user->company_id);
            }
            $permissions = $this->checkFacilityPermissions($user);
            if($permissions == UserPermission::FACILITY_TO_USER) {
                $facilityIds = $user->facilities()->get()->pluck('id')->toArray();
                $query->whereIn($facilityId, $facilityIds);
            }
            return $query;
    }

    /**
     * @param $query
     * @param $filters
     * @return mixed
     */
    private function filterSearchByResident($query, $filters)
    {
        if (Arr::has($filters, 'resident_id')) {
            $query->where('residents.id', $filters['resident_id']);
        } else if (Arr::has($filters, 'resident')) {
            foreach ($filters['resident'] as $value) {
//                $query->where( DB::raw("CONCAT(residents.first_name,' ', residents.last_name,' ', residents.resident_id)"), 'like', "%$value%");
                $query->where(function ($query) use ($value) {
                    $query->where("residents.first_name", 'like', "%$value%");
                    $query->orWhere("residents.last_name", 'like', "%$value%");
                    $query->orWhere("residents.resident_id", 'like', "%$value%");
                });
            }
        }
        return $query;
    }

    /**
     * @param $query
     * @param $filters
     * @return mixed
     */
    private function filterSearchByWorkflowDetail($query, $filters)
    {
        if (Arr::has($filters, 'detail')) {
            foreach ($filters['detail'] as $value) {
                $query->where(function ($query) use ($value) {
                    $query->where("workflows.description", 'like', "%$value%");
                });
            }
        }
        return $query;
    }

    /**
     * @param $query
     * @param $filters
     * @return mixed
     */
    private function filterByResidentDischargedDate($query, $filters)
    {
        return Arr::has($filters, 'discharged_date') ?
            $query->where('residents.discharged_date', $filters['discharged_date']) : $query;
    }

    /**
     * @param $query
     * @param $filters
     * @return mixed
     */
    private function filterByResidentBirthDate($query, $filters)
    {
        return Arr::has($filters, 'birth_date') ?
            $query->where('residents.birth_date', $filters['birth_date']) : $query;
    }

    /**
     * @param $query
     * @param $filters
     * @return mixed
     */
    private function filterByResidentDischargedDateExist($query, $filters)
    {
        if (Arr::has($filters, 'discharged_date_type')) {
            switch ($filters['discharged_date_type']) {
                case 'with_date':
                    $query->whereNotNull('residents.discharged_date');
                    break;
                case 'without_date':
                    $query->whereNull('residents.discharged_date');
                    break;
            }
        }
        return $query;
    }

    /**
     * @param $query
     * @param $filters
     * @param $filterName
     * @param $table
     * @param $column
     * @return mixed
     */
    private function searchByField($query, $filters, $filterName, $table, $column)
    {
        if (Arr::has($filters, $filterName)) {
            foreach ($filters[$filterName] as $value) {
                $query->where($table ? $table . '.' . $column : $column, 'like', "%$value%");
            }
        }
        return $query;
    }

    /**
     * @param $query
     * @param $filters
     * @param $filterName
     * @param $table
     * @param $column
     * @return mixed
     */
    private function searchByFullString($query, $filters, $filterName, $table, $column)
    {
        return Arr::has($filters, $filterName) ?
            $query->where($table ? $table . '.' . $column : $column, 'like', "%$filters[$filterName]%") : $query;
    }

    /**
     * @param $query
     * @param $filters
     * @return mixed
     */
    private function filterByWorkflowName($query, $filters)
    {
        return Arr::has($filters, 'workflow_name') ?
            $query->where('workflows.name', $filters['workflow_name']) : $query;

    }

    /**
     * @param $query
     * @param $filters
     * @return mixed
     */
    private function filterByWorkflowBalnce($query, $filters)
    {
        return Arr::has($filters, 'balance_id') ?
            $query->where('workflows.balance_id', $filters['balance_id']) : $query;
    }

    /**
     * @param $query
     * @param $filters
     * @return mixed
     */
    private function filterByTaskOwner($query, $filters)
    {
        if (Arr::has($filters, 'owner')) {
            foreach ($filters['owner'] as $value) {
                $query->where(DB::raw("CONCAT(owners.first_name,' ', owners.last_name)"), 'like', "%$value%");
            }
        }
        return $query;
    }

    private function filterByCreatedBy($query, $filters)
    {
        if (Arr::has($filters, 'createdby')) {
            $query->whereNull('tasks.task_template_id');
            foreach ($filters['createdby'] as $value) {
                $query->where(DB::raw("CONCAT(creators.first_name,' ', creators.last_name)"), 'like', "%$value%");
            }
        }
        return $query;
    }

    /**
     * @param $query
     * @param $filters
     * @param $filterName
     * @param $table
     * @param $column
     * @return mixed
     */
    private function filterByField($query, $filters, $filterName, $table, $column)
    {
        return Arr::has($filters, $filterName) ?
            $query->where($table ? $table . '.' . $column : $column, $filters[$filterName]) : $query;
    }

    /**
     * @param $query
     * @param $filters
     * @param $filterName
     * @param $table
     * @param $column
     * @return mixed
     */
    private function filterInField($query, $filters, $filterName, $table, $column)
    {
        return Arr::has($filters, $filterName) ?
            $query->whereIn($table ? $table . '.' . $column : $column, $filters[$filterName]) : $query;
    }
    /**
     * This method is used to filter where we have in and not in options
     * @param $query
     * @param $filters
     * @param $filterKeys
     * @param $table
     * @param $column
     * @return mixed
     */
    private function filterDynamicField($query, $filters, $filterKey, $table, $column)
        {
            if (Arr::has($filters, $filterKey) && !empty(Arr::get($filters, $filterKey))) {
                $values = Arr::get($filters, $filterKey);
                if (!is_array($values)) {
                    $values = json_decode($values, true);
                }
                if (count($values) === 0) {
                    return $query;
                }
                $hasNegativeOne = in_array("-1", $values);
                $values = array_filter($values, fn($val) => $val !== "-1" && $val !== '');
                if (Str::endsWith($filterKey, '_not_in')) {
                    return $query->where(function ($q) use ($table, $column, $values, $hasNegativeOne) {
                        if (!empty($values)) {
                            $q->whereNotIn($table . '.' . $column, $values);
                        }

                        if ($hasNegativeOne) {
                            $q->whereNotNull($table . '.' . $column);
                        }
                    });
                }
                return $query->where(function ($q) use ($table, $column, $values, $hasNegativeOne) {
                    if (!empty($values)) {
                        $q->whereIn($table . '.' . $column, $values);
                    }

                    if ($hasNegativeOne) {
                        $q->orWhereNull($table . '.' . $column);
                    }
                });
            }

            return $query;
        }


    /**
     * @param $query
     * @param $filters
     * @param $filterName
     * @param $table
     * @param $column
     * @return mixed
     */
    private function filterDateInFieldWithNull($query, $filters, $filterName, $table, $column)
    {
        if (Arr::has($filters, $filterName)) {
            $values = $filters[$filterName];

            $filteredDates = array_filter($values, fn($v) => $v !== 'null' && $v !== null);

            if (!empty($filteredDates)) {
                $filteredDates = array_map(fn($date) => Carbon::parse($date)->toDateString(), $filteredDates);
                $columnNameDate = 'DATE(' . ($table ? "`$table`.`$column`" : "`$column`") . ')';

                $query->where(function ($subQuery) use ($columnNameDate, $filteredDates, $values, $table, $column) {
                    $subQuery->where(function ($q) use ($columnNameDate, $filteredDates) {
                        foreach ($filteredDates as $date) {
                            $q->orWhereRaw("$columnNameDate = ?", [$date]);
                        }
                    });

                    if (in_array('null', $values, true) || in_array(null, $values, true)) {
                        $columnName = $table ? "$table.$column" : $column;
                        $subQuery->orWhereNull($columnName);
                    }
                });
            } elseif (in_array('null', $values, true) || in_array(null, $values, true)) {
                $columnName = $table ? "$table.$column" : $column;
                $query->whereNull($columnName);
            }
        }
        return $query;
    }


    /**
     * @param $query
     * @param $filters
     * @param $filterName
     * @param $table
     * @param $column
     * @return mixed
     */
    private function filterInFieldDateWithNull($query, $filters, $filterName, $table, $column)
    {
        if (Arr::has($filters, $filterName)) {
            $filteredArray = array_filter($filters[$filterName], function ($value) {
                return $value !== 'null';
            });

            if (count($filteredArray) > 0) {
                $query->where(function ($subQuery) use ($table, $column, $filteredArray, $filters, $filterName) {
                    $subQuery->whereIn(
                        DB::raw("DATE(" . ($table ? $table . '.' . $column : $column) . ")"),
                        $filteredArray
                    );

                    if (in_array('null', $filters[$filterName]) || in_array(null, $filters[$filterName])) {
                        $subQuery->orWhereNull($table ? $table . '.' . $column : $column);
                    }
                });
            } elseif (in_array('null', $filters[$filterName]) || in_array(null, $filters[$filterName])) {
                $query->whereNull($table ? $table . '.' . $column : $column);
            }
        }
        return $query;
    }

    /**
     * @param $query
     * @param $filters
     * @param $filterName
     * @return mixed
     */
    private function customOrderBy($query, $filters, $filterName)
    {
        if (Arr::has($filters, $filterName) && count($filters[$filterName])) {
            foreach ($filters[$filterName] as $item) {
                !Arr::has($item, 'column') ?: $query->orderBy($item['column'], $item['order'] ?? 'desc');
            }
        }
        return $query;
    }

    /**
     * @param $query
     * @param $filters
     * @param $filterName
     * @param $table
     * @param $column
     * @return mixed
     */
    private function customOrderByColumnValues($query, $filters, $filterName, $table, $column)
    {
        if (Arr::has($filters, $filterName) && count($filters[$filterName])) {
            $query->orderByRaw('FIELD(' . ($table ? $table . '.' . $column : $column) . ', ' . implode(',', $filters[$filterName]) . ')');
        }
        return $query;
    }

    /**
     * @param $query
     * @param $name
     * @param $condition
     * @return $query
     */
    public function excludeWorkflow($query, $name)
    {
        return $query->whereNotIn($name, ['-- Needs Workflow --']);
    }

    /**
     * @param $param
     * @return array|string|string[]|null
     */
    private function getAmountColumnFromParameter($param)
    {
        $columnPrefix = preg_replace('/(_greater_than|_between|_less_than|_equal|_not_equal).*$/i', '', $param);
        $columns = [
            'total', 'current', 'bucket_30', 'bucket_60', 'bucket_90', 'bucket_120', 'bucket_150',
            'bucket_180', 'bucket_210', 'bucket_240', 'bucket_270', 'bucket_300', 'bucket_330',
            'bucket_360', 'bucket_390', 'bucket_420', 'bucket_450', 'bucket_480', 'bucket_510',
            'bucket_540', 'bucket_570', 'bucket_600', 'bucket_630', 'bucket_660', 'bucket_690', 'bucket_subTotal'
        ];
        if (in_array($columnPrefix, $columns)) {
            return $columnPrefix;
        }
        return null;
    }

    private function residentDateFilter($query, $field, $filters, $columnName = null)
    {
        if (Arr::has($filters, $field)) {

            $dateData = explode(',', $filters[$field][0]);
            $dateForm = Carbon::parse($dateData[1])->toDateString();

            if ($columnName) {
                $field = $columnName;
            }

            $value = DB::raw("STR_TO_DATE(residents.$field, '%Y-%m-%d')");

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
    /**
     * @param $param
     * $equals param identifies whether its like or not like condition
     * @return QUERY
     */
    public function searchByFullText($query, $field, $value, $matches = 1) {
        $value = '"' . addslashes($value) . '"';
        if ($matches) {
            $query->whereRaw("MATCH($field) AGAINST(? IN BOOLEAN MODE)", [$value]);
        } else {
            $query->whereRaw("MATCH($field) AGAINST(? IN BOOLEAN MODE) = 0", [$value]);
        }
        return $query;
    }
    /**
     * @param $param
     * Search for Balance and Buckets
     * @return QUERY
     */
    public function searchBalanceFields($query, $value) {
        $is24Bucket = CompanyService::is24BucketCompany($this->getCompanyId());
        $bucketsList = $is24Bucket ? Balance::BUCKET24LIST : Balance::BUCKET12LIST;
        $bucketsList = array_merge($bucketsList, ['current', 'total']);
        $value = str_replace(",", "", $value);
        if (is_numeric($value)) {
            foreach ($bucketsList as $bucket) {
                $bucketName = is_string($bucket) ? 'balances.' . $bucket : 'balances.bucket_' . $bucket;
                $query->orWhere($bucketName, $value);
            }
        }
        return $query;
    }
    /**
     * @param $filters
     * @param $query
     * Search for Residents
     * @return QUERY
     */
    public function filterByResident($filters, $query)
    {
        if (Arr::has($filters, 'resident') && !empty(Arr::get($filters, 'resident'))) {

            $resident_id = null;
            $value = Arr::get($filters, 'resident');
            $value = preg_replace("/[^a-zA-Z0-9\s]/", " ", trim(strip_tags($value)));
            $value = array_filter(explode(' ', $value));
            foreach ($value as $value) {
                $query->where(function ($query) use ($value) {
                    $query->where("residents.first_name", 'like', "%$value%");
                    $query->orWhere("residents.last_name", 'like', "%$value%");
                    $query->orWhere("residents.resident_id", 'like', "%$value%");
                });
            }
            return $query;
        }
    }
    /**
     * @param $value
     * @return Two fractions decimal
     */
    function formatToTwoDecimals($value) {
        if (preg_match('/^\d+(\.\d{2})$/', $value)) {
            return $value;
        }
        return number_format((float)$value, 2, '.', '');
    }
    public function initiateUserPermission() {
        return app('App\ARP\User\Services\UserPermissionService');
    }
    public function checkFacilityPermissions($user) {
        $userPermissionService = $this->initiateUserPermission();
        return $userPermissionService->getAllowedPermissionKey(UserPermission::getFacilityKeys(), $user->id, $user->permissions);
    }
}
