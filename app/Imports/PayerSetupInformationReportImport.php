<?php

namespace App\Imports;

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Exception;

class PayerSetupInformationReportImport extends AbstractReportImport
{
    private $payerLevel2ResidentIds = [];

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


            if (Arr::has($this->residents, $this->getResidentId($row[1])) && $row[3] != 2) continue;

            $facility = $this->getFacilityByCode(null, $row[0]);
            if (!$facility || !$facility->enabled) continue;

            $resident = $this->getResident($facility, $this->getResidentId($row[1]), $row);

            if ($resident && $row[3] == 2 && !in_array($this->getResidentId($row[1]), $this->payerLevel2ResidentIds)) {
                $this->payerLevel2ResidentIds[] = $this->getResidentId($row[1]);
                $this->currentRow = $row->toArray();
                $this->workflowService->createWorkflowOnImport($this->report, $this->currentRow, $this->workflowTemplates, $this->company->id, $resident, $facility);
            }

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
        preg_match('#(.*?)\,#', $row[1], $first_name);
        preg_match('#\,(.*?)\(#', $row[1], $last_name);
        $residentData = [
            'resident_id' => $this->getResidentId($row[1]),
            'facility_id' => $facility->id,
            'company_id' => $this->company->id,
            'facility_code_resident_id' => $facility->code . '_' . $this->getResidentId($row[1]),
            'last_name' => trim($last_name[1]),
            'first_name' => trim($first_name[1]),
        ];
        $resident = $this->residentRepository->createNew($residentData);
        $this->residentRepository->save($resident);

        return $resident;
    }
}
