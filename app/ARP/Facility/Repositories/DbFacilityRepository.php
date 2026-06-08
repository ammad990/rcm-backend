<?php namespace App\ARP\Facility\Repositories;

use App\Models\Facility;
use App\Models\Company;
use App\Models\UserPermission;
use App\ARP\DbRepository;

use App\Traits\TableFilters;

use Auth;
use App\Helpers\ARPCache;

class DbFacilityRepository extends DbRepository implements FacilityRepository
{
    use TableFilters;

    /** @var  Facility $model */
    protected $model;

    public function __construct(Facility $model)
    {
        parent::__construct($model);
    }

    /**
     * @return Collection
     */
    public function fetchAllForCompany($filters = [])
    {
        $query = $this->model->where('company_id', Auth::user()->company_id);

        $this->searchByField($query, $filters, 'name', '', 'name');
        $this->filterByField($query, $filters, 'enabled', '', 'enabled');

        return $query->orderBy('name')->get();
    }

    /**
     * @param array $filters
     * @return mixed
     */
    public function fetchAllForRole($filters = [])
    {
        $user = Auth::user();
        $company_id = $user->company_id;
        $rootCacheKey = "FACILITIES_FOR_COMPANY_{$company_id}";
        $paramsKey = serialize([
            ...$filters,
            "user_id" => $user->id,
        ]);

        if (ARPCache::hexists($rootCacheKey, $paramsKey)) {
            return unserialize(ARPCache::hget($rootCacheKey, $paramsKey));
        }
        $permissions = $this->checkFacilityPermissions($user);
        if($permissions == UserPermission::FACILITY_TO_ALL) {
            $response = $this->fetchAllForCompany($filters);
        } else {
            $query = $user->facilities();
            $this->searchByField($query, $filters, 'name', '', 'name');
            $this->filterByField($query, $filters, 'enabled', '', 'enabled');
            $response = $query->orderBy('name')->distinct()->get();
        }
        ARPCache::hset($rootCacheKey, $paramsKey, serialize($response));
        return $response;
    }

    /**
     * @param array $where
     * @param array $data
     * @return mixed
     */
    public function updateOrCreate($where = [], $data = [])
    {
        return $this->model->updateOrCreate($where, $data);
    }

    /**
     * @param array $data
     * @return mixed|void
     */
    public function updateAll($facilitiesData = [])
    {
        foreach ($facilitiesData as $key => $facility){
           $this->model->find($facility['id'])->update($facility);
        }
    }

    /**
     * @param array $ids
     * @return mixed
     */
    public function getByIds($ids = [])
    {
        return $this->model->whereIn('id', $ids)->get();
    }
    /*
     * @return facility codes
     */
    public function getLegacyFacilities()
    {
        $company  = Company::query()->where('external_id', '=', 36)->first();
        $facilities = Facility::where('company_id', $company->id)->where('enabled',1)->get();
        $facilityCodes = [];
        foreach ($facilities as $facility) {
            $facilityCodes[] = $facility->code . '_' . $facility->code;
        }
        return $facilityCodes;
    }
    /*
     * @return Enabled facility codes
     */
    public function getEnabledFacilities($companyId)
    {
        return Facility::where('company_id', $companyId)
            ->where('enabled', Facility::FACILITY_ENABLED)
            ->pluck('id')
            ->toArray();
    }
}
