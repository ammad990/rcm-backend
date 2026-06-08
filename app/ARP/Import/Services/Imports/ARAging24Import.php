<?php
namespace App\ARP\Import\Services\Imports;

use App\Imports\ARAging24ReportImport as ReportImport;

class ARAging24Import extends AbstractImport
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
