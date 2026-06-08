<?php

namespace App\Console\Commands;

use App\Models\TaskTemplate;
use App\Models\WorkflowTemplate;
use App\Models\Workflow;
use App\Models\Task;
use App\Models\Resident;

use Illuminate\Console\Command;

class DevDemoCompanyFixCountTasks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:UpdateDemoCompanyTasks';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $companyId = 5;
        $workflowTemplates = WorkflowTemplate::where(['company_id' => $companyId, 'deleted_at' => null])->get();
        $workflowTemplates->each(function ($workflowTemplate) use($companyId){
            $taskTemplates = TaskTemplate::where(['workflow_template_id' => $workflowTemplate->id, 'deleted_at' => null]);

            if($taskTemplates->count()){
                $workflows = Workflow::where(['company_id' => $companyId, 'workflow_template_id' => $workflowTemplate->id])->get();
                $workflows->each(function ($workflow)use($taskTemplates, $workflowTemplate){
                    $taskTemplates->each(function ($taskTemplate) use($workflow, $workflowTemplate){
                        $task = Task::firstWhere(['workflow_id' => $workflow->id, 'task_template_id'=> $taskTemplate->id]);
                        if($task){
                            $task->update(['name' => $taskTemplate->name, 'order' => $taskTemplate->order]);
                        } else {
                            dump($workflowTemplate->name);
                            dump($taskTemplate->id);
                            $resident = Resident::find($workflow->resident_id);
                            $taskTemplates = collect();
                            $taskTemplates->push($taskTemplate);
                            App('App\ARP\Task\Services\TaskService')->assignTasksToWorkflow($resident->facility_id, $workflowTemplate->creator_id, $workflow, $taskTemplates);
                        }
                    });

                });
            }
        });
    }
}
