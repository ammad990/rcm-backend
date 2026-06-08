<?php

namespace App\Console\Commands;

use App\ARP\Bucket\Services\BucketNotesService;
use App\Models\Balance;
use App\Models\BalanceBadges;
use App\Models\BucketDetail;
use App\Models\BucketNotes;
use App\Models\ColorLabelChangeLog;
use Illuminate\Console\Command;

class ShiftColorLogFromBucketNote extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'shift:color-log-from-bucket-note';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Shift Color Log from Bucket Note to Color Change Log';

    protected $bucketNotesService;


    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(BucketNotesService $bucketNotesService)
    {
        parent::__construct();
        $this->bucketNotesService = $bucketNotesService;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $bucketNotes = BucketNotes::withTrashed()->where('note', 'like', '%Bucket color changed from%')->get();
        foreach ($bucketNotes as $note) {
            $balance = Balance::withTrashed()->where('id', $note->balance_id)->first();
            if ($balance) {
                $balance->colorLogs()->create([
                    'company_id' => $balance->company_id,
                    'description' => $note->note,
                    'additional_data' => json_encode(array_merge(
                        $note->only('balance_id', 'bucket_date', 'bucket_name', 'bucket_name_current', 'bucket_balance'),
                        ['color' => '#ffffff']
                    )),
                    'user_id' => $note->user->id
                ]);
            }

            $notes_count = BucketNotes::where(
                [
                    ['user_id', '=', $note->user_id],
                    ['balance_id', '=', $note->balance_id],
                    ['bucket_name_current', '=', $note->bucket_name_current],
                    ['deleted_at', '=', NULL],
                ]
            )->count();

            BucketDetail::where(
                [
                    ['user_id', '=', $note->user_id],
                    ['balance_id', '=', $note->balance_id],
                    ['bucket_name_current', '=', $note->bucket_name_current],
                ]
            )->update(array(
                'count_bucket_notes' => $notes_count - 1
            ));

            $note->forceDelete();
        }
    }
}
