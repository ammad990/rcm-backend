<?php
namespace App\Console\Commands;

use App\Models\Company;
use App\Models\Task;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FixCleanupDeletedWorkflowsTasks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:FixCleanupDeletedWorkflowsTasks';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'It will fix all balance id in task table for buckets attachment';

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
     * @return void
     */
    public function handle()
    {
        $companies = Company::get();
        foreach ($companies as $company) {
            $this->fixDeletedTasks($company->id);
        }

    }

    /**
     * Fix deleted tasks for a specific company.
     *
     * @param int $companyId
     * @return void
     */
    public function fixDeletedTasks($companyId)
    {

        do {
            $taskIds = DB::table('tasks')
                ->join('workflows', 'tasks.workflow_id', '=', 'workflows.id')
                ->whereNull('tasks.deleted_at')
                ->whereNotNull('workflows.deleted_at') // you had this condition
                ->where('tasks.state', 1)
                ->where('tasks.company_id', $companyId)
                ->limit(1000)
                ->pluck('tasks.id');

            if ($taskIds->isNotEmpty()) {
                DB::table('tasks')
                    ->join('workflows', 'tasks.workflow_id', '=', 'workflows.id')
                    ->whereIn('tasks.id', $taskIds)
                    ->update(['tasks.deleted_at' => DB::raw('workflows.deleted_at')]);
            }

            dump(
                "Updated tasks for $companyId"
            );

        } while ($taskIds->isNotEmpty());

    }
}
