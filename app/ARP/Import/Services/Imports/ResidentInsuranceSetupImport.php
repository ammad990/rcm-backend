<?php
/**
 * Created by PhpStorm.
 * User: Aqitaniya
 * Date: 11/18/2020
 * Time: 12:41
 */

namespace App\ARP\Import\Services\Imports;

use App\Imports\ResidentInsuranceSetupReportImport as ReportImport;

class ResidentInsuranceSetupImport extends AbstractImport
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
