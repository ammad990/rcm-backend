<?php namespace App\ARP\Facility\Repositories;

use App\Models\FacilityUser;
use App\Models\User;
use App\ARP\DbRepository;

use Illuminate\Support\Facades\DB;
use Auth;

class DbFacilityUserRepository extends DbRepository implements FacilityUserRepository
{
    /** @var  Facility $model */
    protected $model;

    public function __construct(FacilityUser $model)
    {
        parent::__construct($model);
    }

    /**
     * @param array $facilityIds
     * @param $positionId
     * @return \Illuminate\Support\Collection
     */
    public function facilitiesWithPosition(array $facilityIds, $positionId)
    {
        $query = DB::table('facility_user')
            ->select('*',
                'facility_user.position_id',
                'facility_user.user_id')
            ->whereIn('facility_id', $facilityIds)
            ->where('position_id', $positionId);

        return $query->get();
    }

    /**
     * @param array $where
     * @return mixed
     */
    public function getWhereAll($where = [])
    {
        return FacilityUser::where($where)->get();
    }
    public function getFacilityUserDetails($ids = [])
    {
        return User::select(
            'users.id',
            'users.first_name', 
            'users.last_name', 
            'users.email',
            'role_user.role_id',
            'roles.name as role_name'
        )
        ->join('role_user', 'role_user.user_id', '=', 'users.id')
        ->join('roles', 'roles.id', '=', 'role_user.role_id')
        ->whereIn('users.id', $ids)
        ->orderBy('users.first_name', 'asc')
        ->groupBy('users.id', 'role_user.role_id', 'roles.name')
        ->get();
    }
}
