<?php namespace App\ARP\Position\Repositories;

use App\Models\Position;

use App\ARP\DbRepository;
use App\Models\CompanyPosition;
use App\Models\CompanyRolePosition;
use App\Models\TaskOwnerRule;


use App\Traits\TableFilters;

use Illuminate\Support\Facades\DB;

class DbPositionRepository extends DbRepository implements PositionRepository
{
    use TableFilters;

    /** @var  Position $model */
    protected $model;

    /**
     * DbPositionRepository constructor.
     * @param Position $model
     */
    public function __construct(Position $model)
    {
        parent::__construct($model);
    }


    /**
     * @return \Illuminate\Support\Collection
     */
    public function fetchAllForCompany()
    {
        $query = DB::table('company_position')
            ->select(
                'company_position.position_id as position_id',
                'company_position.name as position_name',
                'company_position.one_per_facility as position_one_per_facility',
                'company_position.required_per_facility as position_required_per_facility'
            );
        $this->filterByCompany($query, false, 'company_position');
        $query->orderBy('company_position.name');
        return $query->get();
    }

    public function createCompanyPosition(Position $position, $company_id){
        $companyPosition = CompanyPosition::create([
            'position_id' => $position->id, 
            'position_name' => $position->name, 
            'one_per_facility' => $position->one_per_facility,
            'required_per_facility' => $position->required_per_facility,
            'company_id' => $company_id,
            'name' => $position->name
        ]);

        return $companyPosition;
    }

    public function deleteCompanyPosition(Position $position, $company_id)
    {
        $companyPosition = CompanyPosition::where(['company_id' => $company_id, 'position_id' => $position->id]);
        $companyPosition->delete();


        $companyRolePosition = CompanyRolePosition::where(['company_id' => $company_id, 'position_id' => $position->id]);
        $companyRolePosition->delete();
    }

    public function updateCompanyPosition(Position $position, $company_id, $data)
    {
        $companyPosition = CompanyPosition::where(['company_id' => $company_id, 'position_id' => $position->id]);
        $companyPosition->update($data);
        //Updating Position Name
        $psotionName = $this->updatePosition($position->id, $companyPosition);
        $this->updateTaskOwnerRuleName($position->id, $company_id, $psotionName);
    }
    public function updatePosition($positionId, $companyPosition)
    {
        $companyPositions =  $companyPosition->first();
        if($companyPosition){
            $position = Position::where('id', $positionId)->first();
            if($position){
                $name = $companyPosition->first()->name;
                $position->update(['name' => $name]);
                return $name;
            }
        }
    }
    public function updateTaskOwnerRuleName($positionId, $companyId, $name)
    {
            $rule = TaskOwnerRule::where('company_id', $companyId)
                ->where('owner_id', $positionId)->first();
            if($rule){
                $rule->update(['name' => $name]);
            }
    }
}
