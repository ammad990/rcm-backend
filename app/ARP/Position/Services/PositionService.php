<?php
namespace App\ARP\Position\Services;

use App\Models\Position;
use App\Models\User;
use App\Models\Balance;
use App\Models\Facility;
use App\Models\Resident;
use App\ARP\Position\Repositories\PositionRepository;
use App\ARP\Facility\Repositories\FacilityRepository;
use App\ARP\Facility\Repositories\FacilityUserRepository;
use App\Models\CompanyRolePosition;
use App\Models\Role;
use Illuminate\Support\Facades\DB;
use Auth;
use Exception;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Arr;
use App\Helpers\ARPCache; 

class PositionService
{
    /**
     * @var PositionRepository
     */
    protected $positionRepository;

    /**
     * @var FacilityRepository
     */
    protected $facilityRepository;

    /**
     * @var FacilityUserRepository
     */
    protected $facilityUserRepository;

    /**
     * PositionService constructor.
     * @param PositionRepository $positionRepository
     */
    public function __construct(PositionRepository $positionRepository,
                                FacilityRepository $facilityRepository,
                                FacilityUserRepository $facilityUserRepository)
    {
        $this->positionRepository = $positionRepository;
        $this->facilityRepository = $facilityRepository;
        $this->facilityUserRepository = $facilityUserRepository;
    }

    /**
     * @return mixed
     */
    public function getPositionsWithFacilityUsers()
    {
        $companyId = Auth::user()->company_id;
        $cacheKey = "COMPANY_POSITIONS_{$companyId}";  


        if ($positions = ARPCache::get($cacheKey)) {
            return $positions;
        }


        $positions = $this->positionRepository->fetchAllForCompany();
        $facilities = $this->facilityRepository->fetchAllForCompany(['enabled'=>true]);
        $facilityIds = $facilities->pluck('id')->toArray();

        $positions->map(function ($position) use($facilities, $facilityIds) {
            $facilitiesWithPosition = $this->facilityUserRepository->facilitiesWithPosition($facilityIds, $position->position_id)->groupBy('facility_id');
            $position->facilities = collect();
            $facilities->map(function ($facility) use($facilitiesWithPosition, $position){
                $facilityCopy = $facility->replicate();
                $facilityCopy->id = $facility->id;
                $facilityCopy->users = $facilitiesWithPosition->has($facility->id) ? $facilitiesWithPosition->get($facility->id)->pluck('user_id') : collect();
                $position->facilities->push($facilityCopy);
            });
        });

        ARPCache::set($cacheKey, $positions);

        return $positions;
    }
    /**
     * @return mixed
     */
    public function getPositionTasks($filter) {
        $positions = $this->positionRepository->fetchAllForCompany();
        $facilityIds = $this->getFacilityIdsBasedOnType($filter);
        $leastTasks = $this->isLeastTasksType($filter['type']);
        $positions = $positions->filter(function ($position) use ($facilityIds, $leastTasks) {
            $facilitiesWithPosition = $this->facilityUserRepository
                ->facilitiesWithPosition($facilityIds, $position->position_id)
                ->groupBy('facility_id');
            if ($facilitiesWithPosition->isEmpty()) {
                return false;
            }
            $position->facilities = collect();
            return $this->populatePositionFacilities($position, $facilityIds, $facilitiesWithPosition);
        });
        return $positions;
    }

    private function getFacilityIdsBasedOnType($filter) {
        $type = $filter['type'];
        $id = $filter['id'];
        return match ($type) {
            'balance', 'bucket' => Balance::where('id', $id)->pluck('facility_id')->toArray(),
            'facility' => Facility::where('id', $id)->pluck('id')->toArray(),
            'payer' => Balance::where('payer_id', $id)->pluck('facility_id')->toArray(),
            'resident' => Resident::where('resident_id', $id)->where('company_id', Auth::user()->company_id)->pluck('facility_id')->toArray(),
            default => $this->facilityRepository->fetchAllForCompany(['enabled' => true])->pluck('id')->toArray(),
        };
    }

    private function isLeastTasksType($type) {
        return in_array($type, ['payer', 'payer_type', 'staff', 'company', 'resident']);
    }

