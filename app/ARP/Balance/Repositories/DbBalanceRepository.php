<?php namespace App\ARP\Balance\Repositories;

use App\ARP\DbRepository;
use App\Models\Balance;
use App\Models\Company;
use App\Models\Facility;
use App\Models\User;
use App\Models\InsuranceCompany;
use App\ARP\Company\Services\CompanyService;
use App\Traits\CustomFilterArAging;
use App\Traits\TableFilters;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use App\Helpers\ARPCache;
use Carbon\Carbon;
use ReflectionClass;


class DbBalanceRepository extends DbRepository implements BalanceRepository
{
    use TableFilters, CustomFilterArAging;

    /** @var  User $model */
    protected $model;
    protected $company_ids = [];

    public function __construct(Balance $model)
    {
        parent::__construct($model);
    }

    /**
     * @param array $where
     * @return mixed
     */
    public function getWhereWithTrashed($where = [])
    {
        return Balance::withTrashed()->where($where)->first();
    }

    /**
     * @param $companyId
     * @param $importStartTime
     * @return mixed
     */
    public function toArchive($companyId, $importStartTime)
    {
        $balances = Balance::where(['company_id' => $companyId])
            ->where('updated_at', '<', $importStartTime)
            ->whereNull('deleted_at');
        $deletedBalances = $balances->get();

        Balance::whereIn('id', $deletedBalances->pluck('id'))->update([
            'total' => 0,
            'current' => 0,
            'bucket_30' => 0,
            'bucket_60' => 0,
            'bucket_90' => 0,
            'bucket_120' => 0,
            'bucket_150' => 0,
            'bucket_180' => 0,
            'bucket_210' => 0,
            'bucket_240' => 0,
            'bucket_270' => 0,
            'bucket_300' => 0,
            'bucket_330' => 0,
            'bucket_360' => 0,
            'bucket_390' => 0,
            'bucket_420' => 0,
            'bucket_450' => 0,
            'bucket_480' => 0,
            'bucket_510' => 0,
            'bucket_540' => 0,
            'bucket_570' => 0,
            'bucket_600' => 0,
            'bucket_630' => 0,
            'bucket_660' => 0,
            'bucket_690' => 0]);

        Balance::whereIn('id', $deletedBalances->pluck('id'))->delete();

        return $deletedBalances;
    }

