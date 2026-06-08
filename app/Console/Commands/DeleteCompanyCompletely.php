<?php

namespace App\Console\Commands;

use App\Models\Balance;
use App\Models\Company;
use App\Models\Resident;
use App\Models\User;
use App\Models\Workflow;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Exception;

class DeleteCompanyCompletely extends Command
{
    protected $signature = 'delete:company-completely';
    protected $description = 'Delete company with hard coded company ID';

    private $externalId = '12345';

    private $deletionOrder = [
        'data_relay_notes',
        'tasks',
        'workflows',
        'workflows_archived',
        'balances',
        'residents',
        'payers',
        'payer_types',
        'insurance_companies',
        'facilities',
        'imports',
        'external_reports',
        'test_workflow_files',
        'filters',
        'color_labels',
        'color_label_change_logs',
        'color_label_orders',
        'staff',
        'change_logs',
        'notes',
        'support',
        'settings',
        'company_task_statuses',
        'workflow_development_rules',
        'workflow_templates',
        'task_owner_rules',
        'company_report',
        'company_role_position',
        'company_position',
        'user_user',
    ];

    public function handle()
    {
        $company = Company::where('external_id', $this->externalId)->first();

        if (!$company) {
            $this->error("Company with external ID '{$this->externalId}' not found!");
            return 1;
        }

        $this->info("Found company: {$company->name} (ID: {$company->id}, External ID: {$company->external_id})");
        $this->warn("DANGER: This will permanently delete ALL data associated with this company!");
        $this->warn("This action CANNOT be undone!");

        if (!$this->confirm('Are you absolutely sure you want to proceed?')) {
            $this->info('Operation cancelled.');
            return 0;
        }

        if (!$this->confirm('This is your FINAL warning. Proceed with deletion?')) {
            $this->info('Operation cancelled.');
            return 0;
        }

        try {
            DB::beginTransaction();

            // Disable foreign key checks to avoid constraint issues during deletion
            $this->info('Disabling foreign key constraints...');
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');

            $totalSteps = 6 + count($this->deletionOrder);

            $progress = $this->output->createProgressBar($totalSteps);
            $progress->setFormat("%message%\n %current%/%max% [%bar%] %percent:3s%%");
            $progress->setMessage('Starting deletion process...');
            $progress->start();

            $this->handleRelations($company->id, $progress);

            // Delete from tables in the specified order
            foreach ($this->deletionOrder as $table) {
                $this->deleteFromTable($table, $company->id);
                $progress->setMessage("Deleted from table: {$table}");
                $progress->advance();
            }

            // Delete users who are specifically linked to this company
            $userCount = User::withTrashed()->where('company_id', $company->id)->count();
            if ($userCount > 0) {
                User::withTrashed()->where('company_id', $company->id)->forceDelete();
                $this->line("Deleted {$userCount} users linked to the company");
            }
            $progress->setMessage('Deleted company users');
            $progress->advance();

            // Finally delete the company itself
            $company->forceDelete();
            $progress->setMessage('Deleted company record');
            $progress->advance();

            // Re-enable foreign key checks
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            $progress->setMessage('Re-enabled foreign key constraints');
            $progress->advance();

            $progress->finish();

            DB::commit();

            $this->newLine(2);
            $this->info("Company '{$company->name}' and all associated data has been successfully deleted!");

        } catch (Exception $e) {
            DB::rollBack();

            // Make sure to re-enable foreign key checks even if there's an error
            try {
                DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            } catch (Exception $fkError) {
                $this->error('Failed to re-enable foreign key constraints: ' . $fkError->getMessage());
            }

            $this->error('Error occurred during deletion: ' . $e->getMessage());
            $this->error('All changes have been rolled back.');
            return 1;
        }

        return 0;
    }

