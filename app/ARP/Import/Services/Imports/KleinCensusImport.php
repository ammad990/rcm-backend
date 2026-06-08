<?php

namespace App\ARP\Import\Services\Imports;

use App\Imports\KleinCensusReportImport as ReportImport;

class KleinCensusImport extends AbstractImport
{
    protected function importFile($file, $isManualImport)
    {
        $this->import(ReportImport::class, $file, $isManualImport);
    }
}
