<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\Import\ImportARAgingKleinReportJob;
use Illuminate\Foundation\Bus\Dispatchable;

class ImportARAgingKleinReport extends Command
{
    use Dispatchable;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:ArAgingKleinReport
                            {--runSync=false : Whether the job should be queued}';


    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import AR Aging Klein Report';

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
        ImportARAgingKleinReportJob::dispatch('', $runSync);
    }
}
