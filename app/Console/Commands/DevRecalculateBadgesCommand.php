<?php

namespace App\Console\Commands;

use App\Models\Company;
use App\Models\Note;
use App\Models\NoteEMR;
use App\Models\Resident;
use App\Models\Balance;
use App\Models\BalanceBadges;
use App\Models\BucketDetail;
use App\Models\BucketNotes;
use App\Models\Task;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Arr;
use Symfony\Component\Console\Output\ConsoleOutput;

class DevRecalculateBadgesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'recalculate:badges';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Recalculate count Badges by Company and entity name';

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
    public function handle(ConsoleOutput $consoleOutput)
    {
        $consoleOutput->writeln("\nWARNING: After notes recounting for some users some notes will have been marked watched even they did not watch them (especially Buckets notes). \n");

        if(!$companyId = $this->readCompanyId($consoleOutput)) return;
        if(!$budgesType = $this->readBadgesType($consoleOutput)) return;

        switch ($budgesType) {
            case 1: $this->recalculateTasksBadges($companyId); break;
            case 2: $this->recalculateBalancesBadges($companyId); break;
            case 3: $this->recalculateBucketBadges($companyId); break;
            default: break;
        }
        return 0;
    }

    /**
     * @param ConsoleOutput $consoleOutput
     * @return false|string
     */
    private function readCompanyId(ConsoleOutput $consoleOutput)
    {
        $companies = Company::all()->pluck('id', 'name')->toArray();
        $output = implode('',
            array_map(function ($v, $k) { return sprintf("        %s: %s \n", $k, $v); },
                $companies,
                array_keys($companies)
            ));
        $consoleOutput->writeln("Enter company id: \n\n".$output);
        $companyId = readline();
        return $companyId;
    }

    /**
     * @param ConsoleOutput $consoleOutput
     * @return false|string
     */
    private function readBadgesType(ConsoleOutput $consoleOutput)
    {
        $consoleOutput->writeln(" Enter budges type: \n
        Tasks: 1
        Balances: 2
        Buckets of balances: 3
        ");
        $budgesType = readline();
        return $budgesType;
    }

    /**
     * @param $companyId
     * @return void
     */
    private function recalculateTasksBadges($companyId)
    {
        $residents = Resident::where('company_id', $companyId)->get();
        $residents->each(function ($resident) {
            $tasks = Task::where(['resident_id' => $resident->id])->get();
            $tasks->each(function($task){
                $notesCount = Note::where([
                    'notable_type' => 'App\Models\Task',
                    'notable_id' => $task->id,
                ])->count();
                $lastNote = Note::where([
                    'notable_type' => 'App\models\Task',
                    'notable_id' => $task->id,
                ])->latest()->first();

                if($notesCount) {
                    $badge = $task->badge;
                    $badge['all']["Task Notes"]['count'] = $notesCount;
                    $badge['all']["Task Notes"]['updated_at'] = Carbon::parse($lastNote->updated_at)->toDateTimeString();
                    $badge['all']['updated_at'] = Carbon::now()->toDateTimeString();

                    $badge = $this->setUserWatchedNotes($badge, 'Task', [$task->id]);
                    $task->update(['badge' => $badge]);
                }
            });
        });
    }

    /**
     * @param $companyId
     * @return void
     */
    private function recalculateBalancesBadges($companyId)
    {
        $badges = BalanceBadges::whereHas('balance', function($guery) use($companyId) {
            $guery->where('company_id', $companyId)->withTrashed();
        })->get();

        $badges->each(function ($badge) {
            $count_users_watched_notes = $badge->count_users_watched_notes ? $badge->count_users_watched_notes : [];

            //tasks notes
            $tasks = Task::where(['balance_id' => $badge->balance_id])->get();
            $tasksNotesCount = Note::where('notable_type', 'App\Models\Task')
                ->whereIn('notable_id', $tasks->pluck('id'))->count();
            if($badge->count_task_notes != $tasksNotesCount) $badge->update(['count_task_notes' => $tasksNotesCount]);
            $count_users_watched_notes = $this->setUserWatchedNotes($count_users_watched_notes, 'Task', $tasks->pluck('id'));

            //balance notes
            $balanceNotesCount = Note::where([
                'notable_type' => 'App\Models\Balance',
                'notable_id' => $badge->balance_id,
            ])->count();
            if($badge->count_balance_notes != $balanceNotesCount) $badge->update(['count_balance_notes' => $balanceNotesCount]);
            $count_users_watched_notes = $this->setUserWatchedNotes($count_users_watched_notes, 'Balance', [$badge->balance_id]);

            //balance EMR notes
            $balance = Balance::withTrashed()->find($badge->balance_id);
            $emrNotesCount = NoteEMR::where('balance_id', $badge->balance_id)
                ->orWhere(function($query) use($balance) {
                    $query->where(['resident_id'=> $balance->resident_id ])
                        ->whereNull('balance_id');
                })->count();
            if($balance->count_emr_notes != $emrNotesCount) $balance->update(['count_emr_notes' => $emrNotesCount]);

            foreach ($count_users_watched_notes as $key => $item) {
                $updated_at = Arr::has( $item, 'EMR Notes') ? $count_users_watched_notes[$key]["EMR Notes"]['updated_at'] : Carbon::now()->toDateTimeString();
                $watchedNotes = NoteEMR::where(function ($query) use($badge, $item, $updated_at) {
                    $query->where('balance_id', $badge->balance_id)
                          ->where('created_at', '<=' , $updated_at);
                })->orWhere(function ($query) use($balance, $item, $updated_at) {
                    $query->where('resident_id', $balance->resident_id)
                        ->where('created_at', '<=' , $updated_at)
                        ->whereNull('balance_id');
                })->get();

                $count_users_watched_notes[$key]["EMR Notes"]['count'] = $watchedNotes->count();
                $count_users_watched_notes[$key]["EMR Notes"]['updated_at'] = $updated_at;
            }

            !$count_users_watched_notes ? : $badge->update(['count_users_watched_notes' => $count_users_watched_notes]);
        });
    }

    /**
     * @param $companyId
     * @return void
     */
    private function recalculateBucketBadges($companyId)
    {
        $bucketDetails = BucketDetail::whereHas('balance', function($guery) use($companyId) {
            $guery->where('company_id', $companyId)->withTrashed();
        })->get();

        $bucketDetails->each(function ($bucketDetail) {
            $count_users_watched_notes = $bucketDetail->count_users_watched_notes ? $bucketDetail->count_users_watched_notes : [];

            $bucketNotes = BucketNotes::where([
                'balance_id' => $bucketDetail->balance_id,
                'bucket_name_current' => $bucketDetail->bucket_name_current
            ])->get();

            if($bucketDetail->count_bucket_notes != $bucketNotes->count()) $bucketDetail->update(['count_bucket_notes' => $bucketNotes->count()]);

            foreach ($count_users_watched_notes as $key => $item) {
                $notes = BucketNotes::where([
                    'balance_id' => $bucketDetail->balance_id,
                    'bucket_name_current' => $bucketDetail->bucket_name_current
                ])->where(function ($query) use($key, $item) {
                    $query->where('created_at', '<=', $item["Bucket Notes"]['updated_at'])
                        ->orWhere(function ($query) use($key, $item){
                            $query->where('user_id', $key)
                                ->where('created_at', '>', $item["Bucket Notes"]['updated_at']);
                        });
                });

                $count_users_watched_notes = $this->setWatchedCount($count_users_watched_notes, $key, 'Bucket', $notes, false);
            }

            $bucketNotes->each(function ($note) use (&$count_users_watched_notes, $bucketDetail) {
                if (!Arr::has($count_users_watched_notes, $note->user_id)) {
                    $notes = BucketNotes::where([
                        'balance_id' => $bucketDetail->balance_id,
                        'bucket_name_current' => $bucketDetail->bucket_name_current,
                        'user_id' => $note->user_id
                    ]);
                    $count_users_watched_notes = $this->setWatchedCount($count_users_watched_notes, $note->user_id, 'Bucket', $notes, true);
                }
            });

            !$count_users_watched_notes ? : $bucketDetail->update(['count_users_watched_notes' => $count_users_watched_notes]);
        });
    }

    /**
     * @param $watchedData
     * @param $noteByModel
     * @param $notableIds
     * @return array|mixed
     */
    private function setUserWatchedNotes($watchedData, $noteByModel, $notableIds)
    {
        foreach ($watchedData as $key => $item) {
            if ($key != 'all') {
                $updated_at = Arr::has( $item, "$noteByModel Notes") ? $item["$noteByModel Notes"]['updated_at'] : Carbon::now()->toDateTimeString();
                $notes = Note::where('notable_type', '=', "App\Models\\$noteByModel")
                    ->whereIn('notable_id', $notableIds)
                    ->where(function ($query) use($key, $item, $noteByModel, $updated_at) {
                        $query->where('created_at', '<=', $updated_at)
                              ->orWhere(function ($query) use($key, $item, $noteByModel, $updated_at){
                                  $query->where('user_id', $key)
                                        ->where('created_at', '>', $updated_at);
                            });
                    });
                $watchedData = $this->setWatchedCount($watchedData, $key, $noteByModel, $notes, false);
            }
        }

        $notes = Note::where('notable_type', "App\Models\\$noteByModel")
            ->whereIn('notable_id', $notableIds)
            ->get();

        $notes->each(function ($note) use (&$watchedData, $noteByModel, $notableIds) {
            if (!Arr::has($watchedData, $note->user_id)) {
                $notes = Note::where([
                    'notable_type' => "App\Models\\$noteByModel",
                    'user_id' => $note->user_id,
                ])->whereIn('notable_id', $notableIds);
                $watchedData = $this->setWatchedCount($watchedData, $note->user_id, $noteByModel, $notes, true);
            }
        });
        return $watchedData;
    }

    /**
     * @param $data
     * @param $userId
     * @param $noteByModel
     * @param $notes
     * @param $newUser
     * @return array
     */
    private function setWatchedCount($data, $userId, $noteByModel, $notes, $newUser = false)
    {
        $data[$userId]["$noteByModel Notes"]['count'] = $notes->count();
        if($newUser || !Arr::has($data[$userId]["$noteByModel Notes"], 'updated_at')) {
            $data[$userId]["$noteByModel Notes"]['updated_at'] =
                $notes->count() ?
                    Carbon::parse($notes->latest()->first()->updated_at)->toDateTimeString() :
                    Carbon::now()->toDateTimeString();
        }
        $data[$userId]['updated_at'] = Carbon::now()->toDateTimeString();
        return $data;
    }
}