    /**
     * @param array $filters
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function fetchAllForRoleMainQuery($filters = [], $hasWorkflow = false, $balanceId = null)
    {
        $user = Auth::user();
        $company_id = $user->company_id;
        $user_id = $user->id;

        $columns = ['balances.id as balance_id',
            'balances.total as balance_total',
            'balances.total as bucket_subTotal',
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
            'balances.deleted_at as balance_deleted_at',
            'balances.insurance_co as balances_insurance_co',
            'balances.insurance_company_id as balance_insurance_company_id',
            'balances.policy_number as balances_policy_number',
            'balances.count_emr_notes as balance_count_emr_notes',
        ];

        if (Arr::has($filters, 'balance_id') || $balanceId) {
            $columns = array_merge($columns, [
                'balance_badges.count_balance_notes as balance_count_notes',
                'balance_badges.count_task_notes as balance_count_task_notes',
                'balance_badges.count_users_watched_notes as balance_count_users_watched_notes',
                'balance_badges.balance_color as balance_color',
                'resident_info.summary as resident_info_summary',
                'resident_info.creator_id as resident_info_creator_id',
                'resident_info.editor_id as resident_info_editor_id',
                'resident_info.created_at as resident_info_created_at',
                'resident_info.updated_at as resident_info_updated_at',
            ]);
        }

        $columns = array_merge($columns, [
            'facilities.id as facility_id',
            'facilities.name as facility_name',
            'facilities.npi as facility_npi',
            'facilities.tax_id as facility_tax_id',
            'facilities.address as facility_address',
            'residents.id as resident_id',
            'residents.first_name as resident_first_name',
            'residents.last_name as resident_last_name',
            'residents.medicaid_id',
            'residents.medicare_beneficiary_id',
            'residents.resident_id as import_resident_id',
            'residents.birth_date as resident_birth_date',
            'residents.discharged_date as resident_discharged_date',
            DB::raw('DATE(residents.admit) as resident_admit'),
            'residents.contact_first_name as contact_first_name',
            'residents.contact_last_name as contact_last_name',
            'residents.contact_number as contact_number',
            'payers.id as payer_id',
            'payers.desc as payer_desc',
            'payers.code as payer_code',
            'payers.code2 as payer_code2',
            'payer_types.id as payer_type_id',
            'payer_types.name as payer_type_name',
        ]);


        if ($hasWorkflow) {
            array_push($columns, DB::raw("CASE
                WHEN workflows.name IS NULL
                OR workflows.name = '-- Needs Workflow --'
                OR workflows.name = '' THEN ''
                ELSE workflows.name
                END as workflow_name"));
        }

        $filters = $this->checkHiddenBuckets($filters);
        if (Arr::has($filters, 'bucket_subTotal') && Arr::has($filters, 'hiddenBuckets')){
            $hiddenBuckets = $this->getHiddenBuckets($filters['hiddenBuckets'][0]);
            $subtotal = $this->addBucketSubTotal(true, $hiddenBuckets);
            array_push($columns, $subtotal);
        }
        $query = DB::table('balances')
            ->select($columns)
            ->join('residents', 'balances.resident_id', '=', 'residents.id')
            ->leftJoin('facilities', 'residents.facility_id', '=', 'facilities.id');

        if (Arr::has($filters, 'balance_id') || $balanceId) {
            $query->leftJoin('resident_info', 'residents.id', 'resident_info.resident_id');
            $query->join('balance_badges', 'balances.id', '=', 'balance_badges.balance_id');
        }

        $query
            ->leftJoin('payers', 'balances.payer_id', '=', 'payers.id')
            ->leftJoin('payer_types', 'payers.type_id', '=', 'payer_types.id');

        if ($hasWorkflow) {
            $query->leftJoin('workflows', function ($join) {
                $join->on('balances.id', '=', 'workflows.balance_id')
                    ->whereNull('workflows.deleted_at');
            })->groupBy('balances.id');
        }
        // We need to get balance for deleted to show yellow badge AW-4094
        if (!Arr::has($filters, 'balance_id')) {
            $query->whereNull('balances.deleted_at');
        }
        if($balanceId){
            $query->where('balances.id', $balanceId);
            return $query;
        }

        if ((!Arr::has($filters, 'all_facilities')) ||
            ((Arr::has($filters, 'all_facilities')) && (!$filters['all_facilities'][0]))) {
            $query->where('facilities.enabled', '=', 1); // only show enabled facilities
        }

        $this->filterByBalance($query, $filters);
        $this->filterByRole($query);
        $this->searchByField($query, $filters, 'facility', 'facilities', 'name');
        $this->filterSearchByResident($query, $filters);
        $this->filterByResidentDischargedDate($query, $filters);
        $this->filterByResidentDischargedDateExist($query, $filters);
        $this->searchByField($query, $filters, 'payer_desc', 'payers', 'desc');
        $this->searchByFullString($query, $filters, 'payer_type', 'payer_types', 'name');

        //$this->searchByField($query, $filters, 'workflow', 'workflows', 'name');
        //$this->filterInField($query, $filters, 'workflows', 'workflows', 'name');
        $this->filterInField($query, $filters, 'facilities', 'facilities', 'id');
        $this->filterInField($query, $filters, 'payers', 'payers', 'id');
        $this->filterInField($query, $filters, 'payer_types', 'payer_types', 'id');
        $this->filterDateInFieldWithNull($query, $filters, 'discharge_date_in', 'residents', 'discharged_date');
        $this->filterDateInFieldWithNull($query, $filters, 'admit_date_in', 'residents', 'admit');
        foreach ($filters as $key => $filter) {
            $columnName = $this->getAmountColumnFromParameter($key);

            if ($columnName) {
                $searchString = explode(',', $filter[0]);
                if (!isset($searchString[0], $searchString[1]) || ($searchString[0] === '' && $searchString[1] === '')) {
                    continue;
                }
                $searchString[0] = $this->formatToTwoDecimals($searchString[0]);
                if($columnName == "bucket_subTotal" || $this->existsInFilters($filter, 'bucket_subTotal_')){
                    $hiddenBuckets = $this->getHiddenBuckets($filters['hiddenBuckets'][0]);
                    $column = $this->addBucketSubTotal(false, $hiddenBuckets);
                }else{
                    $column = "balances.{$columnName}";
                }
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

        if (Arr::has($filters, 'insurance_companies')) {
            $has_insurance_company = Arr::first((array)$filters['insurance_companies'], function ($value, $key) {
                return $value == 'has_insurance_company';
            });
            if (!$has_insurance_company) {
                $query->where(function ($query) use ($filters) {
                    $query->whereIn('balances.insurance_company_id', array_filter($filters['insurance_companies'], function ($value) {
                        return $value !== 'null';
                    }));

                    if (in_array('null', $filters['insurance_companies'])) {
                        $query->orWhereNull('balances.insurance_company_id');
                    }
                });
            }
        }

        if (Arr::has($filters, 'workflow_filter') && is_array($filters['workflow_filter']) && !empty($filters['workflow_filter'])) {
            foreach ($filters['workflow_filter'] as $column => $workflowId) {
                if(!$workflowId) {
                    continue;
                }
                if($column =='total') {
                    $wfQuery = $this->buildBalanceWorkflowCondition($column, $workflowId);
                }else {
                    $wfQuery = $this->buildBucketWorkflowCondition($column, $workflowId);
                }

                $query->whereRaw($wfQuery);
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

        // TODO: once AW-1830 is complete and no objection about color filter then we need to remove bellow condition
        if (Arr::has($filters, 'buckets_colors')) {
            $fillBucketsBalanceIds = [];
            $bucketsNamesNotFill = [];
            foreach ($filters['buckets_colors'] as $bucket) {
                if (Arr::has($bucket, 'bucket_name')) {
                    if (Arr::has($bucket, 'colors') && count($bucket['colors']) && !in_array('#ffffff', $bucket['colors'])) {
                        $includeBalanceIds = DB::table('bucket_details')
                            ->select('bucket_details.balance_id')
                            ->from('bucket_details')
                            ->join('balances', 'bucket_details.balance_id', '=', 'balances.id')
                            ->where('balances.company_id', Auth::user()->company_id)
                            ->where('bucket_details.bucket_name_current', $bucket['bucket_name'])
                            ->whereNotNull('bucket_details.color')
                            ->whereIn('bucket_details.color', $bucket['colors']);
                        $includeBalanceIds = $includeBalanceIds->pluck('balance_id')->toArray();

                        empty($includeBalanceIds) ?: (
                        $fillBucketsBalanceIds = empty($fillBucketsBalanceIds) ?
                            $includeBalanceIds : array_intersect($fillBucketsBalanceIds, $includeBalanceIds));
                    } else {
                        $bucketsNamesNotFill[] = $bucket['bucket_name'];
                    }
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

            count($filters['buckets_colors']) && empty($fillBucketsBalanceIds) && empty($bucketsNamesNotFill) ? $query->where('balances.id', -1) : null;
        }

        if (Arr::has($filters, 'search')) {
            foreach ($filters['search'] as $value) {
                $query->where(function ($query) use ($value) {
                    $query->where('facilities.name', 'like', "%$value%");
                    $query->orWhere(function ($query) use ($value) {
                        $query->where(DB::raw("CONCAT(residents.first_name,' ', residents.last_name)"), 'like', "%$value%");
                        $query->orWhere("residents.resident_id", 'like', "%$value%");
                    });
                    $query->orWhere('payers.desc', 'like', "%$value%");
                    //$query->orWhere('workflows.name', 'like', "%$value%");
                });
            }
        }

        $this->residentDateFilter($query, 'discharge_date', $filters, 'discharged_date');
        $this->residentDateFilter($query, 'admit', $filters);

        if (Arr::has($filters, 'custom_filter') && $filters['custom_filter']) {
            if (!empty(
                array_intersect(
                    Arr::flatten($filters['custom_filter']),
                    ['color_is', 'color_is_not']
                )
            )) {
                $tempTable = 'BalancesIds_' . intval($user_id) . '_' . intval($company_id);
                $customFilterQuery = clone $query;

                try {
                    DB::statement("
                        CREATE TEMPORARY TABLE IF NOT EXISTS {$tempTable} (
                            balance_id MEDIUMINT UNSIGNED NOT NULL,
                            PRIMARY KEY (balance_id)
                        ) ENGINE = INNODB;
                    ");

                    DB::table($tempTable)->insertUsing(
                        ['balance_id'],
                        $customFilterQuery->leftJoin('bucket_details', 'balances.id', '=', 'bucket_details.balance_id')
                            ->whereRaw($this->buildFilters(Arr::get($filters, 'custom_filter')))
                            ->select('balances.id')
                            ->distinct()
                    );

                    $query->join($tempTable, 'balances.id', '=', "$tempTable.balance_id");

                } catch (\Exception $e) {
                    \Log::error("Failed to apply color filters. Error: " . $e->getMessage(), ['user_id' => $user_id, 'company_id' => $company_id]);
                }

            } else {
                $query->whereRaw($this->buildFilters(Arr::get($filters, 'custom_filter')));
            }
        }
        return $query;
        // this should be refactored and a limit has to be added
        // currently, if limit is added only 1 page shows up on AR Aging
        // so other parts of the code have to be refactored for limit to work
        // return $query->limit($filters['per_page']);

    }
    /**
     * @param array $filters
     * @return raw query for bucket sum
     */
    public function addBucketSubTotal($asQuery = true, $hiddenBuckets = null){
        $is24Bucket = CompanyService::is24BucketCompanyByDbId(Auth::user()->company_id);
        $bucketsList = $is24Bucket ? Balance::BUCKET24LIST : Balance::BUCKET12LIST;
        $sumQuery = [];
        if($hiddenBuckets){
            $bucketsList = array_diff($bucketsList, $hiddenBuckets);
            if (!in_array('current', $hiddenBuckets)) {
                $sumQuery = ['(`current`)'];
            }
        }else{

            $sumQuery = ['(`current`)'];
        }
        foreach ($bucketsList as $bucket) {
            $columnName = "bucket_$bucket";
            $sumQuery[] = "(`balances`.`$columnName`)";
        }
        if($asQuery){
            $rawQuery = ('(' . implode(' + ', $sumQuery) . ') as bucket_subTotal');
        }else{
            $rawQuery = ('(' . implode(' + ', $sumQuery) . ')');
        }
        return DB::raw($rawQuery);
    }
    /**
     * @param array $filters
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function fetchAllForRole($filters = [], $hasWorkflow = false)
    {

        $query = $this->fetchAllForRoleMainQuery($filters, $hasWorkflow);

        if (Arr::has($filters, 'order_by') && count($filters['order_by'])) {
            $this->customOrderBy($query, $filters, 'order_by');
        } else {
            $query->orderBy('total', 'desc');
        }
        $this->customOrderByColumnValues($query, $filters, 'payer_types', 'payer_types', 'id');
        if (!Arr::has($filters, 'file_extension')) {
            return $this->getModifiedBucketsCustomTotal($query, $filters);
        } else {

            $response =  Arr::has($filters, 'page') ? $query->paginate($filters['per_page']) : $query->get();

            if (!Arr::has($filters, 'bucket_subTotal') && isset($response[0])) {
                $response[0]->bucket_subTotal = null;
            }
            return $response;
        }
    }


    public function getBucketsAggregatedCustomTotal($query, $filters)
    {
        $user = Auth::user();
        $companyId = $user->company_id;
        $user_id = $user->id;

        $aggregationQuery = clone $query;

        $aggregationFilters = unserialize(serialize($filters));

        unset($aggregationFilters['page']);
        unset($aggregationFilters['per_page']);
        unset($aggregationFilters['order_by']);
        unset($aggregationFilters['sorting_id']);

        $rootCacheKey = "BALANCE_CACHE_AGGREGATED_{$companyId}";
        $paramsKey = serialize([
            $aggregationFilters,
            "user_id" => $user_id,
        ]);

        DB::statement(DB::raw("SET SESSION group_concat_max_len = 1000000;"));

        $aggregationColumns = [
            DB::raw('SUM(balances.total) AS balance'),
            DB::raw('SUM(balances.total) AS bucket_subTotal'),
            DB::raw('SUM(balances.current) AS current'),
            DB::raw('SUM(balances.bucket_30) AS bucket_30'),
            DB::raw('SUM(balances.bucket_60) AS bucket_60'),
            DB::raw('SUM(balances.bucket_90) AS bucket_90'),
            DB::raw('SUM(balances.bucket_120) AS bucket_120'),
            DB::raw('SUM(balances.bucket_150) AS bucket_150'),
            DB::raw('SUM(balances.bucket_180) AS bucket_180'),
            DB::raw('SUM(balances.bucket_210) AS bucket_210'),
            DB::raw('SUM(balances.bucket_240) AS bucket_240'),
            DB::raw('SUM(balances.bucket_270) AS bucket_270'),
            DB::raw('SUM(balances.bucket_300) AS bucket_300'),
            DB::raw('SUM(balances.bucket_330) AS bucket_330'),
            DB::raw('SUM(balances.bucket_360) AS bucket_360'),
            DB::raw('SUM(balances.bucket_390) AS bucket_390'),
            DB::raw('SUM(balances.bucket_420) AS bucket_420'),
            DB::raw('SUM(balances.bucket_450) AS bucket_450'),
            DB::raw('SUM(balances.bucket_480) AS bucket_480'),
            DB::raw('SUM(balances.bucket_510) AS bucket_510'),
            DB::raw('SUM(balances.bucket_540) AS bucket_540'),
            DB::raw('SUM(balances.bucket_570) AS bucket_570'),
            DB::raw('SUM(balances.bucket_600) AS bucket_600'),
            DB::raw('SUM(balances.bucket_630) AS bucket_630'),
            DB::raw('SUM(balances.bucket_660) AS bucket_660'),
            DB::raw('SUM(balances.bucket_690) AS bucket_690'),

            DB::raw("GROUP_CONCAT(DISTINCT balances.facility_id) AS facilities"),
            DB::raw("GROUP_CONCAT(DISTINCT balances.payer_id) AS payers"),
            DB::raw("GROUP_CONCAT(DISTINCT payer_types.id) AS payer_types"),
            DB::raw("GROUP_CONCAT(DISTINCT balances.insurance_company_id) AS insurance_companies"),
            DB::raw("GROUP_CONCAT(DISTINCT residents.discharged_date) AS dc_dates"),
            DB::raw("GROUP_CONCAT(DISTINCT DATE(residents.admit)) AS admit_dates"),
            DB::raw("COUNT(balances.id) AS total_records"),

            DB::raw("'for all pages' AS row_subtitle"),
            DB::raw("'Total' AS row_title"),
        ];

        $allAdmitDates = collect(
            DB::table('residents')
                ->where('residents.company_id', $companyId)
                ->join('facilities', 'residents.facility_id', '=', 'facilities.id')
                ->where('facilities.enabled', 1)
                ->whereRaw("
                    COALESCE(
                        STR_TO_DATE(admit, '%Y-%m-%d %h:%i %p'),
                        STR_TO_DATE(admit, '%Y-%m-%d %H:%i:%s'),
                        STR_TO_DATE(admit, '%Y-%m-%d %H:%i'),
                        STR_TO_DATE(admit, '%Y-%m-%d')
                    ) IS NOT NULL
                ")
                ->pluck(DB::raw("STR_TO_DATE(admit, '%Y-%m-%d')"))
                ->filter(fn($value) => !is_null($value))
                ->map(function ($dateTime) {
                    return Carbon::parse($dateTime)->format('Y-m-d');
                })
                ->unique()
                ->sort()
                ->values()
        );


        $allDcDates = collect(
            DB::table('residents')
                ->where('residents.company_id', $companyId)
                ->join('facilities', 'residents.facility_id', '=', 'facilities.id')
                ->where('facilities.enabled', 1)
                ->whereRaw("
                    COALESCE(
                        STR_TO_DATE(discharged_date, '%Y-%m-%d %h:%i %p'),
                        STR_TO_DATE(discharged_date, '%Y-%m-%d %H:%i:%s'),
                        STR_TO_DATE(discharged_date, '%Y-%m-%d %H:%i'),
                        STR_TO_DATE(discharged_date, '%Y-%m-%d')
                    ) IS NOT NULL
                ")
                ->pluck(DB::raw("STR_TO_DATE(discharged_date, '%Y-%m-%d')"))
                ->filter(fn($value) => !is_null($value))
                ->map(function ($dateTime) {
                    return Carbon::parse($dateTime)->format('Y-m-d');
                })
                ->unique()
                ->sort()
                ->values()
        );


        $reflection = new ReflectionClass($aggregationQuery);

        // Access the "orders" property, which stores the "order by" clauses
        if ($reflection->hasProperty('orders')) {
            $property = $reflection->getProperty('orders');
            $property->setAccessible(true); // Make the property accessible

            // Remove the "order by" clauses by setting the property to null
            $property->setValue($aggregationQuery, null);
        }

        $response = $aggregationQuery->select([])->select(
            $aggregationColumns
        )->get();

        $aggregatedData = $response->first();

        $all_pages_aggregated_data = [
            "row_subtitle" => "for all pages",
            "row_title" => "Total",
            "balance" => $aggregatedData->balance,
            "balance_total" => $aggregatedData->bucket_subTotal,
            "bucket_subTotal" => $aggregatedData->bucket_subTotal,
            "current"    => $aggregatedData->current,
            "bucket_30"  => $aggregatedData->bucket_30,
            "bucket_60"  => $aggregatedData->bucket_60,
            "bucket_90"  => $aggregatedData->bucket_90,
            "bucket_120" => $aggregatedData->bucket_120,
            "bucket_150" => $aggregatedData->bucket_150,
            "bucket_180" => $aggregatedData->bucket_180,
            "bucket_210" => $aggregatedData->bucket_210,
            "bucket_240" => $aggregatedData->bucket_240,
            "bucket_270" => $aggregatedData->bucket_270,
            "bucket_300" => $aggregatedData->bucket_300,
            "bucket_330" => $aggregatedData->bucket_330,
            "bucket_360" => $aggregatedData->bucket_360,
            "bucket_390" => $aggregatedData->bucket_390,
            "bucket_420" => $aggregatedData->bucket_420,
            "bucket_450" => $aggregatedData->bucket_450,
            "bucket_480" => $aggregatedData->bucket_480,
            "bucket_510" => $aggregatedData->bucket_510,
            "bucket_540" => $aggregatedData->bucket_540,
            "bucket_570" => $aggregatedData->bucket_570,
            "bucket_600" => $aggregatedData->bucket_600,
            "bucket_630" => $aggregatedData->bucket_630,
            "bucket_660" => $aggregatedData->bucket_660,
            "bucket_690" => $aggregatedData->bucket_690,
        ];

        $response = [
            "all_pages_aggregated_data" => $all_pages_aggregated_data,
            "filter_items" => [
                'facilities' => strlen($aggregatedData->facilities) ? array_map('intval', explode(",", $aggregatedData->facilities)) : [],
                'payers' => strlen($aggregatedData->payers) ? array_map('intval', explode(",", $aggregatedData->payers)) : [],
                'payer_types' => strlen($aggregatedData->payer_types) ?
                array_map('intval', explode(",", $aggregatedData->payer_types)) : [],
                'insurance_companies' => strlen($aggregatedData->insurance_companies) ? array_map('intval', explode(",", $aggregatedData->insurance_companies)) : [],
                'admit_dates' => strlen($aggregatedData->admit_dates) ? explode(",", $aggregatedData->admit_dates) : [],
                'all_admit_dates' => $allAdmitDates,
                'all_dc_dates' => $allDcDates,
                'dc_dates' => strlen($aggregatedData->dc_dates) ? explode(",", $aggregatedData->dc_dates) : [],
            ],
            "total_records" => $aggregatedData->total_records,
        ];

        ARPCache::hset($rootCacheKey, $paramsKey, serialize($response));

        return $response;
    }

    public function getBucketsCustomTotal($queryResults, $filters)
    {
        $arrData = [];
        $arrQuery = $queryResults;
        $balanceTotal = number_format($arrQuery->sum('balance_total'), 2, '.', '');
        $arrTotalData = [
            'row_title' => 'Total',
            'row_subtitle' => 'for all pages',
            'balance' => $balanceTotal,
            'current' => number_format($arrQuery->sum('balance_current'), 2, '.', ''),
            'bucket_subTotal' => $balanceTotal,
        ];
        $arrTotalData = collect($arrTotalData);
        $arrTotalData = $arrTotalData->merge($this->getBucketsTotal($arrQuery));
        $company = Company::where('id', Auth::user()->company_id)->first();
        if (!in_array($company->external_id, $this->company_ids)) {
            $arrResults = Arr::has($filters, 'page') ? $this->customPaginate($arrQuery, $filters['page'], $filters['per_page']) : $queryResults;
        } else {
            $arrResults = Arr::has($filters, 'page') ? $query->paginate($filters['per_page']) : $queryResults;
        }
        $balanceTotalPerPage = number_format($arrResults->sum('balance_total'), 2, '.', '');
        $arrSubTotalData = [
            'row_title' => 'Subtotal',
            'row_subtitle' => 'for this page',
            'balance' => $balanceTotalPerPage,
            'current' => number_format($arrResults->sum('balance_current'), 2, '.', ''),
            'bucket_subTotal' => $balanceTotalPerPage,
        ];
        $arrSubTotalData = collect($arrSubTotalData);
        $arrSubTotalData = $arrSubTotalData->merge($this->getBucketsTotal($arrResults));
        $arrData['customTotal'] = array($arrSubTotalData, $arrTotalData);
        $custom = collect($arrData);
        $records = $custom->merge($arrResults);
        return $records;
    }


    public function getPaginatedData($query, $filters, $total)
    {
        $user = Auth::user();
        $companyId = $user->company_id;
        $user_id = $user->id;

        $rootCacheKey = "BALANCE_CACHE_PAGINATED_".$companyId;
        $paramsKey = serialize([$filters, "user_id" => $user_id]);

        if (ARPCache::hexists($rootCacheKey, $paramsKey)) {
            return unserialize(ARPCache::hget($rootCacheKey, $paramsKey));
        } else {
            $currentPage = $filters['page'] ?? 1;
            $dataPerPage = $filters['per_page'] ?? 25;
            $offset = ($currentPage - 1) * $dataPerPage;

            $queryResults = $query->limit($dataPerPage)->offset($offset)->get();

            $currentPageAggregation = [
                "row_title" => "Subtotal",
                "row_subtitle" => "for this page",
                "balance" =>  number_format($queryResults->sum('balance_total'), 2, ".", ""),
                "current" =>  number_format($queryResults->sum('balance_current'), 2, ".", ""),
                "bucket_subTotal" =>  number_format($queryResults->sum('bucket_subTotal'), 2, ".", ""),
                "bucket_30"  =>  number_format($queryResults->sum('balance_bucket_30'), 2, ".", ""),
                "bucket_60"  =>  number_format($queryResults->sum('balance_bucket_60'), 2, ".", ""),
                "bucket_90"  =>  number_format($queryResults->sum('balance_bucket_90'), 2, ".", ""),
                "bucket_120" =>  number_format($queryResults->sum('balance_bucket_120'), 2, ".", ""),
                "bucket_150" =>  number_format($queryResults->sum('balance_bucket_150'), 2, ".", ""),
                "bucket_180" =>  number_format($queryResults->sum('balance_bucket_180'), 2, ".", ""),
                "bucket_210" =>  number_format($queryResults->sum('balance_bucket_210'), 2, ".", ""),
                "bucket_240" =>  number_format($queryResults->sum('balance_bucket_240'), 2, ".", ""),
                "bucket_270" =>  number_format($queryResults->sum('balance_bucket_270'), 2, ".", ""),
                "bucket_300" =>  number_format($queryResults->sum('balance_bucket_300'), 2, ".", ""),
                "bucket_330" =>  number_format($queryResults->sum('balance_bucket_330'), 2, ".", ""),
                "bucket_360" =>  number_format($queryResults->sum('balance_bucket_360'), 2, ".", ""),
                "bucket_390" =>  number_format($queryResults->sum('balance_bucket_390'), 2, ".", ""),
                "bucket_420" =>  number_format($queryResults->sum('balance_bucket_420'), 2, ".", ""),
                "bucket_450" =>  number_format($queryResults->sum('balance_bucket_450'), 2, ".", ""),
                "bucket_480" =>  number_format($queryResults->sum('balance_bucket_480'), 2, ".", ""),
                "bucket_510" =>  number_format($queryResults->sum('balance_bucket_510'), 2, ".", ""),
                "bucket_540" =>  number_format($queryResults->sum('balance_bucket_540'), 2, ".", ""),
                "bucket_570" =>  number_format($queryResults->sum('balance_bucket_570'), 2, ".", ""),
                "bucket_600" =>  number_format($queryResults->sum('balance_bucket_600'), 2, ".", ""),
                "bucket_630" =>  number_format($queryResults->sum('balance_bucket_630'), 2, ".", ""),
                "bucket_660" =>  number_format($queryResults->sum('balance_bucket_660'), 2, ".", ""),
                "bucket_690" =>  number_format($queryResults->sum('balance_bucket_690'), 2, ".", ""),
            ];

            $response =  [
                "current_page_aggregated_data" => $currentPageAggregation,
                "data" => new LengthAwarePaginator($queryResults, $total, $dataPerPage, $currentPage)
            ];

            ARPCache::hset($rootCacheKey, $paramsKey, serialize($response));
            return $response;
        }
    }


    public function getModifiedBucketsCustomTotal($query, $filters)
    {
        $aggregation = $this->getBucketsAggregatedCustomTotal($query, $filters);
        $total = $aggregation["total_records"];

        $paginatedData = $this->getPaginatedData($query, $filters, $total);

        $data = $paginatedData["data"];


        $response = collect(["customTotal" => [
            $paginatedData["current_page_aggregated_data"],
            $aggregation["all_pages_aggregated_data"],
        ]]);

        $response = $response->merge($data);


        $response["filter_items"] = $aggregation["filter_items"];


        return $response;
    }

    /**
     * @param $query
     * @param $currentPage
     * @param $perPage
     * @return mixed
     */
    public function customPaginate($query, $currentPage, $perPage)
    {
        $data = collect($query);
        $dataPerPage = $data->forPage($currentPage, $perPage);
        $dataPerPage = array_values($dataPerPage->toArray());
        $dataPerPage = Collection::make($dataPerPage);
        $result = new LengthAwarePaginator($dataPerPage, count($data), $perPage, $currentPage);
        return $result;
    }

