<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\ARP\Import\Services\Imports\AbstractImport;

class FixAutoTasks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:FixAutoTasks';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix Auto Triggered Tasks';

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        AbstractImport::authSystem();

        DB::beginTransaction();

        try {
            // Fetch tasks that need to be fixed
            $tasks = DB::table('tasks')
                ->select('id', 'workflow_id')
                ->where(function ($query) {
                    $query->whereNull('association')
                          ->orWhereNull('association_label');
                })
                ->whereNotNull('workflow_id')
                ->get();

            if ($tasks->isEmpty()) {
                $this->log('No task found!');
                return;
            }
            foreach ($tasks as $task) {
                $workflow = DB::table('workflows')
                    ->join('workflow_templates', 'workflows.workflow_template_id', '=', 'workflow_templates.id')
                    ->select('workflow_templates.attached_to', 'workflows.bucket_id', 'workflows.balance_id')
                    ->where('workflows.id', $task->workflow_id)
                    ->first();

                if (!$workflow) {
                    continue;
                }
                // Update the task based on `attached_to`
                $updateData = [];
                if ($workflow->attached_to === 'Resident') {
                    $updateData['association_label'] = 'Resident';
                    $updateData['association'] = 'App\Models\Resident';
                } elseif ($workflow->attached_to === 'Balance') {
                    $updateData['association_label'] = 'Balance';
                    $updateData['association'] = 'App\Models\Balance';
                }elseif ($workflow->attached_to === 'Payer') {
                    $updateData['association_label'] = 'Payer';
                    $updateData['association'] = 'App\Models\Payer';
                }elseif ($workflow->attached_to === 'PayerType') {
                    $updateData['association_label'] = 'PayerType';
                    $updateData['association'] = 'App\Models\PayerType';
                }elseif ($workflow->attached_to === 'Facility') {
                    $updateData['association_label'] = 'Facility';
                    $updateData['association'] = 'App\Models\Facility';
                }elseif ($workflow->attached_to === 'Bucket') {
                    $bucket = DB::table('workflow_buckets')
                        ->select('bucket_name', 'bucket_name_current', 'balance_id')
                        ->where('id', $workflow->bucket_id)
                        ->first();
                    $updateData['balance_id'] = $bucket->balance_id;
                    $updateData['bucket_name_current'] = $bucket->bucket_name_current;   
                    $updateData['bucket_name'] = $bucket->bucket_name;    
                    $updateData['association'] = 'App\Models\Balance';
                    $updateData['association_label'] = $this->getTaskAssociation($bucket->bucket_name_current);
                }
                if (!empty($updateData)) {
                    DB::table('tasks')
                        ->where('id', $task->id)
                        ->update($updateData);

                    $this->log("Task ID {$task->id} updated.");
                }
            }

            DB::commit();
            $this->log('All tasks processed successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error during task fixing: " . $e->getMessage());
        }
    }

    /**
     * Log messages to the console.
     *
     * @param string $message
     */
    protected function log($message)
    {
        $this->info($message);
        Log::info($message);
    }
    private function getTaskAssociation($bucket_name) {
        if(!$bucket_name) {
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
