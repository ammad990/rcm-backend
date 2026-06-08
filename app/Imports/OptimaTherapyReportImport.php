<?php
namespace App\Imports;

use Carbon\Carbon;

use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterImport;

class OptimaTherapyReportImport extends AbstractReportImport implements WithEvents
{

    const PT_KEY = 8;
    const OT_KEY = 10;
    const ST_KEY = 16;
    const RESIDENT_ID = 5;
    const RESIDENT_NAME = 0;

    public function __construct($reportId, $importId)
    {
        parent::__construct($reportId, $importId);
    }

    /**
     * @param Collection $rows
     * @throws \Exception
     */
    public function collection(Collection $rows)
    {
        if($this->import->error || !$this->fileValidation($rows, 10)) return;

        $facilityCode = $rows[1][0];

        $columns = $rows[10]->toArray();
        //PT
        $columns[self::PT_KEY] = $rows[9][self::PT_KEY].'_'.$columns[self::PT_KEY];
        //OT
        $columns[self::OT_KEY] = $rows[9][self::OT_KEY].'_'.$columns[self::OT_KEY];
        //ST
        $columns[self::ST_KEY] = $rows[9][self::ST_KEY].'_'.$columns[self::ST_KEY];

        $report = $this->report->replicate()->fill([
            'columns' => $columns,
        ]);
        $report->id = $this->report->id;

        $endTable = false;
        foreach ($rows as $rowKey => $row)
        {
            if ($rowKey == 0) {
                AbstractReportImport::$csvHeaders = $row->toArray();
                continue;
            }
            if($rowKey >= 11 && !$endTable) {
                $row[self::RESIDENT_NAME] ? : $endTable = true;
                if(!$endTable) {
                    $facility = $this->getFacilityByCode($facilityCode, false);
                    if(!$facility || !$facility->enabled) continue;

                    $resident = $this->getResident($facility, $row[self::RESIDENT_ID], $row);
                    if(!$resident) continue;

                    $currentRow = $row->toArray();
                    $currentRow[self::PT_KEY] = $this->formatData($row[self::PT_KEY]);
                    $currentRow[self::OT_KEY] = $this->formatData($row[self::OT_KEY]);
                    $currentRow[self::ST_KEY] = $this->formatData($row[self::ST_KEY]);

                    !$resident ?: $this->workflowService->createWorkflowOnImport($report, $currentRow, $this->workflowTemplates, $this->company->id, $resident, $facility);
                }
            }
        }
    }

    /**
     * @param $row
     * @param $facility
     * @return mixed
     */
    protected function createResident($row, $facility)
    {
        $name = explode (',', $row[self::RESIDENT_NAME]);
        $first_name = trim($name[1]);
        $middle_name = null;
        if(strpos($first_name, ' ') !== false) {
            $first_middle_name = explode (' ', $first_name);
            $first_name = $first_middle_name[0];
            $middle_name = $first_middle_name[1];
        }
        $residentData = [
            'resident_id' => trim($row[self::RESIDENT_ID]),
            'facility_id' => $facility->id,
            'company_id' => $this->company->id,
            'facility_code_resident_id' => $facility->code.'_'.trim($row[self::RESIDENT_ID]),
            'last_name' => ucfirst(strtolower(trim($name[0]))) ,
            'first_name' => ucfirst(strtolower($first_name)),
        ];
        !$middle_name ?: $residentData['middle_name'] = $middle_name;
        $resident = $this->residentRepository->createNew($residentData);
        $this->residentRepository->save($resident);
        return $resident;
    }

    /**
     * @param $date
     * @return string|null
     * @throws \Exception
     */
    protected function formatData($date)
    {
        if($date){
            return Carbon::instance(Date::excelToDateTimeObject($date))->toDateTimeString();
        }
        return Null;
    }

    /**
     * @return array
     */
    public function registerEvents(): array
    {
        return [
            AfterImport::class => [$this, 'afterImportAllShits'],
        ];
    }

    public function afterImportAllShits(AfterImport $event)
    {
        if(!$this->import->error){
            $this->afterImport();
        }
    }
}
