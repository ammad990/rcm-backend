<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\Import\ImportCentralReachReceivablesWithBucketsByDateOfServiceJob;
use Illuminate\Foundation\Bus\Dispatchable;

class ImportCentralReachReceivablesWithBucketsByDateOfService extends Command
{
    use Dispatchable;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:CentralReachReceivableReportByDateOfService
                            {--runSync=false : Whether the job should be queued}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import CentralReach Receivables Report By Date';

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
        ini_set('memory_limit', '1024M');
        $runSync = $this->option('runSync') === "true" ? true : false;
        ImportCentralReachReceivablesWithBucketsByDateOfServiceJob::dispatch('', $runSync);
    }
}
