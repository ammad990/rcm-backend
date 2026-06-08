<?php
namespace App\Console\Commands;
use App\Jobs\Import\ImportPCCUBClaimsNotGeneratedReportJob;
use Illuminate\Console\Command;
class ImportPCCUBClaimsNotGeneratedCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:PCCUBClaimsNotGeneratedReport
                            {--runSync=false : Whether the job should be queued}';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import PCCUBClaimsNotGeneratedReport';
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
        ImportPCCUBClaimsNotGeneratedReportJob::dispatch('', $runSync);
    }
}