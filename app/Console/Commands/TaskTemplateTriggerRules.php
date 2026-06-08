<?php

namespace App\Console\Commands;


use App\ARP\Workflow\Services\WorkflowTemplateService;
use App\ARP\Task\Services\TaskTriggerTemplateRuleService;
use App\ARP\Task\Services\TaskStatusesService;
use App\ARP\Task\Services\TaskService;

use App\Models\Task;
use App\Models\TaskTemplate;
use App\Models\Workflow;
use App\Models\TaskTriggerTemplateRule;
use App\Models\WorkflowTemplate;
use App\Models\WorkflowBucket;
use App\Models\User;
use App\Models\Resident;
use App\Models\Log as LogModel;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Auth;
use App\ARP\Import\Services\Imports\AbstractImport;

class TaskTemplateTriggerRules extends Command
{


    /** @var WorkflowService $workflowService */
    protected $workflowTemplateService;
    /** @var WorkflowService $workflowService */
    protected $taskTriggerTemplateRuleService;
    /**
     * @var TaskStatusesService
     */
    protected $taskStatusesService;
    /**
     * @var TaskService
     */
    protected $taskService;

    /**
    * The name and signature of the console command.
    *
    * @var string
    */
    protected $signature = 'run:TaskTemplateTriggerRules {--param=}';

   /**
    * The console command description.
    *
    * @var string
    */
   protected $description = 'This will check any tasks in queue from task template rules';


