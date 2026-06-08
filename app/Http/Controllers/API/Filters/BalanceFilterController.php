<?php

namespace App\Http\Controllers\API\Filters;

use App\Http\Controllers\Controller;
use Illuminate\Support\Arr;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Helpers\ARPCache;
use App\Traits\TableFilters;
use App\Traits\CustomFilterArAging;

class BalanceFilterController extends Controller
{
    use TableFilters, CustomFilterArAging;

    public function __invoke(Request $request, $filter_type)
    {

        $user = Auth::user();
        $companyId = $user->company_id;

        $filters = $this->prepareFilters($request->all());
        $query = DB::table('balances')
            ->join('residents', 'balances.resident_id', '=', 'residents.id')
            ->join('balance_badges', 'balances.id', '=', 'balance_badges.balance_id')
            ->leftJoin('insurance_companies', 'balances.insurance_company_id', '=', 'insurance_companies.id')
            ->leftJoin('resident_info', 'residents.id', 'resident_info.resident_id')
            ->leftJoin('facilities', 'residents.facility_id', '=', 'facilities.id')
            ->leftJoin('payers', 'balances.payer_id', '=', 'payers.id')
            ->leftJoin('payer_types', 'payers.type_id', '=', 'payer_types.id')
            ->leftJoin('bucket_details', 'balances.id', '=', 'bucket_details.balance_id');
        if ((!Arr::has($filters, 'all_facilities')) ||
            ((Arr::has($filters, 'all_facilities')) && (!$filters['all_facilities'][0]))) {
            $query->where('facilities.enabled', '=', 1); // only show enabled facilities
        }
        $query->whereNull('balances.deleted_at');
        $this->filterByRole($query);

        if (Arr::has($filters, 'payer_type') && count($filters['payer_type']) > 0 && $filter_type != 'payer_types') {
            $this->filterInField($query, $filters, 'payer_type', 'payer_types', 'id');
        }
        if (Arr::has($filters, 'payer_desc') && count($filters['payer_desc']) > 0 && $filter_type != 'payers') {
            $this->filterInField($query, $filters, 'payer_desc', 'payers', 'id');
        }

        if (Arr::has($filters, 'insurance_companies') && count($filters['insurance_companies']) > 0 && $filter_type != 'insurance') {
            $has_insurance_company = Arr::first((array)$filters['insurance_companies'], function ($value, $key) {
                return $value == 'has_insurance_company';
            });
            if (!$has_insurance_company) {
                $query->where(function ($query) use ($filters) {
                    $query->whereIn('balances.insurance_company_id', array_filter($filters['insurance_companies'], function ($value) {
                        return $value !== 'null';
                    }));

                    if (in_array(null, $filters['insurance_companies'])) {
                        $query->orWhereNull('balances.insurance_company_id');
                    }
                });
            }
        }

        if (Arr::has($filters, 'facilities') && count($filters['facilities']) > 0) {
            $this->filterInField($query, $filters, 'facilities', 'facilities', 'id');
        }

        if (Arr::has($filters, 'amount_filter')) {
            $this->amountFilter($query, $filters['amount_filter']);
        }

        if (Arr::has($filters, 'buckets_colors_v2')) {
            $fillBucketsBalanceIds = [];
            $bucketsNamesNotFill = [];

            foreach (Arr::get($filters, 'buckets_colors_v2') as $bucketColor) {
                if ($bucketColor['color'] && $bucketColor['color'] != '#ffffff') {
                    $includeBalanceIds = DB::table('bucket_details')
                        ->select('bucket_details.balance_id')
                        ->from('bucket_details')
                        ->join('balances', 'bucket_details.balance_id', '=', 'balances.id')
                        ->where('balances.company_id', $companyId)
                        ->where('bucket_details.bucket_name_current', $bucketColor['column'])
                        ->whereNotNull('bucket_details.color')
                        ->where('bucket_details.color', $bucketColor['color']);
                    $includeBalanceIds = $includeBalanceIds->pluck('balance_id')->toArray();
                    empty($includeBalanceIds) ?: (
                    $fillBucketsBalanceIds = empty($fillBucketsBalanceIds) ?
                        $includeBalanceIds : array_intersect($fillBucketsBalanceIds, $includeBalanceIds));
                } else if (!empty($bucketColor['color'])) {
                    $bucketsNamesNotFill[] = $bucketColor['column'];
                }
            }

            $fillBucketsBalanceIds = array_unique($fillBucketsBalanceIds);
            empty($fillBucketsBalanceIds) ?: $query->whereIn('balances.id', $fillBucketsBalanceIds);
            if (!empty($bucketsNamesNotFill)) {
                $excludeBalanceIds = DB::table('bucket_details')
                    ->select('bucket_details.balance_id')
                    ->from('bucket_details')
                    ->join('balances', 'bucket_details.balance_id', '=', 'balances.id')
                    ->where('balances.company_id', $companyId)
                    ->whereIn('bucket_details.bucket_name_current', $bucketsNamesNotFill)
                    ->whereNotNull('bucket_details.color')
                    ->where('bucket_details.color', '!=', '#ffffff');
                $bucketsNotFill = $excludeBalanceIds->pluck('balance_id');
                !$bucketsNotFill->count() ?: $query->whereNotIn('balances.id', $bucketsNotFill);
            }
        }
        if (Arr::has($filters, 'buckets_colors')) {
            $fillBucketsBalanceIds = [];
            $bucketsNamesNotFill = [];
            $column = $filters['buckets_colors'][0];
            $value = $filters['buckets_colors'][1];
            logger($filters);

            if ($value != '#ffffff') {
                $includeBalanceIds = DB::table('bucket_details')
                    ->select('bucket_details.balance_id')
                    ->from('bucket_details')
                    ->join('balances', 'bucket_details.balance_id', '=', 'balances.id')
                    ->where('balances.company_id', $companyId)
                    ->where('bucket_details.bucket_name_current', $column)
                    ->whereNotNull('bucket_details.color')
                    ->where('bucket_details.color', $value);
                $includeBalanceIds = $includeBalanceIds->pluck('balance_id')->toArray();

                empty($includeBalanceIds) ?: (
                $fillBucketsBalanceIds = empty($fillBucketsBalanceIds) ?
                    $includeBalanceIds : array_intersect($fillBucketsBalanceIds, $includeBalanceIds));
            } else if (!empty($bucketColor['color'])) {
                    $bucketsNamesNotFill[] = $bucketColor['column'];
            }


            $fillBucketsBalanceIds = array_unique($fillBucketsBalanceIds);
            empty($fillBucketsBalanceIds) ?: $query->whereIn('balances.id', $fillBucketsBalanceIds);
            if (!empty($bucketsNamesNotFill)) {
                $excludeBalanceIds = DB::table('bucket_details')
                    ->select('bucket_details.balance_id')
                    ->from('bucket_details')
                    ->join('balances', 'bucket_details.balance_id', '=', 'balances.id')
                    ->where('balances.company_id', $companyId)
                    ->whereIn('bucket_details.bucket_name_current', $bucketsNamesNotFill)
                    ->whereNotNull('bucket_details.color')
                    ->where('bucket_details.color', '!=', '#ffffff');
                $bucketsNotFill = $excludeBalanceIds->pluck('balance_id');
                !$bucketsNotFill->count() ?: $query->whereNotIn('balances.id', $bucketsNotFill);
            }

        }
        if (Arr::has($filters, 'workflow_filter') && is_array($filters['workflow_filter']) && !empty($filters['workflow_filter'])) {
            foreach ($filters['workflow_filter'] as $key => $workflow) {
                $column = $workflow['column'];
                $wId = $workflow['value'];
                if(!$wId) {
                    continue;
                }
                if($column =='total') {
                    $wfQuery = $this->buildBalanceWorkflowCondition($column, $wId);
                }else {
                    $wfQuery = $this->buildBucketWorkflowCondition($column, $wId);
                }
                $query->whereRaw($wfQuery);
            }
        }

        if (Arr::has($filters, 'discharge_date') && !empty(Arr::get($filters, 'discharge_date'))) {
            $this->residentDateFilter($query, 'discharge_date', $filters, 'discharged_date');
        }

        if (Arr::has($filters, 'admit_date') && !empty(Arr::get($filters, 'admit_date'))) {
            $this->residentDateFilter($query, 'admit_date', $filters, 'admit');
        }

        if (Arr::has($filters, 'admit_date_in') && !empty(Arr::get($filters, 'admit_date_in'))) {
            $this->filterDateInFieldWithNull($query, $filters, 'admit_date_in', 'residents', 'admit');
        }
        if (Arr::has($filters, 'discharge_date_in') && !empty(Arr::get($filters, 'discharge_date_in'))) {
            $this->filterDateInFieldWithNull($query, $filters, 'discharge_date_in', 'residents', 'discharged_date');
        }

        if (Arr::has($filters, 'resident') && !empty(Arr::get($filters, 'resident'))) {
            $query = $this->filterByResident($filters, $query);
        }

        if (Arr::has($filters, 'facility') && !empty(Arr::get($filters, 'facility'))) {
            $this->filterInField($query, $filters, 'facility', 'facilities', 'id');
        }

        $this->filterByCompany($query, false, 'payers');
        $query->distinct('balances.id');

        switch ($filter_type) {
            case 'insurance':
                $rootCacheKey = "BALANCE_FILTERS_INSURANCE_{$companyId}";
                $paramsKey = serialize([
                    ...$filters,
                    "user_id" => $user->id
                ]);

                if (ARPCache::hexists($rootCacheKey, $paramsKey)) {
                    return unserialize(ARPCache::hget($rootCacheKey, $paramsKey));
                }
                $response = collect($query->select(['insurance_companies.id as id', 'insurance_companies.name as name'])->orderBy('insurance_companies.name')->get())
                    ->unique('id')->values()->map(function ($item) {
                        return [
                            'id' => $item->id,
                            'name' => $item->name ?? '(blank)',
                            'code' => $item->id,
                            'toShow' => $item->name ?? '(blank)',
                        ];
                    });

                ARPCache::hset($rootCacheKey, $paramsKey, serialize($response));
                return $response;

            case 'payers':
                $rootCacheKey = "BALANCE_FILTERS_PAYERS_{$companyId}";
                $paramsKey = serialize([
                    ...$filters,
                    "user_id" => $user->id
                ]);

                if (ARPCache::hexists($rootCacheKey, $paramsKey)) {
                    return unserialize(ARPCache::hget($rootCacheKey, $paramsKey));
                }


                $groupedPayers = collect($query->select(['payers.id as id', 'payers.desc as name', 'payers.code as code'])
                    ->orderBy('payers.desc')->get())
                    ->groupBy(function ($item) {
                        return $item->name . '-' . $item->code;
                    })
                    ->map(function ($group) {
                        $item = $group->first();
                        $ids = $group->pluck('id')->all();
                        return [
                            'id' => $ids,
                            'code' => $item->code,
                            'name' => $item->name,
                            'toShow' => "{$item->name} ({$item->code})",
                        ];
                    });
                $response = $groupedPayers->values()->all();

                ARPCache::hset($rootCacheKey, $paramsKey, serialize($response));
                return $response;
            case 'payer_types':
                $rootCacheKey = "BALANCE_FILTERS_PAYER_TYPES_{$companyId}";
                $paramsKey = serialize([
                    ...$filters,
                    "user_id" => $user->id
                ]);

                if (ARPCache::hexists($rootCacheKey, $paramsKey)) {
                    return unserialize(ARPCache::hget($rootCacheKey, $paramsKey));
                }

                $response = collect(
                    $query->select(
                        ['payer_types.id as id', 'payer_types.name as name']
                    )
                        ->whereNotNull('payer_types.name')
                        ->orderBy('payer_types.name')->get())
                    ->unique('name')->values()->map(function ($item) {
                        return [
                            'id' => $item->id,
                            'code' => $item->id,
                            'name' => $item->name,
                            'toShow' => $item->name,
                        ];
                    });

                ARPCache::hset($rootCacheKey, $paramsKey, serialize($response));
                return $response;
            case 'facilities':
                $rootCacheKey = "BALANCE_FILTERS_FACILITIES_{$companyId}";
                $paramsKey = serialize([
                    ...$filters,
                    "user_id" => $user->id
                ]);

                if (ARPCache::hexists($rootCacheKey, $paramsKey)) {
                    return unserialize(ARPCache::hget($rootCacheKey, $paramsKey));
                }


                $response = collect($query->select(['facilities.id', 'facilities.name', 'facilities.code'])
                    ->where('enabled', 1)
                    ->orderBy('facilities.name')->get())
                    ->unique('name')->values()->map(function ($item) {
                        return [
                            'id' => $item->id,
                            'code' => $item->code,
                            'name' => $item->name,
                            'toShow' => $item->name,
                        ];
                    });

                ARPCache::hset($rootCacheKey, $paramsKey, serialize($response));
                return $response;
        }

    }

