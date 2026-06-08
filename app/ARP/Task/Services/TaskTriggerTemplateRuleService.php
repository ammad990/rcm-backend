<?php
namespace App\ARP\Task\Services;

use App\ARP\Task\Repositories\TaskStatusesRepository;
use App\ARP\Task\Repositories\TaskTriggerTemplateRuleRepository;
use App\Traits\TableFilters;
use App\Models\Task;
use App\Models\TaskStatuses;
use App\Models\TaskTriggerTemplateRule;

use Carbon\Carbon;
use Auth;
use DB;
use Illuminate\Support\Facades\Artisan;

class TaskTriggerTemplateRuleService
{
    use TableFilters;
    protected $taskRepository;
    protected $ruleMatached;
    protected $workflow;
    protected $rules;
    protected $taskData;

    /**
     * TaskStatusesService constructor.
     * @param TaskStatusesRepository $taskTriggerTemplateRuleRepository
     */
    public function __construct()
    {

    }

    /*
    *Params
    *taskTemplate, $workflow, $taskRules
    *Output
    *Boolean with details
    */
    public function taskTriggerRulesMatch($taskData, $workflow, $rules){
    if(!$rules){
        return ['status' => true, 'detail' => $this->ruleMatached];
    }
    $rules = json_decode($rules);
    $this->ruleMatached = [];
    $this->workflow = $workflow;
    $this->rules = $rules;
    $this->taskData = $taskData;
    $match = true;
    foreach($this->rules as $rule){
        $this->checkTaskTriggerRules($rule->type, $rule);
    }       
    foreach($this->ruleMatached as $match){
        if($match && !$match['status']){
            $match = false;
        }
    }
    return ['status' => $match, 'detail' => $this->ruleMatached];       
    }
       
    public function checkTaskTriggerRules($type, $rule){
        switch($type){
            case TaskTriggerTemplateRule::TRIGGER_DAYS_TYPE:
                $this->checkDaysDifferences($rule);
                break;
            case TaskTriggerTemplateRule::TRIGGER_STATUS_TYPE:
                $this->checkStatusRule($rule);  
                break;
            default:
                $this->setRuleStatus(['status' => true, 'detail' => []]);
                break;     
        }
    }
    /* 
    * Method to check two dates difference in no of days
    */
    public function checkDaysDifferences($rule){
        $diffInDays = Carbon::parse($this->workflow->created_at)->diffInDays(Carbon::now());
        $days = $rule->triggerDays;
        if($diffInDays < $rule->triggerDays) {
            $this->setRuleStatus(['status' => false, 'reason' => "No of days {$days} not matched"]);
        }
    }
    public function checkStatusRule($rule){
        $order = $rule->taskItem;
        $task = Task::where('workflow_id', $this->workflow->id)->where('order', $order)->orderBy('id', 'desc')->first();
        if (!$task || $task->status !== $rule->status) {
            $this->setRuleStatus(['status' => false, 'reason' => "Task Item {$order} not matched"]);
        }
    }
    public function setRuleStatus($status){
        $this->ruleMatached [] = $status;
    }
    /* 
    * Method to check update task_trigger_template_rule table
    */
    public function updateTaskTriggerQueue($taskData, $workflowId, $detail){
        $taskId = $taskData['task_template_id'];
        $taskTemplateRule = TaskTriggerTemplateRule::where('task_id', $taskId)->where('workflow_id', $workflowId)->first();
        if(!$taskTemplateRule){
            $taskTemplateRule = new TaskTriggerTemplateRule();
        }
        $taskTemplateRule->task_id = $taskId;
        $taskTemplateRule->workflow_id = $workflowId;
        $taskTemplateRule->detail = json_encode($detail);
        $taskTemplateRule->task_details = json_encode($taskData);
        $taskTemplateRule->save();
    }
    /*
    * Method to check task_trigger_template_rule against worklfow id in queue table
    */
    public function taskTriggerByWorkflow($workflowId){
        if($workflowId){
            Artisan::call('run:TaskTemplateTriggerRules --param='.$workflowId);
        }
    }
}