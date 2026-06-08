<?php

namespace App\Imports;

use Exception;

use Illuminate\Support\Collection;

class EligibilityTransactionHistoryReportImport extends AbstractReportImport
{
    /**
     * EligibilityTransactionHistoryReportImport constructor.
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

            $facility = $this->getFacilityByCode(false, $row[0]);
            if (!$facility || !$facility->enabled) continue;

            $resident = $this->getResident($facility, $this->getResidentId($row[1]), $row);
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
        preg_match('#(.*?)\,#', $row[1], $last_name);
        preg_match('#\,(.*?)\(#', $row[1], $first_name);

        $residentData = [
            'resident_id' => $this->getResidentId($row[1]),
            'facility_id' => $facility->id,
            'company_id' => $this->company->id,
            'facility_code_resident_id' => $facility->code . '_' . $this->getResidentId($row[1]),
            'last_name' => count($last_name) == 2 ? trim($last_name[1]) : null,
            'first_name' => count($first_name) == 2 ? trim($first_name[1]) : null,
        ];

        $resident = $this->residentRepository->createNew($residentData);
        $this->residentRepository->save($resident);

        return $resident;
    }
}