    private function prepareFilters($filters = []): array
    {
        $newData = [];
        foreach ($filters as $item) {
            $filter = Arr::get($item, 'filter');
            $value = Arr::get($item, 'value');
            if (!empty($filter)) {
                if (is_string($value)) {
                    $decodedValue = json_decode($value, true); // Try to decode the value as an array
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $newData[$filter] = $decodedValue; // If successful, update the value
                    } elseif (strpos($value, '[') === false) {
                        //if value is not an array and is string and does not contain '['
                        $newData[$filter] = $value;
                    }
                } else {
                    $newData[$filter] = $value;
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
            if (empty($value_from) && empty($value_to)) {
                continue;
            }

            // Determine if the column should be floored
            $column_floored = ($value_from !== null && strpos($value_from, '.') === false)
                ? DB::raw("FLOOR({$column})")
                : $column;

            switch ($amount_filter['type']) {
                case 'greater_than':
                case 'less_than':
                    if ($value_from !== null) {
                        $query->where($column, Arr::get($compare, $amount_filter['type'], '='), $value_from);
                    }
                    break;

                case 'not_equal':
                case 'equal':
                    if ($value_from !== null) {
                        $query->where($column_floored, Arr::get($compare, $amount_filter['type'], '='), $value_from);
                    }
                    break;

                case 'between':
                    if ($value_from !== null && $value_to !== null) {
                        $query->whereBetween($column, [$value_from, $value_to]);
                    }
                    break;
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

            $value = DB::raw("STR_TO_DATE(residents.$field, '%Y-%m-%d')");
            switch ($filter['type']) {
                case 'greater_than':
                    $query->whereDate($value, '>=', $dateForm);
                    break;
                case 'less_than':
                    $query->whereDate($value, '<=', $dateForm);
                case 'between':
                    $dateTo = Carbon::parse($filter['value_to'])->toDateString();
                    $query->whereBetween($value, [$dateForm, $dateTo]);
                    break;
            }
        }
        return $query;
    }

}
