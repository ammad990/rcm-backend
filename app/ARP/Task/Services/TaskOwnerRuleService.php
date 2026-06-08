<?php
namespace App\ARP\Task\Services;

use App\Models\TaskOwnerRule;

use App\Models\CompanyTaskOwnerRule;

use App\ARP\Task\Repositories\TaskOwnerRuleRepository;
use App\ARP\ChangeLog\Services\ChangeLogService;

use App\Traits\TableFilters;
use App\Events\UpdatedTaskOwnerRuleEvent;
use App\Models\CompanyPosition;
use App\Models\User;
use Auth;
use Illuminate\Support\Arr;
use DB;
use Cache;

class TaskOwnerRuleService
{
    use TableFilters;

    /**
     * @var TaskRepository
     */
    protected $taskOwnerRuleRepository;

    /**
     * @var ChangeLogService
     */
    protected $changeLogService;

    /**
     * TaskOwnerRuleService constructor.
     * @param TaskOwnerRuleRepository $taskOwnerRuleRepository
     */
    public function __construct(TaskOwnerRuleRepository $taskOwnerRuleRepository,
                                ChangeLogService $changeLogService)
    {
        $this->taskOwnerRuleRepository = $taskOwnerRuleRepository;
        $this->changeLogService = $changeLogService;
    }

    /**
     * @param array $filters
     * @return mixed
     */
    public function getOwnerRules($filters = [])
    {
        $filters = $this->prepareFilters($filters);
        return $this->taskOwnerRuleRepository->fetchAll($filters);
    }

    /**
     * @param $data
     * @return mixed
     */
    public function createOwnerRule($data)
    {
        if(isset($data['owner_type']) && in_array($data['owner_type'], ['user', 'position'])){
            $existingOwnerRule = TaskOwnerRule::where(['owner_id' => $data['owner_id'], 'owner_type'=>$data['owner_type'], 'company_id' => Auth::user()->company_id])->first(); 

            if($existingOwnerRule){
                return $existingOwnerRule;
            }
        }

        $rule = !empty($data['rule']) ? $data['rule'] : $this->createSimpleRule($data);

        $awaiting_implementation = array_intersect_key($data, array_flip(['name', 'report_id', 'new_rule']));

        $taskOwnerRuleData = [
            'name' => $data['name'],
            'report_id' => Arr::has($data, 'report_id') ? $data['report_id'] : null,
            'awaiting_implementation' => !$rule ? $awaiting_implementation : null ,
            'company_id' => Auth::user()->company_id,
            'code' => TaskOwnerRule::max('code')+1,
            'editor_id' => Auth::user()->id,
            'owner_type' => Arr::has($data, 'owner_type') ? $data['owner_type'] : 'custom',
            'owner_id' => Arr::has($data, 'owner_id') ? $data['owner_id'] : null,
            'rule' => $rule, 
            'current_rule' => Arr::has($data, 'current_rule') ? $data['current_rule'] : null
        ];

        $taskOwnerRule = TaskOwnerRule::create($taskOwnerRuleData);
        $this->changeLogService->createChangeLog($taskOwnerRule, 'create', $taskOwnerRuleData);

        return $taskOwnerRule;
    }
    /**
     * @param $taskOwnerRule
     * @param $data
     * @return mixed
     */
    public function updateOwnerRule($taskOwnerRule, $data)
    {
        $taskOwnerRuleNewData = [];
        $awaiting_implementation = array_intersect_key($data, array_flip(['report_id', 'name', 'new_rule']));
        $awaiting_implementation == $taskOwnerRule->awaiting_implementation ? : $taskOwnerRuleNewData['awaiting_implementation'] = $awaiting_implementation;
        $taskOwnerRule->editor_id == Auth::user()->id ? : $taskOwnerRuleNewData['editor_id'] = Auth::user()->id;

        if(count($taskOwnerRuleNewData) > 1 || (count($taskOwnerRuleNewData) == 1 && !Arr::has($taskOwnerRuleNewData, 'editor_id') )){
            $taskOwnerRuleOldData = $taskOwnerRule->replicate();
            $taskOwnerRule->update($taskOwnerRuleNewData);
            $this->changeLogService->createChangeLog($taskOwnerRule, 'update', $taskOwnerRuleNewData, $taskOwnerRuleOldData);

            event(new UpdatedTaskOwnerRuleEvent($taskOwnerRule));
        };

        return $taskOwnerRule;
    }

    public function createSimplePositionRule($position_id){
        $position = CompanyPosition::find($position_id); 
        if($position){
            return '{
                        "if": [
                            {
                                "rule": "AND",
                                "then": {
                                    "positions": [
                                        '. $position->name .'
                                    ]
                                },
                                "conditions": []
                            }
                        ]
                    }';
        }

        return null;
    }

    public function createSimpleUserRule($user_id){
        $user = User::find($user_id); 
        if($user){
            return '{
                "if": {
                    "rule": "AND",
                    "then": {
                        "emails": [
                            '.$user->email.'
                        ]
                    },
                    "conditions": []
                }
            }';
        }

        return null;
    }

    /**
     * TODO
     * This function will be used to create simple rule from custom rules. 
     * We shall make use regex to identify and map the text to a valid rule
     */
    public function createSimpleCustomRule(){
        return null;
    }

    public function createSimpleRule($data){

        if(isset($data['owner_id']) && isset($data['owner_type'])){
            switch($data['owner_type']){
                case TaskOwnerRule::$ownerTypesPosition: 
                    return $this->createSimplePositionRule($data['owner_id']);
                break;

                case TaskOwnerRule::$ownerTypesUser: 
                    return $this->createSimpleUserRule($data['owner_id']);
                break;
            }
        }

        return $this->createSimpleCustomRule($data);
    }
}
