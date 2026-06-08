<?php

namespace App\ARP\Import\Services\Imports;

use App\Imports\CentralReachAuthorizationImport as ReportImport;

class CentralReachAuthorizationImport extends AbstractImport
{
    protected function importFile($file, $isManualImport)
    {
        $this->import(ReportImport::class, $file, $isManualImport);
    }
}