    /**
     * @param array $filters
     * @return mixed
     */
    public function getBucketsTotal($results)
    {
        $buckets = [30, 60, 90, 120, 150, 180, 210, 240, 270, 300, 330, 360, 390, 420, 450, 480, 510, 540, 570, 600, 630, 660, 690];

        $bucketArr = [];
        foreach ($buckets as $bucket) {
            $sum = number_format($results->sum('balance_bucket_' . $bucket), 2, '.', '');
            $bucketArr['bucket_' . $bucket] = $sum;
        }
        return $bucketArr;
    }

    /**
     * @param array $filters
     * @return mixed
     */
    public function fetchAllForRoleOrderByPayerTypePayerNameResidentName($filters = [], $hasWorkflow = false)
    {
        $query = $this->fetchAllForRoleMainQuery($filters, $hasWorkflow);
        $this->customOrderByColumnValues($query, $filters, 'payer_types', 'payer_types', 'id');
        $this->customOrderBy($query, $filters, 'order_by');

        $query->orderBy('payer_types.name', 'asc');
        $query->orderBy('payers.desc', 'asc');
        $query->orderBy('residents.last_name', 'asc');

        if (!Arr::has($filters, 'file_extension')) {
            return $this->getModifiedBucketsCustomTotal($query, $filters);
        } else {
            $results = $query->get();

            if (!Arr::has($filters, 'bucket_subTotal')) {
                $results[0]->bucket_subTotal = null;
            }
            return Arr::has($filters, 'page') ? $query->paginate($filters['per_page']) : $results;
        }

    }


