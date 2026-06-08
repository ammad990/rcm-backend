<?php
namespace App\Imports;

use App\Models\NoteEMR;
use App\Models\Import;

use Carbon\Carbon;
use Exception;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Events\BeforeImport;
use Maatwebsite\Excel\Events\AfterImport;
use Illuminate\Support\Str;

/**
 * Class ARAgingReportImport
 * @package App\Imports
 */
class ARAgingHealthpacReportImport extends AbstractBalanceReportImport
{
    private $storedNotes = [];
    /**
     * ARAgingReportImport constructor.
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
        if(!$this->fileValidation($rows, 5)) return;
        if(!$this->facilitiesValidationCustom($rows)) return;

        foreach ($rows as $index => $row){
            if($index > 5 && Str::contains($row[1], $this->report->columns[1]) && !$this->fileValidation($rows, $index)) return;
        }

        $this->isNeedUpdateBalances = $this->isTimeFor('update balances');
        $facility = false;
        $payer = false;
        $rows = $rows->reverse();

        foreach ($rows as $index => $row) {

            if ($index == 0) {
                AbstractReportImport::$csvHeaders = $row->toArray();
            }

            switch ($row[0]){
                case '******LOC******':
                    $facility = $this->getFacilityByCode($row[1], $row[2].' ('.$row[1].')');
                    break;
                case '**PRIM**':
                    $code = (float)$row[5] == 0.0 ? trim($row[1]) : 'PATIENT DUE';
                    $desc = (float)$row[5] == 0.0 ? trim($row[2]) : 'PATIENT DUE';
                    $payer = $this->getPayer(null, $code, null, $desc, null);
                    break;
                case null:
                    if(strpos($row[1], 'LNK.') === false || !$facility || !$payer) break;
                    if($this->isNeedUpdateBalances){
                            $resident = $this->getResident($facility, trim($row[1]), $row);
                            if(!$resident) break;

                            $balance = $this->balanceStoreOrUpdate($row, $resident, $facility, $payer);
                            if(!$balance || $balance->deleted_at || !$facility->enabled) break;

                            $this->currentRow = $row->toArray();
                            $this->workflowService->createWorkflowOnImport($this->report, $this->currentRow, $this->workflowTemplates, $this->company->id, $resident, $facility, $balance);

                            $this->noteStore($row, $resident->id, $balance);

                    } elseif(!empty($row[20])){
                        $balance = $this->balanceRepository->searchByRelation($this->company->id, trim($row[1]), $facility->code, $payer->code)->first();
                        !$balance || $balance->deleted_at ? : $this->noteStore($row, $balance->resident_id, $balance);
                    }

                    break;
            }
        }

        $eventText = $this->isNeedUpdateBalances ? Import::EVENT_UPDATE_BALANCES.', '.Import::EVENT_ADD_NOTES : Import::EVENT_ADD_NOTES;
        $this->afterImport($eventText);
    }

    /**
     * @param $rows
     * @return bool
     */
    protected function facilitiesValidationCustom($rows)
    {
        $facilities = [];

        if($this->company->facilities()->count() == 0) return true;

        foreach ($rows as $index => $row) {
            if($row[0] == '******LOC******') {
                $facilityKey = $row[2].' ('.$row[1].')_'.$row[1];
                $conditions = [
                    'company_id' => $this->company->id,
                    'name' => $row[2].' ('.$row[1].')',
                    'code' => $row[1],
                ];
                if($facilityKey && !Arr::has($facilities, $facilityKey)) {
                    $facilities[$facilityKey] = $this->facilityRepository->getWhere($conditions);
                }
            }
        }

        if(count(array_filter(array_values($facilities))) == 0){
            $message = __('exception.file_facilities_invalid', [
                'current_report_name' => str_replace(['../reports/', './reports/'], '', $this->import->file_name),
            ]);
            $this->storeReportImportError($message);
            return false;
        }
        return true;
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
            'resident_id' => trim($row[1]),
            'facility_id' => $facility->id,
            'company_id' => $this->company->id,
            'facility_code_resident_id' => $facility->code.'_'.trim($row[1]),
            'last_name' => $this->parseResidentInfo($row[2], 'last_name'),
            'first_name' => $this->parseResidentInfo($row[2], 'first_name'),
            'middle_name' => $this->parseResidentInfo($row[2], 'middle_name'),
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
                'last_name' => $this->parseResidentInfo($row[2], 'last_name'),
                'first_name' => $this->parseResidentInfo($row[2], 'first_name'),
                'middle_name' => $this->parseResidentInfo($row[2], 'middle_name'),
            ];

