<?php
namespace App\Imports;
use Carbon\Carbon;
use Illuminate\Support\Collection;
class PCCUBClaimsNotGeneratedReportImport extends AbstractReportImport
{
    const FACILITY_NAME = 0;
    const INTERNAL_FACILITY_ID = 1;
    const RESIDENT_NAME = 2;
    const RESIDENT_ID = 3;
    const SYSTEM_NOTIFICATION = 4;
    const PAYER_TYPE = 5;
    const PAYER = 6;
    const AMOUNT = 7;
    const LAST_UB_FROM = 8;
    const LAST_UB_TO = 9;
    const END_DATE = 10;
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
            $payerType = $this->getPayerType($row[self::PAYER_TYPE]);
            $payer = null;
            //Get payer code from payer desc in column 6
            $code = $this->extractPayerCode($row[self::PAYER]);
            $desc  = trim(preg_replace("/\([^)]+\)/", '', $row[self::PAYER]));
            if($code){
                $payer = $this->getPayerByCode($code, null);
                if(!$payer) continue;
            }
            $this->currentRow = $row->toArray();
            $this->workflowService->createWorkflowOnImport($this->report, $this->currentRow, $this->workflowTemplates, $this->company->id, $resident, $facility, null, null, null, $payer, $payerType);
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
    /**
     * @param $payerDesc
     * @return code
     */
    protected function extractPayerCode($payer)
    {
        $code = null;
        $match = "/\(([^)]+)\)/";
        if (preg_match($match, $payer, $matches)) {
            $extractedCode = $matches[1];
            $code =$extractedCode;
        }
        return $code;
    }

}
