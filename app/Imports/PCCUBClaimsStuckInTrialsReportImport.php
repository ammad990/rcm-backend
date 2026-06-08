<?php

namespace App\Imports;

use Carbon\Carbon;
use Illuminate\Support\Collection;

class PCCUBClaimsStuckInTrialsReportImport extends AbstractReportImport
{
    const FACILITY_NAME = 0;
    const INTERNAL_FACILITY_ID = 1;
    const RESIDENT_NAME = 2;
    const RESIDENT_ID = 3;
    const SUBMITTER = 4;
    const PAYER = 5;
    const TOB = 6;
    const FROM = 7;
    const THROUGH = 8;
    const AMOUNT = 9;
    const TYPE = 10;
    const EFFECTIVE_THROUGH = 11;
    const EXTRA_INFO = 12;
    const EXTRA_INFO_2 = 13;


    /**
     *  constructor.
     * @param $reportId
     * @param $importId
     */
    public function __construct($reportId, $importId)
    {
        parent::__construct($reportId, $importId);
    }

    /**
    * @param Collection $rows
    */
    public function collection(Collection $rows)
    {
        if(!$this->fileValidation($rows)) return;
        if(!$this->facilitiesValidation($rows, self::FACILITY_NAME, self::INTERNAL_FACILITY_ID)) return;

        foreach ($rows as $key => $row) {
            if ($key == 0) {
                AbstractReportImport::$csvHeaders = $row->toArray();
                continue;
            }

            $facility = $this->getFacilityByCode($row[self::INTERNAL_FACILITY_ID], $row[self::FACILITY_NAME]);
            if(!$facility) continue;

            $resident = $this->getResident($facility, trim($row[self::RESIDENT_ID]), $row);
            if(!$resident) continue;
            $code = $row[self::PAYER];
            $desc  = $row[self::SUBMITTER];
            $payer = $this->getPayerByCode($code, null);
            if(!$payer) continue;
            $this->currentRow = $row->toArray();
            $this->workflowService->createWorkflowOnImport($this->report, $this->currentRow, $this->workflowTemplates, $this->company->id, $resident, $facility, null, null, null, $payer);
        }

        $this->afterImport();
    }


    /**
     * @param $row
     * @param $facility
     * @return bool|mixed|null
     */
    protected function createResident($row, $facility)
    {
        if(!$facility->enabled) return false;

        $full_name = explode (",", trim($row[self::RESIDENT_NAME]));

        $residentData = [
            'resident_id'     => trim($row[self::RESIDENT_ID]),
            'facility_id'     => $facility->id,
            'company_id'      => $this->company->id,
            'facility_code_resident_id' => trim($row[self::INTERNAL_FACILITY_ID]).'_'.trim($row[self::RESIDENT_ID]),
            'last_name'       => trim($full_name[0]) ?? null,
            'first_name'      => trim($full_name[1]) ?? null,
            'middle_name'     => null,
            'admit'           => null,
            'discharged_date' => null,
        ];

        $resident = $this->residentRepository->createNew($residentData);
        $this->residentRepository->save($resident);
        return $resident;
    }


    /**
     * @param $row
     * @param $resident
     * @param $facility
     * @return mixed
     */
    protected function updateResident($row, $resident, $facility)
    {
        if($facility->enabled) {
            $full_name = explode (",", trim($row[self::RESIDENT_NAME]));

            $residentData = [
                'last_name'       => trim($full_name[0]) ?? null,
                'first_name'      => trim($full_name[1]) ?? null,
            ];

            $resident->update($residentData);

        }

        return $resident;
    }
}
