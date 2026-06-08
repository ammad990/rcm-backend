<?php

namespace App\Jobs\Import;


use App\Models\Report;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use App\ARP\Import\Services\Imports\CentralReachReceivablesWithBucketsByDateOfServiceImport as Import;

class ImportCentralReachReceivablesWithBucketsByDateOfServiceJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * @var string
     */
    protected $importPath = '';

    /**
     * @var bool
     */
    protected $runSync = false;

    /**
     * Create a new job instance.
     *
     * @return void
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
        $import->importFiles(Report::CENTRAL_REACH_RECEIVABLES_WITH_BUCKETS_BY_DATE_OF_SERVICES_CODE, $this->importPath, $this->runSync);
    }
}
