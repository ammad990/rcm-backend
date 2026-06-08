<?php

namespace App\Console\Commands;

use App\Jobs\Import\ImportCentralReachAuthorizationReportJob;
use Illuminate\Console\Command;

class ImportCentralReachAuthorizationReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:CentralReachAuthorizationReport
                            {--runSync=false : Whether the job should be queued}';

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
     * @return int
     */
    public function handle()
    {
        $runSync = $this->option('runSync') === "true" ? true : false;
        ImportCentralReachAuthorizationReportJob::dispatch('', $runSync);
    }
}
