<?php

namespace App\Console\Commands;

use App\Models\Workflow;
use App\Models\WorkflowTemplate;
use Illuminate\Console\Command;

class DevDeleteWorkflows extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'delete:workflows {templateCode : The workflow template code}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command will delete duplicate records for a given workflow template code';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $templateCode = $this->argument('templateCode');

        $workflowTemplate = WorkflowTemplate::query()
            ->where('code', '=', $templateCode)
            ->first();

        if (!$workflowTemplate) {
            $this->error("No workflow template found with code {$templateCode}");
            return 1;
        }

        $workfows = Workflow::where('workflow_template_id', $workflowTemplate->id)->get();
        $workfowsByResident = $workfows->groupBy('resident_id');

        $workfowsByResident->each(function ($workflows) {
            if ($workflows->count() > 1) {
                $workflows = $workflows->sortBy('id');
                $workflows->each(function ($workflow, $key) {
                    if ($key > 0) {
                        $workflow->tasks()->delete();
                        $workflow->forceDelete();
                    }
                });
            }
        });

        $this->info("Duplicate workflows for template code {$templateCode} have been deleted.");

        return 0;
    }
}
