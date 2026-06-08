<?php
namespace App\Imports;

use App\Models\Resident;

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Exception;

class AppointmentAnalysisReportImport extends AbstractReportImport
{
    /**
     * AppointmentAnalysisReportImport constructor.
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
        if(!$this->facilitiesValidation($rows, 0, null)) return;

        foreach ($rows as $index => $row){
            if ($index == 0) {
                AbstractReportImport::$csvHeaders = $row->toArray();
                continue;
            }
            if($index > 0) {
                $facility = $this->getFacilityByName($row[0]);
                if(!$facility || !$facility->enabled) continue;

                $resident = $this->getResident($facility, $row[21], $row);
                if(!$resident) continue;

                $this->currentRow = $row->toArray();
                $this->workflowService->createWorkflowOnImport($this->report, $this->currentRow, $this->workflowTemplates, $this->company->id, $resident, $facility);
            }
        }

        $this->afterImport();
    }

    /**
     * @param $facility
     * @param $residentId
     * @param $row
     * @return mixed
     */
    protected function getResident($facility, $residentId, $row)
    {
        if(Arr::has($this->residents, $residentId)){
            return $this->residents[$residentId];
        } else {
            $resident = Resident::firstWhere([
                'facility_id' => $facility->id,
                'first_name' => trim($row[2]),
                'last_name' => trim($row[25]),
                'middle_name' => $this->getResidentData($row[21], 'middle_name'),
                'company_id' => $this->company->id
            ]);
            return $this->residents[$residentId] = $resident ?
                $this->updateResident($row, $resident, $facility) : $this->createResident($row, $facility);
        }
    }

    /**
     * @param $row
     * @param $facility
     */
    protected function createResident($row, $facility)
    {
        $residentData = [
            'facility_id' => $facility->id,
            'first_name' => trim($row[2]),
            'last_name' => trim($row[25]),
            'middle_name' => $this->getResidentData($row[21], 'middle_name'),
            'company_id' => $this->company->id
        ];

        $resident = $this->residentRepository->createNew($residentData);
        $this->residentRepository->save($resident);
        return $resident;
    }

    /**
     * @param $residentData
     * @param $field
     * @return mixed|string
     */
    private function getResidentData($residentData, $field)
    {
        $data = null;
        switch ($field){
            case 'last_name':
                preg_match('#(.*?)\,#', trim($residentData), $matches);
                $data = $matches[1];
                break;
            case 'first_name':
                $data = trim(str_replace(',', '', strrchr($residentData, ',')));
                if(substr_count($data, ' ')){
                    preg_match('#(.*?)\ #', $data, $matches);
                    $data = $matches[1];
                }
                break;
            case 'middle_name':
                $firstNameAndMiddleName = trim(str_replace(',', '', strrchr($residentData, ',')));
                !substr_count($firstNameAndMiddleName, ' ') ? : $data = substr(trim(strrchr($residentData, ' ')),0,1);
                break;
        }
        return  $data;
    }
}
