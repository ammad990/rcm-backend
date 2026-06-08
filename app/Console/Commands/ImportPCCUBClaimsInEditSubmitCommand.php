<?php
namespace App\Console\Commands;
use App\Jobs\Import\ImportPCCUBClaimsInEditSubmitReportJob;
use Illuminate\Console\Command;
class ImportPCCUBClaimsInEditSubmitCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:PCCUBClaimsInEditSubmitReport
                            {--runSync=false : Whether the job should be queued}';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import PCCUBClaimsInEditSubmitReport';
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
        ImportPCCUBClaimsInEditSubmitReportJob::dispatch('', $runSync);
    }
}