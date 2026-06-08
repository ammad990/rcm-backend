<?php

namespace App\Console\Commands;

use App\Models\Company;
use App\Models\Task;
use App\Models\WorkflowTemplate;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class UpdateMissingTasksAttachedTo extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:missing-tasks-attached-to {--company=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command is used to update the missing attached to tasks for a specific or all companies using workflow template.';

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $companyExternalId = $this->option('company');

        if(!$companyExternalId) {
            $this->error('Please provide a company External ID using the --company option.');
            return Command::FAILURE;
        }

        $totalTasks = 0;
        $companyId = null;

        if($companyExternalId != 'all') {
            $companyId = Company::where('external_id', $companyExternalId)->first()->id ?? null;
        }

        $query = Task::query()
        ->select(
            'workflows.id as workflow_id',
            'workflows.workflow_template_id',
            'workflow_templates.attached_to',
            'workflow_buckets.bucket_name',
            'workflow_buckets.bucket_name_current',
            'tasks.bucket_name as task_bucket_name',
            'tasks.bucket_name_current as task_bucket_name_current',
            'tasks.id as task_id',
            'tasks.association_label',
            'tasks.association',
        )
        ->leftJoin('workflows', 'tasks.workflow_id', '=', 'workflows.id')
        ->leftJoin('workflow_templates', 'workflows.workflow_template_id', '=', 'workflow_templates.id')
        ->leftJoin('workflow_buckets', 'workflows.bucket_id', '=', 'workflow_buckets.id')
        ->whereNull('tasks.association_label');

        if($companyId){
            $query = $query->where('tasks.company_id', $companyId);
        }

        $query = $query->whereNull('tasks.deleted_at');
        $tasks = $query->get();

        if($tasks->count() == 0){
            $this->info('No tasks found with missing attached_to.');
            return Command::SUCCESS;
        }
        $this->info('Updating tasks with missing attached_to...');
        $this->info('Total tasks found: ' . $tasks->count());
        $this->info('Updating tasks...');
        foreach($tasks as $task){
            $data = [
                'association' => "App\\Models\\".$task->attached_to,
                'association_label' => $task->attached_to,
            ];

            if($task->attached_to == 'Bucket'){
                $data = [
                    'association' => "App\\Models\\".WorkflowTemplate::ATTACHED_TO_BALANCE,
                    'association_label' => $this->getBucketAssociation($task->bucket_name_current ?? $task->bucket_name),
                ];

                if(!$task->task_bucket_name && !$task->task_bucket_name_current){
                    $data['bucket_name'] = $task->bucket_name;
                    $data['bucket_name_current'] = $task->bucket_name_current;
                }
            }
            Task::where('id', $task->task_id)->update($data);
            $totalTasks++;
            $this->info("Task ID: {$task->task_id} updated with attached_to: {$task->attached_to}");
        }
        $this->info('Total tasks updated: ' . $totalTasks);
        return Command::SUCCESS;
    }

    private function getBucketAssociation($bucketName)
    {
        if ($bucketName === 'current') {
            return 'Bucket Current';
        }
        $words = explode('_', $bucketName);
        $capitalizedWords = array_map(function ($word) {
            return ucfirst($word);
        }, $words);
        return implode(' ', $capitalizedWords);
    }
}
