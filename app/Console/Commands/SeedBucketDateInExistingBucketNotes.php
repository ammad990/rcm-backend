<?php

namespace App\Console\Commands;

use App\Models\BucketNotes;
use Carbon\Carbon;
use Illuminate\Console\Command;
use App\Models\Company;
use Auth;
use App\ARP\Company\Services\CompanyService;

class SeedBucketDateInExistingBucketNotes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'seed:bucket-note-date';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed previous bucket note date by the associate balance bucket';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    public function getCompanyId()
    {
        $company = Company::where('id', Auth::user()->company_id)->first();
        $companyId = $company->external_id;

        return $companyId;
    }

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        if (CompanyService::is24BucketCompany($this->getCompanyId())) {
            $bucket_notes = BucketNotes::where('bucket_name_current', '!=', 'bucket_690')
            ->whereNull('bucket_date')
            ->whereDate('created_at', '>=', Carbon::now()->subDays(690))
            ->get();
        } else {
            $bucket_notes = BucketNotes::where('bucket_name_current', '!=', 'bucket_360')
            ->whereNull('bucket_date')
            ->whereDate('created_at', '>=', Carbon::now()->subDays(360))
            ->get();
        }

        $progress = $this->output->createProgressBar($bucket_notes->count());
        $progress->setFormat("%message%\n %current%/%max% [%bar%] %percent:3s%%");
        $progress->setMessage('Starting...');
        $progress->setProgress(0);

        foreach ($bucket_notes as $bucket_note) {
            $bucket_note->bucket_date = $this->getDateFromBucketName($bucket_note->bucket_name_current);
            $bucket_note->save();
            $progress->setMessage("{$bucket_note->bucket_date} added for {$bucket_note->balance_id} | {$bucket_note->bucket_name}");
            $progress->advance();
        }
        $progress->finish();
        $this->newLine();
        $this->info("Progress complete !");
    }

    private function getDateFromBucketName($bucket_name)
    {
        $subDays = preg_replace('/[^0-9]/', '', $bucket_name) ?: 1;
        $date = Carbon::now()->firstOfMonth()->subMonths($subDays / 30);
        return $date;
    }
}
