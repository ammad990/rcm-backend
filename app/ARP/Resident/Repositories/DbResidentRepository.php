<?php namespace App\ARP\Resident\Repositories;

use App\Models\Resident;

use App\ARP\DbRepository;
use App\Models\Facility;
use App\Traits\TableFilters;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Auth;
use Illuminate\Http\Request;

class DbResidentRepository extends DbRepository implements ResidentRepository
{
    use TableFilters;

    /** @var  User $model */
    protected $model;

    /**
     * DbResidentRepository constructor.
     * @param Resident $model
     */
    public function __construct(Resident $model)
    {
        parent::__construct($model);
    }

    /**
     * @param $field
     * @param $value
     * @return mixed
     */
    public function firstWhere($field, $value)
    {
        return $this->model->firstWhere($field, $value);
    }

    /**
     * @param array $filters
     * @return mixed
     */
    public function fetchAllForRole($filters = [])
    {
        $query = DB::table('residents')
            ->select('residents.id as resident_id',
                'residents.first_name as resident_first_name',
                'residents.last_name as resident_last_name',
                'residents.resident_id as import_resident_id',
                'residents.birth_date as residents_birth_date',
                'residents.discharged_date as resident_discharged_date',
                DB::raw('SUM(balances.total) as balance_total'),
                'facilities.id as facility_id',
                'facilities.name as facility_name',
                'resident_info.summary as resident_info_summary',
                'resident_info.creator_id as resident_info_creator_id',
                'resident_info.editor_id as resident_info_editor_id',
                'resident_info.created_at as resident_info_created_at',
                'resident_info.updated_at as resident_info_updated_at',
            )
            ->leftJoin('resident_info', 'residents.id', '=', 'resident_info.resident_id')
            ->join('facilities', 'residents.facility_id', '=', 'facilities.id')
            ->leftJoin('balances', 'residents.id', '=', 'balances.resident_id');

        $query->whereNull('residents.deleted_at');
        $query->where('facilities.enabled', Facility::FACILITY_ENABLED);
        $this->filterByRole($query);
        $this->filterSearchByResident($query, $filters);
        $this->filterByResidentBirthDate($query, $filters);
        $this->searchByField($query, $filters, 'facility', 'facilities', 'name');
        $this->filterByResidentDischargedDate($query, $filters);

        if (Arr::has($filters, 'search')) {
            foreach ($filters['search'] as $value) {
                $query->where(function ($query) use ($value) {
//                    $query->where( DB::raw("CONCAT(
//                        residents.first_name, ' ', residents.last_name,' ', residents.resident_id
//                    )"), 'like', "%$value%");
                    $query->orWhere(function ($query) use ($value) {
                        $query->where(DB::raw("CONCAT(residents.first_name,' ', residents.last_name)"), 'like', "%$value%");
                        $query->orWhere("residents.resident_id", 'like', "%$value%");
                    });
                    $query->orWhere('facilities.name', 'like', "%$value%");
                });
            }
        }

        $query->groupBy('residents.id');
        $query->orderBy('residents.last_name', 'asc');
        $query->orderBy('balance_total', 'desc');

        return $query->paginate($filters['per_page']);
    }

    /**
     * @return mixed
     */
    public function getWithBalancesForRole()
    {
        $buckets = ['residents.id as resident_id',
            'residents.first_name as resident_first_name',
            'residents.last_name as resident_last_name',
            'residents.resident_id as import_resident_id',
            'residents.facility_id as facility_id',
            'balances.id as balance_id',
            'balances.total as balance_total',
            'balances.current as bucket_current',
            'balances.deleted_at as balance_deleted_at'];
        for ($bucket = 30; $bucket <= 690; $bucket += 30) {
            $buckets[] = 'balances.bucket_' . $bucket . ' as bucket_' . $bucket;
        }
        $query = DB::table('residents')
            ->select($buckets)
            ->leftJoin('balances', 'residents.id', '=', 'balances.resident_id');
        $query->whereNull('residents.deleted_at');
        $query->whereIn('residents.facility_id', $this->getEnabledFacilities());

        $query = $this->filterByRole($query, false, 'residents.facility_id');

        return $query->get();
    }

    public function getResidentsOnly(Request $request)
    {
        $buckets = ['residents.id as resident_id',
            'residents.first_name as resident_first_name',
            'residents.last_name as resident_last_name',
            'residents.resident_id as import_resident_id',
            'residents.facility_id as facility_id'];
        $query = DB::table('residents')
            ->select($buckets);
        $query->whereNull('residents.deleted_at');
        $query->whereIn('residents.facility_id', $this->getEnabledFacilities());

        if($request->has('resident_id') && !empty($request->resident_id) && $request->resident_id != 'null') {
            $query->where('residents.id', $request->resident_id);
        }

        $query = $this->filterByRole($query, false, 'residents.facility_id');

        $query->distinct()->orderBy('residents.last_name', 'asc');

        return $query->get();
    }