            $resident->update($residentData);
        }

        return $resident;
    }


    /**
     * @param $row
     * @param $resident
     * @param $facility
     * @param $payer
     * @return bool
     */
    protected function balanceStore($row, $resident, $facility, $payer)
    {
        if(!$facility->enabled) return false;

        $balanceData = [
            'company_id' => $this->company->id,
            'resident_id' => $resident->id,
            'facility_id' => $facility->id,
            'payer_id' => $payer->id,

            'total' => (float)trim($row[5]) !=0 ? (float)trim($row[5]) : ((float)trim($row[6]) != 0 ? (float)trim($row[6]) : 0.00),
            'current' => trim($row[7]) ? trim($row[7]) : 0.00,
            'bucket_30' => trim($row[8]) ? trim($row[8]) : 0.00,
            'bucket_60' => trim($row[9]) ? trim($row[9]) : 0.00,
            'bucket_90' => trim($row[10]) ? trim($row[10]) : 0.00,
            'bucket_120' => trim($row[11]) ? trim($row[11]) : 0.00,
            'bucket_150' => trim($row[12]) ? trim($row[12]) : 0.00,
            'bucket_180' => trim($row[13]) ? trim($row[13]) : 0.00,
            'bucket_210' => trim($row[14]) ? trim($row[14]) : 0.00,
            'bucket_240' => trim($row[15]) ? trim($row[15]) : 0.00,
            'bucket_270' => trim($row[16]) ? trim($row[16]) : 0.00,
            'bucket_300' => trim($row[17]) ? trim($row[17]) : 0.00,
            'bucket_330' => trim($row[18]) ? trim($row[18]) : 0.00,
            'bucket_360' => trim($row[19]) ? trim($row[19]) : 0.00,
        ];

        $balance = $this->balanceRepository->createNew($balanceData);
        $this->balanceRepository->save($balance);
        $balance->badges()->create([]);
        return $balance;
    }

    /**
     * @param $row
     * @param $resident
     * @param $facility
     * @param $payer
     * @return mixed
     */
    protected function balanceUpdate($row, $resident, $balance, $facility, $payer)
    {
        if($balance && $facility->enabled) {
            $balanceData = [

                'total' => (float)trim($row[5]) !=0 ? (float)trim($row[5]) : ((float)trim($row[6]) != 0 ? (float)trim($row[6]) : 0.00),
                'current' => trim($row[7]) ? trim($row[7]) : 0.00,
                'bucket_30' => trim($row[8]) ? trim($row[8]) : 0.00,
                'bucket_60' => trim($row[9]) ? trim($row[9]) : 0.00,
                'bucket_90' => trim($row[10]) ? trim($row[10]) : 0.00,
                'bucket_120' => trim($row[11]) ? trim($row[11]) : 0.00,
                'bucket_150' => trim($row[12]) ? trim($row[12]) : 0.00,
                'bucket_180' => trim($row[13]) ? trim($row[13]) : 0.00,
                'bucket_210' => trim($row[14]) ? trim($row[14]) : 0.00,
                'bucket_240' => trim($row[15]) ? trim($row[15]) : 0.00,
                'bucket_270' => trim($row[16]) ? trim($row[16]) : 0.00,
                'bucket_300' => trim($row[17]) ? trim($row[17]) : 0.00,
                'bucket_330' => trim($row[18]) ? trim($row[18]) : 0.00,
                'bucket_360' => trim($row[19]) ? trim($row[19]) : 0.00,

                'payer_id' => $payer->id,
                'deleted_at' => Null,
            ];
            $balance->update($balanceData);
            !$balance->updated_at->lt($this->import->created_at) ? : $balance->touch();
        } elseif($balance && !$balance->deleted_at && !$facility->enabled){
            $balance->touch();
        }

        return $balance;
    }

    /**
     * @param $date
     * @return null|string
     */
    private function formatDataForNote($date)
    {
        try{
            return Carbon::createFromFormat('m/d/y H:i:s' , substr($date, 0, 8).' 00:00:00')->toDateTimeString();
        } catch (Exception $e){}
    }

    /**
     * @param $row
     * @param $residentId
     * @param $balance
     */
    private function noteStore($row, $residentId, $balance)
    {
        if($balance->deleted_at) return;
        $i=20;
        while (!empty($row[$i]) && $date = $this->formatDataForNote(trim($row[$i]))) {
            $note = trim(substr($row[$i], 9));

            $noteData = [
                'date' => $date,
                'note' => $note,
                'resident_id' => $residentId,
                'balance_id' => $balance->id
            ];


            if(!Str::contains($note, ['Carrier changed from', 'Class Changed from', 'Eligibility Inquiry', 'New Primary Carrier']) &&
                !in_array($residentId.' '.$balance->id.' '.$row[$i], $this->storedNotes ) &&
                !NoteEMR::firstWhere($noteData)){

                NoteEMR::create($noteData);
                $this->storedNotes[] = $residentId.' '.$balance->id.' '.$row[$i];
                $this->balanceRepository->increaseEMRNotes($residentId);
            }
            $i++;
        }
    }

    private function parseResidentInfo($data, $fieldName)
    {
        $name = Str::of($data)->replace('(Q)', '')->trim();
        switch ($fieldName){
            case 'last_name':
                return Str::of($name)->length() ? trim(Str::before($name, ',')) : null;
            case 'first_name':
                $str = Str::of($name)->contains(',') ? trim(Str::after($name, ',')) : null;
                return  Str::of($name)->length() ? Str::before($str, ' ') : null;
            case 'middle_name':
                $str = Str::of($name)->contains(',') ? trim(Str::after($name, ',')) : null;
                return Str::of($str)->contains(' ') ? Str::after($str, ' ') : null;
            default:
                return null;
        }
    }
}
