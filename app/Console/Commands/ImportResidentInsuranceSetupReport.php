<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\Import\ImportResidentInsuranceSetupReportJob;

class ImportResidentInsuranceSetupReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:ResidentInsuranceSetupReport
                            {--runSync=false : Whether the job should be queued}';


    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import Resident Insurance Setup Report';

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
        ImportResidentInsuranceSetupReportJob::dispatch('', $runSync);
    }
}
