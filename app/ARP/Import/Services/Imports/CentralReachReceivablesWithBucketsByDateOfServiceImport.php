<?php
namespace App\ARP\Import\Services\Imports;

use App\Imports\CentralReachReceivablesWithBucketsByDateOfServiceReportImport as ReportImport;

class CentralReachReceivablesWithBucketsByDateOfServiceImport extends AbstractImport
{
    /**
     * @param $file
     * @param $isManualImport
     */
    protected function importFile($file, $isManualImport)
    {
        $this->import(ReportImport::class, $file, $isManualImport);
    }
}
