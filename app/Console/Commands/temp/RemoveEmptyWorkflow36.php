<?php

namespace App\Console\Commands\temp;

use App\Models\Company;
use App\Models\Workflow;
use Illuminate\Console\Command;

class RemoveEmptyWorkflow36 extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'remove:EmptyWorkflow36';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command will remove workflows if there is no tasks for company 36';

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
        $company = Company::where('external_id', 36)->first();
        $output = collect();

        Workflow::where('company_id', $company->id)
            ->with(['template.taskTemplates', 'tasks', 'resident'])
            ->lazyById()
            ->each(function ($workflow) use ($output) {
                if ($workflow->template->taskTemplates->count() > 0 && $workflow->tasks->count() === 0) {
                    $output->push([
                        'workflow_id' => $workflow->id,
                        'patient' => $workflow->resident ? $workflow->resident->resident_id : null,
                        'template_id' => $workflow->template_id,
                        'template_name' => $workflow->template->name,
                        'template_tasks' => json_encode($workflow->template->taskTemplates->pluck('name')->toArray()),
                        'workflow_tasks' => json_encode($workflow->tasks->pluck('name')->toArray()),
                    ]);
                    $workflow->delete();
                } else if ($workflow->tasks->count() > 0 && $workflow->tasks->pluck('state')->every(fn($state) => $state == 0)) {
                    $output->push([
                        'workflow_id' => $workflow->id,
                        'patient' => $workflow->resident ? $workflow->resident->resident_id : null,
                        'template_id' => $workflow->template_id,
                        'template_name' => $workflow->template->name,
                        'template_tasks' => json_encode($workflow->template->taskTemplates->pluck('name')->toArray()),
                        'workflow_tasks' => json_encode($workflow->tasks->pluck('name')->toArray()),
                    ]);
                    $workflow->delete();
                }

            });


        $this->table(
            ['workflow_id', 'template_id', 'template_name', 'template_tasks', 'workflow_tasks'],
            $output->toArray() // Ensure it's an array
        );
        $this->info("{$output->count()} workflow removed");


    }
}