    public function getResidentsWithBalances(Request $request)
    {
        $buckets = ['residents.id as resident_id',
            'residents.first_name as resident_first_name',
            'residents.last_name as resident_last_name',
            'residents.resident_id as import_resident_id',
            'residents.facility_id as facility_id'];
        $query = DB::table('residents')
            ->select($buckets)
            ->join('balances', 'residents.id', '=', 'balances.resident_id');
        $query->whereNull('residents.deleted_at');
        $query->whereNull('balances.deleted_at');
        $query->whereIn('residents.facility_id', $this->getEnabledFacilities());

        $query = $this->filterByRole($query, false, 'residents.facility_id');

        if($request->has('resident_id') && !empty($request->resident_id) && $request->resident_id != 'null') {
            $query->where('residents.id', $request->resident_id);
        }

        $query->distinct()->orderBy('residents.last_name', 'asc');

        return $query->get();
    }

    public function getResidentsWithBuckets(Request $request)
    {
        $buckets = ['residents.id as resident_id',
            'residents.first_name as resident_first_name',
            'residents.last_name as resident_last_name',
            'residents.resident_id as import_resident_id',
            'residents.facility_id as facility_id'];
        $query = DB::table('residents')
            ->select($buckets)
            ->join('balances', 'residents.id', '=', 'balances.resident_id');
        $query->whereNull('residents.deleted_at');
        $query->whereNull('balances.deleted_at');
        $query->where(function ($query) {
            $query->where('balances.current', '>', 0);
            for ($bucket = 30; $bucket <= 690; $bucket += 30) {
                $query->orWhere('balances.bucket_' . $bucket, '>', 0);
            }
        });
        $query->whereIn('residents.facility_id', $this->getEnabledFacilities());

        $query = $this->filterByRole($query, false, 'residents.facility_id');

        if($request->has('resident_id') && !empty($request->resident_id) && $request->resident_id != 'null') {
            $query->where('residents.id', $request->resident_id);
        }

        $query->distinct()->orderBy('residents.last_name', 'asc');

        return $query->get();
    }

    public function getResidentBalance(Resident $resident)
    {
        $buckets = ['balances.id as balance_id',
            'balances.total as balance_total',
            'payers.id as payer_id',
            'payers.desc as payer_desc',
            'payers.desc as payer_desc',
            'payer_types.name as payer_types_name'];
        $query = DB::table('balances')
            ->select($buckets)
            ->leftJoin('payers', 'balances.payer_id', '=', 'payers.id')
            ->leftJoin('payer_types', 'payers.type_id', '=', 'payer_types.id');
        $query->where('balances.resident_id', $resident->id);
        $query->whereNull('balances.deleted_at');

        return $query->get();
    }

    public function getResidentBucket(Resident $resident)
    {
        $buckets = ['balances.id as balance_id',
            'balances.total as balance_total',
            'balances.current as bucket_current',
            'payers.id as payer_id',
            'payers.desc as payer_desc',
            'payers.desc as payer_desc',
            'payer_types.name as payer_types_name'];
        for ($bucket = 30; $bucket <= 690; $bucket += 30) {
            $buckets[] = 'balances.bucket_' . $bucket . ' as bucket_' . $bucket;
        }
        $query = DB::table('balances')
            ->select($buckets)
            ->leftJoin('payers', 'balances.payer_id', '=', 'payers.id')
            ->leftJoin('payer_types', 'payers.type_id', '=', 'payer_types.id');
        $query->where('balances.resident_id', $resident->id);
        $query->whereNull('balances.deleted_at');
        $query->where(function ($query) {
            $query->where('balances.current', '!=', 0);
            for ($bucket = 30; $bucket <= 690; $bucket += 30) {
                $query->orWhere('balances.bucket_' . $bucket, '!=', 0);
            }
        });
        return $query->get();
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
     * @param $id
     * @return mixed
     */
    public function getTotalForResident($id)
    {
        $query = DB::table('residents')
            ->select('residents.id', DB::raw('SUM(balances.total) as total'))
            ->leftJoin('balances', 'residents.id', '=', 'balances.resident_id')
            ->where('residents.id', $id)
            ->whereNull('residents.deleted_at')
            ->groupBy('residents.id');
        return $query->get();
    }

    /**
     * @param $codes
     * @param $companyId
     * @return \Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection
     */
    public function getResidenceFacilities($codes, $companyId)
    {
        return Resident::query()->where('company_id', $companyId)->whereIn('facility_code_resident_id', $codes)->get();
    }
    /**
     * @param $residentId
     * @return \Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection
     */
    public function getResidentById($residentId)
    {
        return DB::table('residents')
            ->join('facilities', 'residents.facility_id', '=', 'facilities.id')
            ->where('residents.company_id', Auth::user()->company_id)
            ->where('residents.resident_id', $residentId)
            ->select('residents.*', 'facilities.name as facility_name')
            ->whereNull('residents.deleted_at')
            ->get();
    }
}
