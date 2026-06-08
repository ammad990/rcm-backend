<?php
namespace App\ARP\Import\Services\Imports;

use App\Imports\ARAgingKleinReportImport as ReportImport;

class ARAgingKleinImport extends AbstractImport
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