    public function fetchBalanceById($balanceId)
    {
        $query = $this->fetchAllForRoleMainQuery(['balance_id' => $balanceId], false, $balanceId);
        return $query->first();
    }

    public function getHiddenBuckets($buckets){
        return explode(',', $buckets);
    }
    /**
     * @param $companyId
     * @param null $residentId
     * @param null $facilityCode
     * @param null $payerCode
     * @param null $payerCode2
     * @return mixed
     */
    public function searchByRelation($companyId, $residentId = null, $facilityCode = null, $payerCode = null, $payerCode2 = null)
    {
        $query = $this->model
            ->select('balances.*')
            ->join('residents', 'balances.resident_id', 'residents.id')
            ->join('facilities', 'residents.facility_id', 'facilities.id')
            ->join('payers', 'balances.payer_id', 'payers.id')
            ->where('facilities.enabled', true)
            ->where('residents.company_id', $companyId)
            ->whereNull('balances.deleted_at');
        !$residentId ?: $query->where('residents.resident_id', $residentId);
        !$facilityCode ?: $query->where('facilities.code', $facilityCode);
        !$payerCode ?: $query->where('payers.code', $payerCode);
        !$payerCode2 ?: $query->where('payers.code2', $payerCode2);
        return $query;
    }

    /**
     * @param $residentId
     * @param null $balanceId
     */
    public function increaseEMRNotes($residentId, $balanceId = null)
    {
        if (!$residentId && !$balanceId) return;
        $query = $this->model->withTrashed();
        // FYI: this condition was for the ticket #AW-1581
        if ($residentId && $balanceId) {
            $query->where('id', $balanceId)->where('resident_id', $residentId);
        } else {
            !$residentId ?: $query->where('resident_id', $residentId);
            !$balanceId ?: $query->where('id', $balanceId);
        }


        $query->increment('count_emr_notes', 1);
    }

