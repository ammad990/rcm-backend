<?php

namespace App\Imports;

use Carbon\Carbon;
use Illuminate\Support\Collection;

class ResidentListReportImport extends AbstractReportImport
{
    const FACILITY_NAME = 0;
    const INTERNAL_FACILITY_ID = 1;
    const RESIDENT_FIRST_NAME = 2;
    const RESIDENT_LAST_NAME = 3;
    const RESIDENT_ID = 4;
    const MEDICAID_ID = 8;
    static $MEDICAID_RECERTIFICATION_DATE = 82;
    static $MEDICARE_BENEFICIARY = null;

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
        if (!$this->fileValidation($rows)) return;
        if (!$this->facilitiesValidation($rows, self::FACILITY_NAME, self::INTERNAL_FACILITY_ID)) return;
        foreach ($rows as $key => $row) {
            if ($key == 0) {
                AbstractReportImport::$csvHeaders = $row->toArray();
                continue;
            }
            $facility = $this->getFacilityByCode($row[self::INTERNAL_FACILITY_ID], $row[self::FACILITY_NAME]);
            if (!$facility) continue;

            $resident = $this->getResident($facility, trim($row[self::RESIDENT_ID]), $row);
            if (!$resident) continue;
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
        if (!$facility->enabled) return false;
        $residentData = [
            'resident_id' => trim($row[self::RESIDENT_ID]),
            'facility_id' => $facility->id,
            'company_id' => $this->company->id,
            'facility_code_resident_id' => trim($row[self::INTERNAL_FACILITY_ID]) . '_' . trim($row[self::RESIDENT_ID]),
            'last_name' => trim($row[self::RESIDENT_LAST_NAME]) ?? null,
            'first_name' => trim($row[self::RESIDENT_FIRST_NAME]) ?? null,
            'middle_name' => null,
            'medicaid_id' =>isset($row[self::MEDICAID_ID]) ? $row[self::MEDICAID_ID] : null,
            'medicare_beneficiary_id' =>$this->getMedicareBeneficiaryID() ? $row[$this->getMedicareBeneficiaryID()] : null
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
        if ($facility->enabled) {
            $residentData = [
                'last_name' => trim($row[self::RESIDENT_LAST_NAME]) ?? null,
                'first_name' => trim($row[self::RESIDENT_FIRST_NAME]) ?? null,
                'medicaid_id' =>isset($row[self::MEDICAID_ID]) ? $row[self::MEDICAID_ID] : null
            ];

            if($this->getMedicareBeneficiaryID()) {
                $residentData['medicare_beneficiary_id'] =$row[$this->getMedicareBeneficiaryID()];
            }
            $resident->update($residentData);
        }
        return $resident;
    }

    protected function fileValidation($rows, $headerRowNumber = 0)
    {
        $this->import->update(['rows' => $rows->count()]);
        if (!$this->fileValidationStructure($rows[$headerRowNumber])) {
            return false;
        }

        $this->import->update(['error' => NULL]);
        return true;
    }

    protected function fileValidationStructure($headers): bool
    {
        $headers = array_map('trim', $headers->toArray());
        $expectedHeaders = $this->report->columns[0];

        // Validate headers
        foreach ($expectedHeaders as $key => $eHeader) {
            if ($headers[$key] !== $eHeader) {
                return false;
            }
        }
        // Find the index of 'Medicaid Recertification Date'
        $indexOfMedicaidRecertificationDate = array_search('Medicaid Recertification Date', $headers);
        if ($indexOfMedicaidRecertificationDate !== false) {
            ResidentListReportImport::$MEDICAID_RECERTIFICATION_DATE = $indexOfMedicaidRecertificationDate;
        } else {
            return false;
        }
        $this->findMedicalBeneficiaryIndex($headers);

        return true;
    }
    public function findMedicalBeneficiaryIndex($headers){
        $mbiIndex = array_search('Medicare Beneficiary ID', $headers);
        if ($mbiIndex !== false) {
            ResidentListReportImport::$MEDICARE_BENEFICIARY = $mbiIndex;
        } else {
            ResidentListReportImport::$MEDICARE_BENEFICIARY = null;
        }
    }
    public function getMedicareBeneficiaryID(){
        return ResidentListReportImport::$MEDICARE_BENEFICIARY;
    }
}