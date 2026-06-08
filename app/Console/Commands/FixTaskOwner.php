<?php

namespace App\Console\Commands;

use App\Models\Workflow;
use App\Models\WorkflowTemplate;
use App\Models\FacilityUser;
use App\Models\Task;
use Illuminate\Console\Command;

class FixTaskOwner extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'trigger:fixTaskOwner {taskName} {template_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command will fix Tasks owners';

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
     * @return int
     */
    public function handle()
    {
       $taskName = $this->argument('taskName');
       $template_id = $this->argument('template_id');
        $results = Workflow::select('workflows.id', 'tasks.id as task_id', 'tasks.name', 'tasks.owner_id', 'tasks.task_template_id', 'tasks.resident_id', 'residents.facility_id', 'task_templates.owner_rule_id', 'task_owner_rules.owner_id')
    ->join('tasks', 'tasks.workflow_id', '=', 'workflows.id')
    ->join('residents', 'residents.id', '=', 'tasks.resident_id')
    ->join('task_templates', 'tasks.task_template_id', '=', 'task_templates.id')
    ->join('task_owner_rules', 'task_owner_rules.id', '=', 'task_templates.owner_rule_id')
    ->where('workflows.workflow_template_id', '=', $template_id)
    ->where('tasks.name', '=', $taskName)
    ->get();
        foreach($results as $result) {           
                $facilityUser = FacilityUser::where('facility_id', $result->facility_id)->where('position_id', $result->owner_id)->first();
                if($facilityUser){
                    $userId = $facilityUser->user_id;
                    $task = Task::where('id', $result->task_id)->get();
                    Task::find($result->task_id)->update(['owner_id' => $userId]);
                }
        }
    }
}