    /**
     * @param array $filters
     * @return mixed
     */
    public function facilityBalancesTotal($filters = [])
    {
        $query = DB::table('balances')
            ->select('facilities.name', DB::raw("SUM(balances.total) as total"))
            ->join('residents', 'balances.resident_id', '=', 'residents.id')
            ->join('facilities', 'residents.facility_id', '=', 'facilities.id');

        $query = $this->filterByRole($query);
        $query = $this->filterInField($query, $filters, 'facilities', 'facilities', 'id');

        $query->whereNull('balances.deleted_at');
        $query->where('balances.total', '>', 0);
        $query->where('facilities.enabled', 1);
        $query->groupBy('facilities.name');
        $query->orderBy('total', 'desc');

        return $query->get();
    }

    /**
     * @param array $filters
     * @return mixed
     */
    public function payerBalancesTotal($filters = [])
    {
        $query = DB::table('balances')
            ->select('payers.desc', 'payers.code', 'payers.code2', DB::raw("SUM(balances.total) as total"))
            ->join('payers', 'balances.payer_id', '=', 'payers.id')
            ->join('residents', 'balances.resident_id', '=', 'residents.id');

        if(Arr::has($filters, 'facilities')) {
            $query->join('facilities', 'residents.facility_id', '=', 'facilities.id');
            $query = $this->filterByRole($query);
            $query = $this->filterInField($query, $filters, 'facilities', 'facilities', 'id');
        }
        $query->whereNull('balances.deleted_at');
        $query->where('balances.total', '>', 0);
        $query->groupBy('payers.desc', 'payers.code', 'payers.code2');
        $query->orderBy('total', 'desc');

        return $query->get();
    }

