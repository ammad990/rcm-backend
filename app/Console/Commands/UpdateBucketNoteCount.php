<?php

namespace App\Console\Commands;

use App\Models\BucketDetail;
use App\Models\BucketNotes;
use App\Models\Company;
use Illuminate\Console\Command;

class UpdateBucketNoteCount extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:UpdateBucketNoteCount {company_external_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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

        $this->info("This command will update bucket note count");

        if ($this->confirm("The bucket note count will be updated for '{$this->company->name} {$this->company->external_id}'")) {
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
    }
}
