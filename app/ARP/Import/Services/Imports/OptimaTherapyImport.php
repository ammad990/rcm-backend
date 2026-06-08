<?php
namespace App\ARP\Import\Services\Imports;

use App\Imports\OptimaTherapyReportImport as ReportImport;

class OptimaTherapyImport extends AbstractImport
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