    /**
     * @param array $filters
     * @return mixed
     */
    public function payerBalancesTotalSum($filters = [])
    {
        $query = DB::table('balances')
            ->select(DB::raw("SUM(balances.total) as total"))
            ->join('residents', 'balances.resident_id', '=', 'residents.id');
        if(Arr::has($filters, 'facilities')) {
            $query->join('facilities', 'residents.facility_id', '=', 'facilities.id');
            $query = $this->filterByRole($query);
            $query = $this->filterInField($query, $filters, 'facilities', 'facilities', 'id');
        }
        $query->whereNull('balances.deleted_at');
        $query->where('balances.total', '>', 0);
        return $query->get();
    }
    /**
     * @param array $filters
     * @return \Illuminate\Support\Collection
     */
    public function balancesTotalWhichHaveWorkflows($filters = [])
    {
        $query = DB::table('balances')
            ->select('balances.id', 'balances.total', DB::raw("COUNT(workflows.id) as workflows_count"))
            ->join('residents', 'balances.resident_id', '=', 'residents.id')
            ->rightJoin('workflows', 'balances.id', '=', 'workflows.balance_id');
        if(Arr::has($filters, 'facilities')) {
            $query->join('facilities', 'residents.facility_id', '=', 'facilities.id');
            $query = $this->filterByRole($query);
            $query = $this->filterInField($query, $filters, 'facilities', 'facilities', 'id');
        }
        $query->whereNull('balances.deleted_at');
        $query->whereNull('workflows.deleted_at');
        $query->groupBy('balances.id');
        return $query->get();
    }