    private function handleRelations($companyId, $progress)
    {
        // Get all IDs in bulk for efficient deletion
        $balanceIds = Balance::withTrashed()->where('company_id', $companyId)->pluck('id')->toArray();
        $workflowIds = Workflow::withTrashed()->where('company_id', $companyId)->pluck('id')->toArray();
        $residentIds = Resident::where('company_id', $companyId)->pluck('id')->toArray();
        $userIds = User::where('company_id', $companyId)->pluck('id')->toArray();
        $workflowTemplateIds = DB::table('workflow_templates')->where('company_id', $companyId)->pluck('id')->toArray();
        $taskTemplateIds = DB::table('task_templates')->whereIn('workflow_template_id', $workflowTemplateIds)->pluck('id')->toArray();

        // Bulk delete Balance-related records
        if (!empty($balanceIds)) {
            $this->info('Handling Balance-related deletions...');
            DB::table('notes_emr')->whereIn('balance_id', $balanceIds)->delete();
            DB::table('bucket_details')->whereIn('balance_id', $balanceIds)->delete();
            DB::table('bucket_notes')->whereIn('balance_id', $balanceIds)->delete();
            DB::table('balance_badges')->whereIn('balance_id', $balanceIds)->delete();
            DB::table('workflow_buckets')->whereIn('balance_id', $balanceIds)->delete();
            $this->line('Deleted balance-related records for ' . count($balanceIds) . ' balances');
        }
        $progress->setMessage('Cleaned up Balance relationships');
        $progress->advance();

        // Bulk delete Workflow-related records
        if (!empty($workflowIds)) {
            $this->info('Handling Workflow-related deletions...');
            DB::table('task_trigger_template_rule')->whereIn('workflow_id', $workflowIds)->delete();
            $this->line('Deleted workflow-related records for ' . count($workflowIds) . ' workflows');
        }
        if (!empty($workflowTemplateIds)) {
            DB::table('task_templates')->whereIn('workflow_template_id', $workflowTemplateIds)->delete();
            DB::table('workflow_settings')->whereIn('workflow_template_id', $workflowTemplateIds)->delete();
        }
        $progress->setMessage('Cleaned up Workflow relationships');
        $progress->advance();

        // Bulk delete Resident-related records
        if (!empty($residentIds)) {
            $this->info('Handling Resident-related deletions...');
            DB::table('notes_emr')->whereIn('resident_id', $residentIds)->delete();
            DB::table('resident_info')->whereIn('resident_id', $residentIds)->delete();
            $this->line('Deleted resident-related records for ' . count($residentIds) . ' residents');
        }
        $progress->setMessage('Cleaned up Resident relationships');
        $progress->advance();

        // Bulk delete Task-related records (get task IDs from workflows and balances)
        $taskIds = collect([])
            ->merge(DB::table('tasks')->whereIn('workflow_id', $workflowIds)->pluck('id'))
            ->merge(DB::table('tasks')->whereIn('balance_id', $balanceIds)->pluck('id'))
            ->merge(DB::table('tasks')->whereIn('resident_id', $residentIds)->pluck('id'))
            ->unique()->toArray();

        if (!empty($taskIds)) {
            $this->info('Handling Task-related deletions...');
            DB::table('logs')->whereIn('task_id', $taskIds)->delete();
            DB::table('task_trigger_template_rule')->whereIn('task_id', $taskIds)->delete();
            $this->line('Deleted task-related records for ' . count($taskIds) . ' tasks');
        }
        $progress->setMessage('Cleaned up Task relationships');
        $progress->advance();

        // Bulk delete User-related records
        if (!empty($userIds)) {
            $this->info('Handling User-related deletions...');
            $tables = ['attach_files', 'notifications', 'role_user', 'facility_user'];
            foreach ($tables as $table) {
                DB::table($table)->whereIn('user_id', $userIds)->delete();
            }
            $this->line('Deleted user-related records for ' . count($userIds) . ' users');
        }
        $progress->setMessage('Cleaned up User relationships');
        $progress->advance();
    }

    private function deleteFromTable($tableName, $companyId)
    {
        try {
            // Check if table exists
            $tableExists = DB::select("SHOW TABLES LIKE '{$tableName}'");
            if (empty($tableExists)) {
                $this->warn("Table '{$tableName}' does not exist, skipping...");
                return;
            }

            // Check if table has company_id column
            $columns = DB::select("SHOW COLUMNS FROM {$tableName} LIKE 'company_id'");
            if (empty($columns)) {
                $this->warn("Table '{$tableName}' does not have company_id column, skipping...");
                return;
            }

            // Get total count for batch processing
            $totalRecords = DB::table($tableName)->where('company_id', $companyId)->count();
            if ($totalRecords === 0) {
                return;
            }

            // Delete in batches for large tables to avoid memory issues
            $batchSize = 1000;
            $deletedTotal = 0;

            while (true) {
                $deletedCount = DB::table($tableName)
                    ->where('company_id', $companyId)
                    ->limit($batchSize)
                    ->delete();

                if ($deletedCount === 0) {
                    break;
                }

                $deletedTotal += $deletedCount;

                // Show progress for large deletions
                if ($totalRecords > $batchSize) {
                    $this->line("Deleted {$deletedTotal}/{$totalRecords} records from {$tableName}");
                }
            }

            if ($deletedTotal > 0) {
                $this->line("✓ Deleted {$deletedTotal} records from {$tableName}");
            }

        } catch (Exception $e) {
            $this->warn("Error deleting from table '{$tableName}': " . $e->getMessage());
        }
    }
}
