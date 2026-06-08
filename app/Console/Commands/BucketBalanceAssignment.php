<?php

namespace App\Console\Commands;

use App\ARP\Import\Services\Imports\AbstractImport;
use App\Models\Workflow;
use App\Models\WorkflowTemplate;
use App\Models\WorkflowBucket;
use App\Models\Resident;
use App\ARP\Workflow\Repositories\WorkflowRepository;
use App\ARP\Task\Services\TaskService;
use Illuminate\Console\Command;

class BucketBalanceAssignment extends Command
{
    const WORKFLOW_TEMPLATE_CODE = 300;
    const WORKFLOW_ASSIGN_CODE = 361;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:BucketBalanceAssignment';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command will fix wrong assignment of balances and buckets';

    protected $workflowRepository;
    protected $taskService;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(WorkflowRepository $workflowRepository, TaskService $taskService)
    {
        parent::__construct();
        $this->workflowRepository = $workflowRepository;
        $this->taskService = $taskService;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        AbstractImport::authSystem();
        $workflowTemplate = WorkflowTemplate::query()->where('code', '=', self::WORKFLOW_TEMPLATE_CODE)->first();  
        $workflowTemplateAssign = WorkflowTemplate::query()->where('code', '=', self::WORKFLOW_ASSIGN_CODE)->first();        
        
        if($workflowTemplate->attached_to =="Balance"){
            $workfows = Workflow::where('workflow_template_id', $workflowTemplate->id)->get();
            if($workfows){
                foreach($workfows as $workflow){
                    if($workflow->bucket_id){
                        $bucket_id = $workflow->bucket_id;
                        $buckets = WorkflowBucket::where('id', $bucket_id)->first();
                        $balance_id = $buckets->balance_id;
                        $workflowData = [
                            'name' => $workflowTemplateAssign->name,
                            'description' => $workflow->detail,
                            'color' => $workflow->color,
                            'email_sent' => $workflow->email_sent,
                            'workflow_template_id' => $workflowTemplateAssign->id,
                            'company_id' => $workflow->company_id,
                            'resident_id' => $workflow->resident_id,
                            'bucket_id' => $workflow->bucket_id,
                            'balance_id' => null,
                            ];
                    if($workflowTemplateAssign->attached_to =="Bucket"){
                        $save = $this->workflowRepository->createNew($workflowData);
                        $this->workflowRepository->save($save);
                        $taskTemplates = $workflowTemplateAssign->taskTemplates()->get();
                        if($taskTemplates->count()){
                            $resident = Resident::where('id', $workflow->resident_id)->first();

            $this->taskService->assignTasksToWorkflow($resident->facility_id, $workflowTemplateAssign->creator_id, $save, $taskTemplates);
        }
                    }
                    $workflow->tasks()->delete();
                    $workflow->forceDelete();   
                }
                }            
                }
            
        }
    }
}
