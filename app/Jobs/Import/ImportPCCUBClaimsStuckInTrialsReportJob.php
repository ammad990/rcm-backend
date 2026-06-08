<?php

namespace App\Jobs\Import;

use App\ARP\Import\Services\Imports\PCCUBClaimsStuckInTrialsImport as Import;
use App\Models\Report;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ImportPCCUBClaimsStuckInTrialsReportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * @var string
     */
    private $importPath;

    /**
     * @var bool
     */
    private $runSync;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(string  $path = '', bool $runSync = false)
    {
        $this->importPath = $path;
        $this->runSync    = $runSync;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(Import $import)
    {
        $import->importFiles(Report::PCC_UB_CLAIMS_STUCK_IN_TRIALS_CODE, $this->importPath, $this->runSync);
    }
}
