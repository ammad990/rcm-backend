<?php
namespace App\ARP\Facility\Services;

use App\Models\Facility;

use App\ARP\Facility\Repositories\FacilityRepository;

use App\Traits\TableFilters;

use Illuminate\Support\Arr;

class FacilityService
{
    use TableFilters;

    /**
     * @var FacilityRepository
     */
    private $facilityRepository;

    /**
     * FacilityUserService constructor.
     *
     * @param FacilityRepository $facilityRepository
     */
    public function __construct(FacilityRepository $facilityRepository)
    {
        $this->facilityRepository = $facilityRepository;
    }

    /**
     * @param array $filters
     * @return mixed
     */
    public function getFacilities($filters = [])
    {

        $filters = $this->prepareFilters($filters);
        return  Arr::has($filters, 'all') && (int)$filters['all'] === 1 ?
            $this->facilityRepository->fetchAllForCompany($filters) :
            $this->facilityRepository->fetchAllForRole($filters);
    }

    public function updateFacilitiesNotesAllowed($facilities){
        foreach ($facilities as $key => $facility){
            $facilities[$key] = array_intersect_key($facility, array_flip(['id', 'npi', 'tax_id', 'address', 'enabled']));
        }
        $this->facilityRepository->updateAll($facilities);
        return Facility::whereIn('id', Arr::pluck($facilities, 'id'))->get();
    }
    public function getEnabledFacilities($companyId)
    {
        return $this->facilityRepository->getEnabledFacilities($companyId);
    }
}
