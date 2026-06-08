<?php
namespace App\ARP\Import\Services\Imports;
use App\Imports\PCCUBClaimsNotGeneratedReportImport as ReportImport;
class PCCUBClaimsNotGeneratedImport extends AbstractImport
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