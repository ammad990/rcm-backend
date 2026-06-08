<?php
namespace App\Imports;

use Exception;

use Illuminate\Support\Collection;

class ActionSummaryReportImport extends AbstractReportImport
{
    const ACTION_CODE_DESCRIPTION = 6;
    const EFFECTIVE_DATE = 10;
    const PAYER = 13;
    const PRIOR_PAYER = 12;
    /**
     * ActionSummaryReportImport constructor.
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
        if(!$this->fileValidation($rows)) return;
        if(!$this->facilitiesValidation($rows, 1, 0)) return;

        foreach ($rows as $index => $row){
            if ($index == 0) {
                AbstractReportImport::$csvHeaders = $row->toArray();
                continue;
            }
            if ($index > 0 && $row[1]) {
                $facility = $this->getFacilityByCode($row[0], $row[1]);
                if(!$facility || !$facility->enabled) continue;

                $resident = $this->getResident($facility, trim($row[4]), $row);
                if(!$resident) continue;
                //Get Balance using Payer in Action Summary
                $balance = null;
                $payer = $this->getPayerByName($row[self::PAYER]);
                if($payer){
                  $balance = $this->getBalanceWithPayer($facility->id, $resident->id, $payer->id);
                }
                $this->currentRow = $row->toArray();
                $this->workflowService->createWorkflowOnImport($this->report, $this->currentRow, $this->workflowTemplates, $this->company->id, $resident, $facility, $balance);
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
        $residentData = [
            'resident_id' => trim($row[4]),
            'facility_id' => $facility->id,
            'company_id' => $this->company->id,
            'facility_code_resident_id' => trim($row[0]).'_'.trim($row[4]),
            'last_name' => trim($row[3]),
            'first_name' => trim($row[2]),
            'discharged_status' => $row[7],
        ];
        !in_array($row[5],  ['AA', 'RA', 'TI']) ? : $residentData['admit'] = $row[10].' '.$row[11];

        $resident = $this->residentRepository->createNew($residentData);
        $this->residentRepository->save($resident);
        return $this->getResident($facility, trim($row[4]), $row) ;
    }

    /**
     * @param $row
     * @param $resident
     * @param $facility
     * @return mixed
     */
    protected function updateResident($row, $resident, $facility)
    {
        $residentData = [
            'last_name' => trim($row[3]),
            'first_name' => trim($row[2]),
            'discharged_status' => $row[7],
        ];

        !in_array($row[5], ['AA', 'RA', 'TI']) ?: $residentData['admit'] = $row[10] . ' ' . $row[11];

        $resident->update($residentData);
        return $resident;
    }
}
