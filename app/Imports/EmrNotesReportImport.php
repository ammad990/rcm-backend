<?php

namespace App\Imports;

use App\Models\Company;
use App\Models\InsuranceCompany;
use App\Models\NoteEMR;
use App\Models\Import;
use App\Models\Payer;
use App\Models\Balance;

use Carbon\Carbon;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Events\BeforeImport;
use Maatwebsite\Excel\Events\AfterImport;

/**
 * Class EmrNotesReportImport
 * @package App\Imports
 */
class EmrNotesReportImport extends AbstractBalanceReportImport
{
    const FACILITY_NAME = 0;
    const FACILITY_ID = 1;
    const RESIDENT_ID = 2;
    const PAYER_ID = 5;
    const PAYER_CODE = 6;
    const PAYER_CODE2 = 7;
    const PAYER_NAME = 8;
    const PAYER_TYPE_NAME = 9;
    const BALANCE = 10;
    const ACTIVITY_ID = 11;
    const ACTIVITY_DATE = 12;
    const NOTE_TYPE = 13;
    const TEMPLATE_NAME = 14;
    const NOTE_DATE = 15;
    const ACTIVITY_CREATED_BY = 16;
    const CREATED_BY = 17;
    const NOTE = 18;

    /**
     * EmrNotesReportImport constructor.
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
        if (!$this->facilitiesValidation($rows, 0, 1)) return;

        //get company id !!! not company external_id
        $companyId = $this->getCompaniesId();
        foreach ($rows as $index => $row) {
            if ($index > 0) {
                $this->isNeedUpdateBalances = false;
                $facility = $this->getFacilityByCode($row[self::FACILITY_ID], $row[self::FACILITY_NAME]);
                if (!$facility) continue;
                $resident = $this->getResident($facility, trim($row[self::RESIDENT_ID]), $row);
                if (!$resident) continue;
                $balance = null;
                if($row[self::PAYER_ID] != '-2'){
                    $payerType = $this->getPayerType($row[self::PAYER_TYPE_NAME]);
                    $payer = $this->getPayer($payerType, $row[self::PAYER_CODE], $row[self::PAYER_CODE2], $row[self::PAYER_NAME], null);
                    $balance = $this->getBalance($resident, $facility, $payer);
                                       
                }else{
                    $payer = $this->getPayerWithTemplateName($resident, $facility, $row[self::TEMPLATE_NAME]);
                    if($payer){
                        $balance = $this->getBalance($resident, $facility, $payer);
                    }else{
                        $balance = $this->getBalance($resident, $facility, null, $row[self::BALANCE]);
                    }
                } 
                if($balance){
                    $this->noteStore($row, $resident->id, $balance);
                }

                $this->afterImport();
            }
        }
    }

    /**
     * @param $resident
     * @param $facility
     * @param $payer
     * @return bool|mixed
     */
    protected function getBalance($resident, $facility, $payer, $amount = null)
    {
        $conditions = [
            'company_id' => $this->company->id,
            'resident_id' => $resident->id,
            'facility_id' => $facility->id,
            'payer_id' => $payer->id
        ];
        if($amount){
           unset($conditions['payer_id']); 
           $conditions['total'] =  $amount;
        }
        $balance = $this->balanceRepository->getWhereWithTrashed($conditions);
        return $balance;
    }
    /**
     * @param $row
     * @param $residentId
     * @param $balance
     */
    private function noteStore($row, $residentId, $balance)
    {
        if ($balance && !$balance->deleted_at) {
            if (strpos($row[self::NOTE_DATE], '-') !== null) {
                try {
                    $row[self::ACTIVITY_DATE] = Carbon::parse($row[self::ACTIVITY_DATE])->format('n/j/Y H:i');
                } catch (Exception $exception) {
                    $row[self::NOTE_DATE] = null;
                }
            }
            $activityDate = $this->formatDataForNote($row[self::ACTIVITY_DATE]);
            $activityId = $row[self::ACTIVITY_ID];
            $normalizeNote = preg_replace('/[^a-zA-Z0-9]/', '', trim($row[self::NOTE]));
            $noteData = [
                'created_by' => $row[self::ACTIVITY_CREATED_BY],
                'date' => $activityDate,
                'type' => $row[self::NOTE_TYPE],
                'note' => trim($row[self::NOTE]),
                'resident_id' => $residentId,
                'balance_id' => $balance->id,
                'activity_id' => $activityId,
                'data_source' => NoteEMR::DATASOURCE
            ];
            if(!empty(trim($row[self::NOTE]))){
                $noteExists = NoteEMR::where('activity_id',$activityId)->exists();
                if (!$noteExists) {
                    NoteEMR::create($noteData);
                    $this->balanceRepository->increaseEMRNotes($residentId, $balance->id);
                }
            }
        }
    }
    /**
     * @param $date
     * @return null|string
     */
    private function formatDataForNote($date): ?string
    {
        try {
            return $date ?
                Carbon::createFromFormat('n/j/Y H:i', substr($date, 0, 16))->toDateTimeString() : Null;
        } catch (Exception $exception) {
            return null;
        }
    }
}
