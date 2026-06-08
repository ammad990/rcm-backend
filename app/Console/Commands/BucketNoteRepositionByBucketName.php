<?php

namespace App\Console\Commands;

use App\Models\BucketDetail;
use App\Models\BucketNotes;
use App\Models\Company;
use Carbon\Carbon;
use Illuminate\Console\Command;

class BucketNoteRepositionByBucketName extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:BucketNoteRepositionByBucketName {company_external_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update bucket name current by bucket name [change the date only]';

    protected $company_external_id;

    protected $company;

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
        $this->company_external_id = $this->argument('company_external_id');

        $this->company = Company::where('external_id', $this->company_external_id)->firstOrFail();

        if ($this->confirm("You are moving the bucket note by bucket name for '{$this->company->name} {$this->company->external_id}'")) {
            $notes = BucketNotes::withTrashed()->whereNotNull('bucket_date')->whereHas('balance', function ($query) {
                return $query->where('company_id', $this->company->id);
            })->get();
            foreach ($notes as $note) {
                $bucket_date = $this->findDateFromBucketName($note->bucket_name);
                $note->update([
                    'bucket_name_current' => $note->bucket_name,
                    'bucket_date' => $bucket_date
                ]);
            }
            if ($this->confirm('You want to reposition color logs too ?')) {
                $this->colorLogReposition();
            }
            $this->fixNoteCount();
            $this->info("success");
        } else {
            $this->info("data remaining same as before");
        }
    }

    private function findDateFromBucketName($bucket_name)
    {
        $date = Carbon::now()->firstOfMonth();
        $subDays = preg_replace('/[^0-9]/', '', $bucket_name) ?: 1;

        return $date->subMonths($subDays / 30);
    }

    private function fixNoteCount()
    {

        $bucketDetails = BucketDetail::whereHas('balance', function ($query) {
            return $query->where('company_id', $this->company->id);
        })->get();
        foreach ($bucketDetails as $bucketDetail) {
            $note_count = BucketNotes::where([
                ['balance_id', '=', $bucketDetail->balance_id],
                ['bucket_name_current', '=', $bucketDetail->bucket_name_current],
                ['deleted_at', '=', null],
            ])->count();
            $bucketDetail->count_bucket_notes = $note_count;
            $bucketDetail->timestamps = false;
            $bucketDetail->save();
        }

    }

    private function colorLogReposition()
    {
        $colorLabelChangeLogs = \App\Models\ColorLabelChangeLog::whereHasMorph(
            'logType',
            ['App\Models\Balance'],
            function ($query) {
                $query->where('company_id', $this->company->id);
            }
        )->get();

        foreach ($colorLabelChangeLogs as $log) {
            $additionalData = json_decode($log->additional_data);
            $this->info($additionalData->bucket_date);
            $additionalData->bucket_date = $this->findDateFromBucketName($additionalData->bucket_name_current);
            $log->additional_data = json_encode($additionalData);
            $log->save();
            $this->info($log->additional_data);
        }
    }
}
