<?php
namespace App\Console\Commands;
use App\Jobs\Import\ImportResidentListReportJob;
use Illuminate\Console\Command;
class ImportResidentListReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:ResidentListReport
                            {--runSync=false : Whether the job should be queued}';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import ResidentListReport';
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
    public function handle(): void
    {
        $runSync = $this->option('runSync') === "true" ? true : false;
        ImportResidentListReportJob::dispatch('', $runSync);
    }
}