    /**
     * @param array $filters
     * @param array $excludedIds
     * @return mixed
     */
    public function balancesTotalWithoutWorkflows($filters = [], $excludedIds = [])
    {
        $query = DB::table('balances')
            ->select(DB::raw("SUM(balances.total) as total"))
            ->join('residents', 'balances.resident_id', '=', 'residents.id');
        if(Arr::has($filters, 'facilities')) {
            $query->join('facilities', 'residents.facility_id', '=', 'facilities.id');
            $query = $this->filterByRole($query);
            $query = $this->filterInField($query, $filters, 'facilities', 'facilities', 'id');
        }
        $query->whereNotIn('balances.id', $excludedIds);
        $query->whereNull('balances.deleted_at');
        $query->where('balances.total', '>', 0);

        return $query->get();
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function maxBalanceAndBuckets()
    {
        $query = DB::table('balances')
            ->select(
                DB::raw("MAX(balances.total) as total"),
                DB::raw("MAX(balances.current) as current"),
                DB::raw("MAX(balances.bucket_30) as bucket_30"),
                DB::raw("MAX(balances.bucket_60) as bucket_60"),
                DB::raw("MAX(balances.bucket_90) as bucket_90"),
                DB::raw("MAX(balances.bucket_120) as bucket_120"),
                DB::raw("MAX(balances.bucket_150) as bucket_150"),
                DB::raw("MAX(balances.bucket_180) as bucket_180"),
                DB::raw("MAX(balances.bucket_210) as bucket_210"),
                DB::raw("MAX(balances.bucket_240) as bucket_240"),
                DB::raw("MAX(balances.bucket_270) as bucket_270"),
                DB::raw("MAX(balances.bucket_300) as bucket_300"),
                DB::raw("MAX(balances.bucket_330) as bucket_330"),
                DB::raw("MAX(balances.bucket_360) as bucket_360"),
                DB::raw("MAX(balances.bucket_390) as bucket_390"),
                DB::raw("MAX(balances.bucket_420) as bucket_420"),
                DB::raw("MAX(balances.bucket_450) as bucket_450"),
                DB::raw("MAX(balances.bucket_480) as bucket_480"),
                DB::raw("MAX(balances.bucket_510) as bucket_510"),
                DB::raw("MAX(balances.bucket_540) as bucket_540"),
                DB::raw("MAX(balances.bucket_570) as bucket_570"),
                DB::raw("MAX(balances.bucket_600) as bucket_600"),
                DB::raw("MAX(balances.bucket_630) as bucket_630"),
                DB::raw("MAX(balances.bucket_660) as bucket_660"),
                DB::raw("MAX(balances.bucket_690) as bucket_690")
            )
            ->join('residents', 'balances.resident_id', '=', 'residents.id')
            ->join('facilities', 'residents.facility_id', '=', 'facilities.id')
            ->whereNull('balances.deleted_at');

        $query->where('facilities.enabled', Facility::FACILITY_ENABLED);


        $query = $this->filterByRole($query);

        return $query->get();
    }
    /**
     * @param $where
     * @return mixed
     */
    public function getFirst($where = []){
        return Balance::where($where)->first();
    }
    public function checkHiddenBuckets($filters){
        if(!Arr::has($filters, 'hiddenBuckets')){
            $filters['hiddenBuckets'] = [0];
        }
        return $filters;
    }
    /**
     * @param $string
     * @return mixed
     */
    public function existsInFilters($filters, $word){
        $matched = false;
        foreach ($filters as $key => $value) {
            if (strpos($key, $word) !== false) {
                $matched = true;
            }
        }
        return $matched;
    }
}
