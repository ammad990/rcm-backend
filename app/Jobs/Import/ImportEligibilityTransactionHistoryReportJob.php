<?php

namespace App\Jobs\Import;

use App\Models\Report;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use App\ARP\Import\Services\Imports\EligibilityTransactionHistoryImport as Import;

class ImportEligibilityTransactionHistoryReportJob implements ShouldQueue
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
     * ImportEligibilityTransactionHistoryReportJob constructor.
     * @param string $path
     * @param bool $runSync
     */
    public function __construct($path = '', $runSync = false)
    {
        $this->importPath = $path;
        $this->runSync = $runSync;
    }

    /**
     * @param Import $import
     */
    public function handle(Import $import)
    {
        $import->importFiles(Report::ELIGIBILITY_TRANSACTION_HISTORY_REPORT_CODE, $this->importPath, $this->runSync);
    }
}
