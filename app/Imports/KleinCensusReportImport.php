<?php

namespace App\Imports;

use Carbon\Carbon;
use Illuminate\Support\Collection;

class KleinCensusReportImport extends AbstractReportImport
{
    const INTERNAL_FACILITY_ID = 0;
    const FACILITY_NAME = 1;
    const NAME_FIRST = 2;
    const NAME_MIDDLE = 3;
    const NAME_LAST = 4;
    const RESIDENT_ID = 5;
    const ADMISSION_DATE = 20;
    const DISCHARGE_DATE = 21;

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

            $this->currentRow = $row->toArray();

            $this->workflowService->createWorkflowOnImport($this->report, $this->currentRow, $this->workflowTemplates, $this->company->id, $resident, $facility);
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

        $residentData = [
            'resident_id'     => trim($row[self::RESIDENT_ID]),
            'facility_id'     => $facility->id,
            'company_id'      => $this->company->id,
            'facility_code_resident_id' => trim($row[self::INTERNAL_FACILITY_ID]).'_'.trim($row[self::RESIDENT_ID]),
            'last_name'       => trim($row[self::NAME_LAST]) ?? null,
            'first_name'      => trim($row[self::NAME_FIRST]) ?? null,
            'middle_name'     => trim($row[self::NAME_MIDDLE]) ?? null,
            'admit'           => $row[self::ADMISSION_DATE] == "/ /" || $row[self::ADMISSION_DATE] == '  /  /' || $row[self::ADMISSION_DATE] == null ? null : Carbon::parse($row[self::ADMISSION_DATE]),
            'discharged_date' => $row[self::DISCHARGE_DATE] == "/ /" || $row[self::DISCHARGE_DATE] == '  /  /' || $row[self::DISCHARGE_DATE] == null ? null : Carbon::parse($row[self::DISCHARGE_DATE]),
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
            $residentData  = [
                'last_name'       => trim($row[self::NAME_LAST]) ?? null,
                'first_name'      => trim($row[self::NAME_FIRST]) ?? null,
                'middle_name'     => trim($row[self::NAME_MIDDLE]) ?? null,
                'admit'           => $row[self::ADMISSION_DATE] == "/ /" || $row[self::ADMISSION_DATE] == '  /  /' || $row[self::ADMISSION_DATE] == null ? null : Carbon::parse($row[self::ADMISSION_DATE]),
                'discharged_date' => $row[self::DISCHARGE_DATE] == "/ /" || $row[self::DISCHARGE_DATE] == '  /  /' || $row[self::DISCHARGE_DATE] == null ? null : Carbon::parse($row[self::DISCHARGE_DATE]),
            ];

            $resident->update($residentData);
        }

        return $resident;
    }
}
