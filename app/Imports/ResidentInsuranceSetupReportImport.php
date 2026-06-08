<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Exception;

class ResidentInsuranceSetupReportImport extends AbstractReportImport
{

//    private $existsResidentIds = [];
    /**
     * ResidentInsuranceSetupReportImport constructor.
     * @param $reportId
     * @param $importId
     */
    public function __construct($reportId, $importId)
    {
        parent::__construct($reportId, $importId);
    }

    /**
     * @param Collection $rows
     * @throws Exception
     */
    public function collection(Collection $rows)
    {
        if (!$this->fileValidation($rows)) return;
        if (!$this->facilitiesValidation($rows, 0, null)) return;

        foreach ($rows as $index => $row) {
            if ($index == 0) {
                AbstractReportImport::$csvHeaders = $row->toArray();
                continue;
            }

            $facility = $this->getFacilityByCode(null, $row[0]);
            if (!$facility || !$facility->enabled) continue;

            $resident = $this->getResident($facility, $row[3], $row);
            if (!$resident) continue;

            $this->currentRow = $row->toArray();
            $this->workflowService->createWorkflowOnImport($this->report, $this->currentRow, $this->workflowTemplates, $this->company->id, $resident, $facility);


        }

        $this->afterImport();
    }

    /**
     * @param $row
     * @param $facility
     * @return mixed
     */
    protected function createResident($row, $facility)
    {
        $residentData = [
            'resident_id' => $row[3],
            'facility_id' => $facility->id,
            'company_id' => $this->company->id,
            'facility_code_resident_id' => $facility->code . '_' . $row[3],
            'last_name' => trim($row[1]),
            'first_name' => trim($row[2]),
        ];
        $resident = $this->residentRepository->createNew($residentData);
        $this->residentRepository->save($resident);
        return $resident;
    }
}