    private function populatePositionFacilities($position, $facilityIds, $facilitiesWithPosition) {
        $this->clearPositionCaching();

        $facilities = Facility::whereIn('id', $facilityIds)->get();
        $company_id = Auth::user()->company_id;
        $leastUsers = [];
        $facilities->each(function ($facility) use ($facilitiesWithPosition, $position, $company_id, &$leastUsers) {
            $facilityPosition = $facilitiesWithPosition->get($facility->id);
            if (!$facilityPosition) return false;
            $facility->users = $facilityPosition->pluck('user_id');
            if (count($facility->users) == 0) {
                return false;
            }
            $facility->user_detail = $this->facilityUserRepository->getFacilityUserDetails($facility->users);
            $taskService = app('App\ARP\Task\Services\TaskService');
            $leastTaskUser = $taskService->getLeastTaskUser($position->position_id, $facility->id, $company_id);
            $leastUsers[] = [
                'facility_id' => $facility->id,
                'user' => $leastTaskUser,
                'detail' => $this->facilityUserRepository->getFacilityUserDetails([$leastTaskUser->user_id])
            ];
            $position->facilities->push($facility);
        });
        // Iterate $leastUsers to find the user with minimum task_count
        $minTaskCount = collect($leastUsers)->min('user.task_count');
        $userWithMinimumTasks = collect($leastUsers)->firstWhere('user.task_count', $minTaskCount);
        if($userWithMinimumTasks) {
            $position->user_with_least_tasks = $userWithMinimumTasks['detail'];
            $position->position_facility_id = $userWithMinimumTasks['facility_id'];
        }
        return !$position->facilities->isEmpty();
    }
    public function getPositionsWithFacilityUsersForReport()
    {
        $data = $this->getPositionsWithFacilityUsers();
        $data->map(function ($position){
            $position->facilities->map(function ($facility){
                $users = User::select('first_name','last_name')->whereIn('id',$facility->users)->get()->toArray();
                $users = array_map(function ($item){ return implode(' ',$item);}, $users);
                $facility->users = implode(', ', $users);
            });
        });
        return $data;
    }

    /**
     * @param $positions
     */
    public function attachUsers($positions)
    {
        $this->clearPositionCaching();
        foreach ($positions['positions'] as $positionData){
            $position = Auth::user()->company->positions()->firstWhere(['position_id' => $positionData['position_id']]);
            foreach($positionData['facilities'] as $facilityData){
                !Arr::has($facilityData, 'users') ? : $facilityData['users'] = array_unique($facilityData['users']);
                $syncArray = [];
                if( Arr::has($facilityData, 'users') && count($facilityData['users'])) {
                    if($position->pivot->one_per_facility){
                        $syncArray[array_slice($facilityData['users'],0,1)[0]] = ['facility_id' => $facilityData['facility_id']];
                    } else {
                        foreach ($facilityData['users'] as $userId) {
                            $syncArray[$userId] = ['facility_id' => $facilityData['facility_id']];
                        }
                    }
                }
                Position::find($position->id)->users()->withPivotValue('facility_id', $facilityData['facility_id'])->sync($syncArray);
            }
        }
    }

    /**
     * There is a positions table and company position table. 
     * A company is linked to positions through the company position table. 
     * When adding a new company position, we check if there is already a position existing with that name, else we create a new one
     */
    public function createCompanyPosition($data, $roles=[]){
        $this->clearPositionCaching();

        $position = $this->positionRepository->getWhere(['name' => $data['name']]);
        if(!$position){
            $position = $this->positionRepository->createNew($data);
            $this->positionRepository->save($position);
        }
        $this->positionRepository->createCompanyPosition($position, auth()->user()->company_id);

        foreach($roles as $role){
            CompanyRolePosition::create([
                'role_id' => $role->id,
                'company_id' => auth()->user()->company_id, 
                'position_id' => $position->id
            ]);
        }

        
        return $position;
    }

    /**
     * We delete the company position, not the actual position
     * Delete Company Position
     */
    public function destroyPosition(Position $position){
        try {
            $this->clearPositionCaching();
            $this->positionRepository->deleteCompanyPosition($position, auth()->user()->company_id);
        } catch (Exception $e) {
            throw new HttpResponseException(response()
                ->json(['message' => __('error.server_error')], 500));
        }
    }


    /**
     * We update the company position, not the actual position
     */
    public function updatePosition(Position $position, $data){
        try {
            $this->clearPositionCaching();


            $this->positionRepository->updateCompanyPosition($position, auth()->user()->company_id,  $data);
        } catch (Exception $e) {
            \Log::info($e);
            throw new HttpResponseException(response()
                ->json(['message' => __('error.server_error')], 500));
        }
    }

    private function clearPositionCaching()
    {
        try {
            $companyId = Auth::user()?->company_id;
            ARPCache::forget( "COMPANY_POSITIONS_{$companyId}", );
        } catch (Exception $e) {
            \Log::info($e);
        }
    }
}
