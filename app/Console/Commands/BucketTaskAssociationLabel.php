<?php

namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BucketTaskAssociationLabel extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:BucketTaskAssociationLabel';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix Association Label in task table by bucket_name_current';

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        DB::beginTransaction();
        try {
            $tasks = Task::whereRaw("association_label != CONCAT('Bucket ', SUBSTRING_INDEX(bucket_name_current, '_', -1))")
                ->whereNull('deleted_at')
                ->where('state', 1)
                ->whereNotNull('bucket_name_current')
                ->get();
                foreach ($tasks as $task) {
                    $association = $this->getTaskAssociation($task->bucket_name_current);
                    $task->update(['association_label' => $association]);
                }

            DB::commit();
            Log::info('Task association labels updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error during task association label update: ' . $e->getMessage());
        }
    }

    /**
     * Get the task association label based on bucket name.
     *
     * @param string $bucket_name
     * @return string
     */
    private function getTaskAssociation($bucket_name)
    {
        if ($bucket_name === 'current') {
            return 'Bucket Current';
        }
        return collect(explode('_', $bucket_name))
            ->map(fn($word) => ucfirst($word))
            ->implode(' ');
    }
}

