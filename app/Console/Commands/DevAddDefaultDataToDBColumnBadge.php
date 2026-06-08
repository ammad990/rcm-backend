<?php

namespace App\Console\Commands;

use App\Models\Balance;
use App\Models\Task;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Arr;

class DevAddDefaultDataToDBColumnBadge extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'set:badge';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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
     * @return mixed
     */
    public function handle()
    {
      $this->addBalancesBadge();
//      $this->addTasksBadge();
    }

    private function addBalancesBadge()
    {
        Balance::withTrashed()->each(function ($balance){
//            $notesEMRUpdatedAt = Carbon::now()->toDateTimeString();
//            if($balance->notesEMRByResident->count() && $balance->notesEMRByBalance->count()){
//                $notesEMRUpdatedAt =
//                    $balance->notesEMRByResident()->reorder()->orderBy('updated_at', 'asc')->get()->last()->updated_at->gt($balance->notesEMRByBalance()->reorder()->orderBy('updated_at', 'asc')->get()->last()->updated_at)
//                ? Carbon::parse($balance->notesEMRByResident()->reorder()->orderBy('updated_at', 'asc')->get()->last()->updated_at)->toDateTimeString() :
//                Carbon::parse($balance->notesEMRByBalance()->reorder()->orderBy('updated_at', 'asc')->get()->last()->updated_at)->toDateTimeString();
//
//            }  elseif($balance->notesEMRByResident->count()) {
//                $notesEMRUpdatedAt = Carbon::parse($balance->notesEMRByResident()->reorder()->orderBy('updated_at', 'asc')->get()->last()->updated_at)->toDateTimeString();
//            } elseif($balance->notesEMRByBalance->count()){
//                $notesEMRUpdatedAt = Carbon::parse($balance->notesEMRByBalance()->reorder()->orderBy('updated_at', 'asc')->get()->last()->updated_at)->toDateTimeString();
//            }
            $balance->update(['count_emr_notes' => $balance->notesEMRByResident->count() + $balance->notesEMRByBalance->count()]);
//            $countNotes = [
//                'count_balance_notes' => $balance->notes->count(),
//                'count_task_notes' => $balance->notesByTasks->count()
//            ];
//            $balance->badges ? $balance->badges()->update($countNotes) : $balance->badges()->create($countNotes);

            $count_users_watched_notes = $balance->badges->count_users_watched_notes;
            if($count_users_watched_notes){
                foreach ($count_users_watched_notes as $key => $value){
                    Arr::has($value, 'EMR Notes') && $balance->count_emr_notes >= $value['EMR Notes']['count']  ? :
                        $count_users_watched_notes[$key]['EMR Notes']['count'] = $balance->count_emr_notes;
                }
                $balance->badges()->update(['count_users_watched_notes' => $count_users_watched_notes]);
            }
        });
    }

    private function addTasksBadge()
    {
        Task::all()->each(function ($task){
            $task->update([
                'badge' => [
                    'all' => [
                        'Task Notes' => [
                            'count' => $task->notes->count(),
                            'updated_at' => !$task->notes->count() ? Carbon::now()->toDateTimeString() : Carbon::parse($task->notes()->orderBy('updated_at', 'asc')->get()->last()->updated_at)->toDateTimeString()
                        ],
                        'updated_at' => Carbon::now()->toDateTimeString()
                    ]
                ]
            ]);
        });
    }
}
