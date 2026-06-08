<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\Import\ImportARAging24ReportJob;
use Illuminate\Foundation\Bus\Dispatchable;

class ImportARAging24Report extends Command
{
    use Dispatchable;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:ArAging24Report
                            {--runSync=false : Whether the job should be queued}';


    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import AR Aging 24 Report';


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
        ImportARAging24ReportJob::dispatch('', $runSync);
    }
}
