<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\Import\ImportARAgingHealthpacReportJob;
use Illuminate\Foundation\Bus\Dispatchable;

class ImportARAgingHealthpacReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:HealthpacTransformARAgingReport
                            {--runSync=false : Whether the job should be queued}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import Healthpac Transform AR Aging Report';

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
        ImportARAgingHealthpacReportJob::dispatch('', $runSync);
    }
}
