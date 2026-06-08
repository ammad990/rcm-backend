<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\Import\ImportDetailedCensusReportJob;

class ImportDetailedCensusReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:DetailedCensusReport
                            {--runSync=false : Whether the job should be queued}';


    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import Detailed Census Report';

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
        $runSync = $this->option('runSync') === "true" ? true : false;
        ImportDetailedCensusReportJob::dispatch('', $runSync);
    }
}
