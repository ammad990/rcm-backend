<?php

namespace App\Console\Commands;

use App\Models\Task;
use App\Models\Log;
use App\Models\Resident;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CreatedByInbox extends Command
{
    const WORKFLOW_TEMPLATE_CODE = 304;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:createdByInbox';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command will fix user id in tasks table';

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
        $counter = 0;
        $subQuery = Log::select(DB::raw('MIN(id) as min_id'))
        ->groupBy('task_id');
        $results = Task::select('residents.company_id', 'tasks.id as task_id', 'tasks.user_id', 'tasks.owner_id', 'logs.user_id as log_user')
            ->join('logs', function ($join) use ($subQuery) {
                $join->on('tasks.id', '=', 'logs.task_id')
                ->whereIn('logs.id', $subQuery);
            })
        ->join('residents', 'tasks.resident_id', '=', 'residents.id')
        ->whereColumn('tasks.user_id', '!=', 'logs.user_id')
        ->where('tasks.state',  1)
        ->whereNotNull('tasks.workflow_id')
        ->get();
        if($results){
            foreach($results as $result){
                $counter = $counter+1;
                $task = Task::where('id', $result->task_id) ->first();
                error_log('counter '.$counter);
                if($task && $task->user_id !== $result->log_user){
                    //Saving tasks table user id as temp user id to revert back in case of any issues
                    $task->update(['user_id'=>$result->log_user, 'temp_user_id' => $task->user_id]);
                }
            }   
        }
    }
}
