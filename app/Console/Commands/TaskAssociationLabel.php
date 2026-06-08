<?php

namespace App\Console\Commands;

use App\Models\Task;
use App\Models\Company;
use App\Models\WorkflowTemplate;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TaskAssociationLabel extends Command
{
    protected $signature = 'fix:TaskAssociationLabel {--external_id= : Company external ID to process tasks for}';

    protected $description = 'Fix Association Label in task table based on workflow templates for a specific company';

    public function handle()
    {
        $companyExternalId = $this->option('external_id');

        if (!$companyExternalId) {
            $this->error('Company external ID is required. Use --external_id option.');
            return 1;
        }

        $company = Company::whereExternalId($companyExternalId)->first();

        if (!$company) {
            $this->error("Company with external ID '{$companyExternalId}' not found.");
            return 1;
        }

        $this->ask("Press Enter to continue");

        $this->info("Processing tasks for company: {$company->name} ($companyExternalId) (ID: {$company->id})");

        DB::beginTransaction();
        try {
            $tasks = Task::select([
                'tasks.*',
                'workflows.workflow_template_id',
                'workflow_templates.attached_to'
            ])
            ->leftJoin('workflows', 'tasks.workflow_id', '=', 'workflows.id')
            ->leftJoin('workflow_templates', 'workflows.workflow_template_id', '=', 'workflow_templates.id')
            ->where('tasks.company_id', $company->id)
            ->whereNull('tasks.deleted_at')
            ->where('tasks.state', 1)
            ->where(function($query) {
                $query->whereNull('tasks.association')
                      ->orWhereNull('tasks.association_label')
                      ->orWhere('tasks.association', '')
                      ->orWhere('tasks.association_label', '');
            })
            ->get();

            // For tasks that need bucket data, fetch it separately
            $bucketTaskIds = $tasks->filter(function($task) {
                return $task->attached_to === WorkflowTemplate::ATTACHED_TO_BUCKET ||
                       $task->bucket_name_current ||
                       $task->bucket_name;
            })->pluck('id');

            if ($bucketTaskIds->count() > 0) {
                $bucketData = DB::table('tasks')
                    ->select([
                        'tasks.id',
                        'workflow_buckets.bucket_name',
                        'workflow_buckets.bucket_name_current'
                    ])
                    ->leftJoin('workflows', 'tasks.workflow_id', '=', 'workflows.id')
                    ->leftJoin('workflow_buckets', 'workflows.bucket_id', '=', 'workflow_buckets.id')
                    ->whereIn('tasks.id', $bucketTaskIds)
                    ->get()
                    ->keyBy('id');

                $tasks->each(function($task) use ($bucketData) {
                    if ($bucketData->has($task->id)) {
                        $task->bucket_name = $bucketData[$task->id]->bucket_name;
                        $task->bucket_name_current = $bucketData[$task->id]->bucket_name_current;
                    }
                });
            }

            $this->info("Found {$tasks->count()} tasks to process.");

            $updatedCount = 0;
            foreach ($tasks as $task) {
                $updateData = $this->getTaskAssociationData($task);

                if (!empty($updateData)) {
                    $task->update($updateData);
                    $updatedCount++;
                }
            }
            DB::commit();
            $this->info("Successfully updated {$updatedCount} tasks.");
            Log::info("Task association labels updated successfully for company {$company->name} (ID: {$company->id}). Updated {$updatedCount} tasks.");
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('Error during task association label update: ' . $e->getMessage());
            Log::error('Error during task association label update: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }

    private function getTaskAssociationData($task)
    {
        $updateData = [];
        if ($task->workflow_template_id && $task->attached_to) {
            $association = $task->attached_to;
            switch ($association) {
                case WorkflowTemplate::ATTACHED_TO_RESIDENT:
                    $updateData['association'] = 'App\Models\Resident';
                    $updateData['association_label'] = 'Resident';
                    break;

                case WorkflowTemplate::ATTACHED_TO_BALANCE:
                    $updateData['association'] = 'App\Models\Balance';
                    $updateData['association_label'] = 'Balance';
                    break;

                case WorkflowTemplate::ATTACHED_TO_BUCKET:
                    $updateData['association'] = 'App\Models\Balance';
                    $bucketName = $task->bucket_name_current ?? $task->bucket_name;
                    $updateData['association_label'] = $this->getTaskAssociation($bucketName);
                    break;

                case WorkflowTemplate::ATTACHED_TO_FACILITY:
                    $updateData['association'] = 'App\Models\Facility';
                    $updateData['association_label'] = 'Facility';
                    break;

                case WorkflowTemplate::ATTACHED_TO_PAYER:
                    $updateData['association'] = 'App\Models\Payer';
                    $updateData['association_label'] = 'Payer';
                    break;

                case WorkflowTemplate::ATTACHED_TO_PAYERTYPE:
                    $updateData['association'] = 'App\Models\PayerType';
                    $updateData['association_label'] = 'PayerType';
                    break;

                case WorkflowTemplate::ATTACHED_TO_STAFF:
                    $updateData['association'] = 'App\Models\Staff';
                    $updateData['association_label'] = 'Employee';
                    break;

                case WorkflowTemplate::ATTACHED_TO_COMPANY:
                    $updateData['association'] = 'App\Models\Company';
                    $updateData['association_label'] = 'Company';
                    break;
            }
        } else {
            if ($task->bucket_name_current) {
                $updateData['association'] = 'App\Models\Balance';
                $updateData['association_label'] = $this->getTaskAssociation($task->bucket_name_current);
            } elseif ($task->bucket_name) {
                $updateData['association'] = 'App\Models\Balance';
                $updateData['association_label'] = $this->getTaskAssociation($task->bucket_name);
            }
        }

        return $updateData;
    }

    private function getTaskAssociation($bucket_name)
    {
        if (!$bucket_name) {
            return null;
        }

        if ($bucket_name === 'current') {
            return 'Bucket Current';
        }

        return collect(explode('_', $bucket_name))
            ->map(fn($word) => ucfirst($word))
            ->implode(' ');
    }
}

