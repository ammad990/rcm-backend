<?php

namespace App\Jobs\Import;

use App\Models\Report;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use App\ARP\Import\Services\Imports\ResidentInsuranceSetupImport as Import;

class ImportResidentInsuranceSetupReportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * @var string
     */
    private $importPath = '';

    /**
     * @var bool
     */
    private $runSync = false;


    /**
     * Create a new job instance.
     *
     * ImportResidentInsuranceSetupReportJob constructor.
     * @param string $path
     * @param bool $runSync
     */
    public function __construct($path = '', $runSync = false)
    {
        $this->importPath = $path;
        $this->runSync = $runSync;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(Import $import)
    {
        $import->importFiles(Report::RESIDENT_INSURANCE_SETUP_REPORT_CODE, $this->importPath, $this->runSync);
    }
}
