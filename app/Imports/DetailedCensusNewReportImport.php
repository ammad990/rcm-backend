<?php
namespace App\Imports;

use App\Models\Log;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class DetailedCensusNewReportImport extends AbstractReportImport
{
    const ADMISSION_DATE  = 4;
    const CLIENT_ID   = 3;
    const CLIENT_FULL_NAME   = 2;
    const PAYER = 10;
    const PAYERCODE = 9;
    /**
     * DetailedCensusNewReportImport constructor.
     * @param $reportIdt
     * @param $importId
     */
    public function __construct($reportIdt, $importId)
    {
        parent::__construct($reportIdt, $importId);
    }

    /**
     * @param Collection $rows
     * @throws \Exception
     */
    public function collection(Collection $rows)
    {
        if(!$this->fileValidation($rows)) return;
        if(!$this->facilitiesValidation($rows, 0, 1)) return;

        foreach ($rows as $index => $row)
        {
            if ($index == 0) {
                AbstractReportImport::$csvHeaders = $row->toArray();
                continue;
            }
            if ($index > 0 && $row[1] ) {

                $facility = $this->getFacilityByCode($row[1], $row[0]);
                if(!$facility || !$facility->enabled) continue;

                $resident = $this->getResident($facility, $row[3], $row);
                if(!$resident) continue;
                $code = $row[self::PAYERCODE];
                $desc  = $row[self::PAYER];
                $payer = $this->getPayer(null, $code, null, $desc, null);
                $this->currentRow = $row->toArray();
                $rows[$index-1][3] != $row[3] ? : $this->currentRow['before_row'] = $rows[$index-1];
                count($rows) == ($index+1) || $rows[$index+1][3] != $row[3] ? : $this->currentRow['next_row'] = $rows[$index+1];

                $this->workflowService->createWorkflowOnImport($this->report, $this->currentRow, $this->workflowTemplates, $this->company->id, $resident, $facility, null, null, null, $payer);

            }
        }

        $this->afterImport();
    }

    /**
     * @param $row
     * @param $facility
     * @return mixed|void
     */
    protected function createResident($row, $facility)
    {
        $residentName = self::getResidentName($row[self::CLIENT_FULL_NAME]);

        $residentData = [
            'resident_id'   => trim($row[self::CLIENT_ID]),
            'facility_id'   => $facility->id,
            'facility_code_resident_id' => $facility->code.'_'.trim($row[self::CLIENT_ID]),
            'first_name'    => $residentName['first_name'],
            'middle_name'   => $residentName['middle_name'],
            'last_name'     => $residentName['last_name'],
            'company_id'    => $this->company->id
        ];

        $resident = $this->residentRepository->createNew($residentData);
        $this->residentRepository->save($resident);

        return $resident;
    }

    protected function updateResident($row, $resident, $facility)
    {
        $residentData = [
            'discharged_date' => empty(trim($row[5])) ? null : trim($row[5]),
            'admit' => self::validateDateFormat($row[4]),
        ];
        $resident->update($residentData);

        return $resident;
    }
    /**
     * @param string $fullName
     * @return array
     */
    public static function getResidentName(string $fullName = ''): array
    {
        $array = explode(' ', $fullName);

        if (count($array) > 2) {
            return [
                'first_name'    => $array[0] ?? null,
                'middle_name'   => $array[1] ?? null,
                'last_name'     => $array[2] ?? null,
            ];
        }

        return [
            'first_name'    => $array[0] ?? null,
            'middle_name'   => null,
            'last_name'     => $array[1] ?? null,
        ];
    }

    public static function validateDateFormat($date)
    {
        $date = trim($date);

        if (empty($date)) {
            return null;
        }

        try {
            return Carbon::parse($date)->format('Y-m-d H:i:s');
        } catch (\Exception $e) {
            Log::error('Invalid admit date format: ' . $date . ' - ' . $e->getMessage());
            return null;
        }
    }
}