   /**
    * Create a new command instance.
    *
    * @return void
    */
    public function __construct(
        WorkflowTemplateService $workflowTemplateService, 
        TaskTriggerTemplateRuleService $taskTriggerTemplateRuleService,
        TaskStatusesService $taskStatusesService,
        TaskService $taskService
    )
    {
        parent::__construct();
        $this->workflowTemplateService = $workflowTemplateService;
        $this->taskTriggerTemplateRuleService = $taskTriggerTemplateRuleService;
        $this->taskStatusesService = $taskStatusesService;
        $this->taskService = $taskService;
    }

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {

        $taskWorkflowId = null;
        /*
        * We need to show Task created by System
        * For all Tasks in the Queue
        */
        $systemUser = $this->taskService->getSystemUser();
        $chunk = 500;
        if(!empty($this->option('param'))){
            $taskWorkflowId = $this->option('param');
            $chunkCount = TaskTriggerTemplateRule::where('workflow_id', $taskWorkflowId);
            if($chunkCount->count() > 0){
                $chunk = $chunkCount->count();
            }
        }else{
            AbstractImport::authSystem();
        }


        $tasks = TaskTriggerTemplateRule::select(
            'task_trigger_template_rule.task_id',
            'task_trigger_template_rule.workflow_id',
            'task_trigger_template_rule.task_details',
            'task_template.*',
        )
        ->from('task_trigger_template_rule')
        ->join('task_templates as task_template', function ($join) {
            $join->on('task_trigger_template_rule.task_id', '=', 'task_template.id');
            })
        ->join('workflows', 'task_trigger_template_rule.workflow_id', '=', 'workflows.id')
        ->whereNull('workflows.deleted_at')
        ->whereNull('task_template.deleted_at');

        if($taskWorkflowId){
            $tasks->where('task_trigger_template_rule.workflow_id', $taskWorkflowId);
        }

        $tasks->chunk($chunk, function ($data) use ($systemUser) {
        foreach($data as $task){

            $facilityId = null;
            $workflow = Workflow::where('id', $task->workflow_id)->first();
            if(!$workflow) {
                continue;
            }
            $bucket = null;
            if($workflow->bucket_id) {
                $bucket = WorkflowBucket::find($workflow->bucket_id);
            }
            $taskDetails = json_decode($task->task_details);

            if(isset($taskDetails->facility_id)) {
                $facilityId = $taskDetails->facility_id;
            } else {
                $resident = Resident::where('id', $workflow->resident->id)
                            ->where('company_id', $workflow->company_id)->first();
                if($resident) {
                    $facilityId = $resident->facility_id;
                }
            }
            $bucketNameCurrent = $this->taskService->getBucketName($taskDetails, $bucket);
            $ownerId = $this->taskService->getOwnerId($workflow, $facilityId, $task->id);
            $taskData = [
                'name' => $task->name,
                'description' => $task->description,
                'status' => $taskDetails->status,
                'due_date' => $this->taskService->calculateDueDate($workflow->created_at, $task),
                'order' => $task->order,
                'user_id' => $systemUser->id,
                'owner_id' => $ownerId ? $ownerId : $taskDetails->owner_id,
                'resident_id' => $workflow->resident_id ?? null,
                'balance_id' => $bucket ? $bucket->balance_id : $workflow->balance_id,
                'workflow_id' => $workflow->id,
                'task_template_id' => $task->id,
                'facility_id' => $facilityId,
                'company_id' => $workflow->company_id ?? null,
                'payer_id' =>   $workflow->payer_id ?? null,
                'payer_type_id' =>   $workflow->payer_type_id ?? null,
                'staff_id' =>   $workflow->staff_id ?? null,
                'bucket_name' => $taskDetails->bucket_name ?? null,
                'bucket_name_current' => $bucketNameCurrent,
                'association' => $taskDetails->association ?? null,
                'association_label' => $this->taskService->getAssociation($taskDetails, $bucketNameCurrent),
            ];
            $trigger_rule_matched = $this->taskTriggerTemplateRuleService->taskTriggerRulesMatch($taskData, $workflow, $task->trigger_rules);
            if($trigger_rule_matched['status']){
                $taskTriggerObject = TaskTriggerTemplateRule::where('task_id', $task->task_id)->where('workflow_id', $workflow->id)->first();
                // This will check again the deleted_at in the task_trigger_template_rule table and prevent duplicate task creation.
                if($taskTriggerObject) {
                    $this->taskService->setSystemAsUser($systemUser->id);
                    $this->addWorkflowLogs($workflow);
                    $this->taskService->createTask($taskData, false);
                    $taskTriggerObject->update(['date_trigger' => Carbon::now()]);
                    $taskTriggerObject->delete();
                }
            }else{
                $taskId = $task->task_id;
                $workflowId = $workflow->id;
                $this->taskTriggerTemplateRuleService->updateTaskTriggerQueue($taskData, $workflowId, $trigger_rule_matched['detail']);    
            }
        }
    });
    }
    public function addWorkflowLogs($workflow){
        $template = WorkflowTemplate::where('id', $workflow->workflow_template_id)->first();
        if ($template->attached_to === WorkflowTemplate::ATTACHED_TO_FACILITY) {
            $this->taskService->prepareAdditionalTaskData(WorkflowTemplate::ATTACHED_TO_FACILITY, LogModel::EVENT_CREATE);
        } else if ($template->attached_to === WorkflowTemplate::ATTACHED_TO_PAYER) {
            $this->taskService->prepareAdditionalTaskData(WorkflowTemplate::ATTACHED_TO_PAYER, LogModel::EVENT_CREATE);
        } else if ($template->attached_to === WorkflowTemplate::ATTACHED_TO_BUCKET) {
            $period = WorkflowBucket::where('id' , $workflow->bucket_id)->first();
            $this->taskService->prepareAdditionalTaskData(WorkflowTemplate::ATTACHED_TO_BUCKET, LogModel::EVENT_CREATE, $period = $period->bucket_name_current);
        } else if ($template->attached_to === WorkflowTemplate::ATTACHED_TO_PAYERTYPE) {
            $this->taskService->prepareAdditionalTaskData(WorkflowTemplate::ATTACHED_TO_PAYERTYPE, LogModel::EVENT_CREATE);
        } else if ($template->attached_to === WorkflowTemplate::ATTACHED_TO_STAFF) {
            $this->taskService->prepareAdditionalTaskData(WorkflowTemplate::ATTACHED_TO_STAFF, LogModel::EVENT_CREATE);
        } else if ($template->attached_to === WorkflowTemplate::ATTACHED_TO_RESIDENT) {
            $this->taskService->prepareAdditionalTaskData(WorkflowTemplate::ATTACHED_TO_RESIDENT, LogModel::EVENT_CREATE);
        } else if ($template->attached_to === WorkflowTemplate::ATTACHED_TO_BALANCE) {
            $this->taskService->prepareAdditionalTaskData(WorkflowTemplate::ATTACHED_TO_BALANCE, LogModel::EVENT_CREATE);
        } else if ($template->attached_to === WorkflowTemplate::ATTACHED_TO_COMPANY) {
            $this->taskService->prepareAdditionalTaskData(WorkflowTemplate::ATTACHED_TO_COMPANY, LogModel::EVENT_CREATE);
        }
    }
    
}