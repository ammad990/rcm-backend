<?php
namespace App\ARP\Import\Services\Imports;

use App\Imports\ARbyPayerCategoryandPayerReportImport as ReportImport;

class ARbyPayerCategoryandPayerImport extends AbstractImport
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
