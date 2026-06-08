<?php
namespace App\ARP\Facility\Services;


use App\ARP\Facility\Repositories\FacilityRepository;
use App\ARP\Facility\Repositories\FacilityUserRepository;
use App\ARP\Position\Repositories\PositionRepository;
use DB;
use Illuminate\Support\Facades\Log;


class FacilityUserService
{
    /**
     * @var FacilityRepository
     */
    private $facilityRepository;

    /**
     * @var FacilityUserRepository
     */
    private $facilityUserRepository;

    /**
     * @var PositionRepository
     */
    private $positionRepository;

    /**
     * FacilityUserService constructor.
     *
     * @param FacilityRepository $facilityRepository
     * @param FacilityUserRepository $facilityUserRepository
     * @param PositionRepository $positionRepository
     */
    public function __construct(FacilityRepository $facilityRepository,
                                FacilityUserRepository $facilityUserRepository,
                                PositionRepository $positionRepository)
    {
        $this->facilityRepository = $facilityRepository;
        $this->facilityUserRepository = $facilityUserRepository;
        $this->positionRepository = $positionRepository;

    }

    /**
     * @param $user
     * @param $positions
     */
    public function userSyncFacility($user, $positions)
    {
        $user->facilities()->detach();
        foreach ($positions as $position){
            $syncArray = [];
            foreach ($position['facilities'] as $facility) {
                $syncArray[$facility] = ['position_id' => $position['position_id']];
            }
            $user->facilities()->attach($syncArray);
        }
    }

    public function getUsersByPositionForFacility($facilityId, $positionName, $positionId)
    {
        if($positionId){
           return $this->facilityUserRepository->getWhereAll(['facility_id' => $facilityId, 'position_id' => $positionId]);
        }else{
            $position = $this->positionRepository->getBy('name', $positionName);
        return $this->facilityUserRepository->getWhereAll(['facility_id' => $facilityId, 'position_id' => $position->id]);
        }
    }
    /**
     * Retrieve the facility ID associated with a user within a company.
     * @param int $userId
     * @param int $companyId
     * @return int|null
     */
    public function getFacilityByUserId($userId, $companyId) {
        return  DB::table('facility_user as fu')
            ->join('facilities as f', 'fu.facility_id', '=', 'f.id')
            ->where('f.company_id', $companyId)
            ->where('f.enabled', 1)
            ->where('fu.user_id', $userId)
            ->value('fu.facility_id');
    }
}
