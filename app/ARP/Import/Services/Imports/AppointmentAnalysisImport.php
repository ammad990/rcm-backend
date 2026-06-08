<?php
/**
 * Created by PhpStorm.
 * User: Aqitaniya
 * Date: 11/18/2020
 * Time: 12:41
 */

namespace App\ARP\Import\Services\Imports;

use App\Imports\AppointmentAnalysisReportImport as ReportImport;

class AppointmentAnalysisImport extends AbstractImport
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
