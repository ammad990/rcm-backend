<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\Import\ImportCentralReachContactsReportJob;
use Illuminate\Foundation\Bus\Dispatchable;

class ImportCentralReachContactsReport extends Command
{
    use Dispatchable;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:CentralReachContactsReport
                            {--runSync=false : Whether the job should be queued}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import CentralReach Contacts Report';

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
        ImportCentralReachContactsReportJob::dispatch('', $runSync);
    }
}
