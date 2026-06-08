<?php
namespace App\Imports;

use App\Models\NoteEMR;
use App\Models\Import;

use Carbon\Carbon;
use Exception;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Events\BeforeImport;
use Maatwebsite\Excel\Events\AfterImport;
use Illuminate\Support\Arr;

/**
 * Class ARAgingReportImport
 * @package App\Imports
 */
class CentralReachReceivablesWithDefaultBucketsReportImport extends AbstractBalanceReportImport
{
    /**
     * @var array
     */
    private $balancesForCreate = [];

    /**
     * @var array
     */
    private $balancesForUpdate = [];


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
        if(!$this->fileValidation($rows)) return;
        if(!$this->facilitiesValidationCustom($rows)) return;

        $this->isNeedUpdateBalances = $this->isTimeFor('update balances');

        if($this->company->external_id == 22){
            $facility_code = $facility_name = "Operations";
        } else if ($this->company->external_id == 71) {
            $facility_code = $facility_name = 'CareLinks ABA';
        } else return;

        foreach ($rows as $index => $row) {
            if ($index == 0) {
                AbstractReportImport::$csvHeaders = $row->toArray();
                continue;
            }
            if($index > 0 && $row[1] && $row[6] && trim($row[6]) !== 'null'){

                if($this->isNeedUpdateBalances){
                    $facility = $this->getFacilityByCode($facility_code, $facility_name);
                    if(!$facility) continue;

                    $resident = $this->getResident($facility, trim($row[6]), $row);
                    if(!$resident) continue;

                    $this->currentRow = $row->toArray();

                    $payerType = $this->getPayerType($row[1]);
                    $desc = $row[4] != "" ? $row[4] : $row[3];
                    $payer = $this->getPayer($payerType, $row[2], null, $desc, null);
                    $this->balanceStoreOrUpdate($row, $resident, $facility, $payer);

                    $payerType = $this->getPayerType("Private");
                    $payer = $this->getPayer($payerType, "Private" , null, "Private", null);
                    $this->balanceStoreOrUpdate($row, $resident, $facility, $payer);
                }
            }
        }

        $this->balancesSave('balancesForCreate');
        $this->balancesSave('balancesForUpdate');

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
        $this->facilities = $this->company->facilities()->get();
        if ($this->facilities->isEmpty()) {
            return true;
        }
        foreach ($rows as $index => $row) {
            if($index > 0) {
                $facilityCode = $facilityName = null;
                if($this->company->external_id == 22){
                    $facilityCode = $facilityName = "Operations";
                } else if ($this->company->external_id == 71) {
                    $facilityCode = $facilityName = 'CareLinks ABA';
                }

                $facilityKey = $facilityName.'_'.$facilityCode;
                $conditions = [
                    'company_id' => $this->company->id,
                    'name' => $facilityName,
                    'code' => $facilityCode,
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
            'resident_id' => trim($row[6]),
            'facility_id' => $facility->id,
            'company_id' => $this->company->id,
            'facility_code_resident_id' => $facility->code.'_'.trim($row[6]),
            'last_name' => trim($row[9]),
            'first_name' => trim($row[8]),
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
                'last_name' => trim($row[9]),
                'first_name' => trim($row[8]),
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
     * @param $balance
     * @return void
     */
    protected function calculateBalances($row, $resident, $facility, $payer, $balance)
    {
        $dataType = !$balance ? 'balancesForCreate' : 'balancesForUpdate';
        $key = $payer->code == "Private" ? $row[6]."Private" : $row[1].$row[2].$row[3].$row[6];
        if(!array_key_exists($key, $this->{$dataType})) {
            if(($payer->code == "Private" && $row[35] == 0 && $row[36] == 0 && $row[37] == 0 &&
                $row[38] == 0 && $row[39] == 0 && $row[40] == 0 && $row[41] == 0
            )) return;
            $this->{$dataType}[$key] = [
                'payer_id' => $payer->id,
                'current' => $payer->code != "Private" ? ((float) $row[28] > 0 ? (float) $row[28] : 0) : (float) $row[35],
                'bucket_30' => $payer->code != "Private" ? ((float) $row[29] > 0 ? (float) $row[29] : 0) : (float) $row[36],
                'bucket_60' => $payer->code != "Private" ? ((float) $row[30] > 0 ? (float) $row[30] : 0) : (float) $row[37],
                'bucket_90' => $payer->code != "Private" ? ((float) $row[31] > 0 ? (float) $row[31] : 0) : (float) $row[38],
                'bucket_120' => $payer->code != "Private" ? ((float) $row[32] > 0 ? (float) $row[32] : 0) : (float) $row[39],
                'bucket_150' => 0,
                'bucket_180' => $payer->code != "Private" ? ((float) $row[33] > 0 ? (float) $row[33] : 0) : (float) $row[40],
                'bucket_210' => 0,
                'bucket_240' => 0,
                'bucket_270' => 0,
                'bucket_300' => 0,
                'bucket_330' => 0,
                'bucket_360' => $payer->code != "Private" ? ((float) $row[34] > 0 ? (float) $row[34] : 0) : (float) $row[41],
                'meta' => [
                    'row' => $row,
                    'facility_code' => $facility->code,
                    'balance' => $balance
                ],
            ];
            $payer->code == "Private" ? : $this->{$dataType}[$key]['insurance_co'] = trim($row[5]);
            if(!$balance) {
                $this->{$dataType}[$key]['company_id'] = $this->company->id;
                $this->{$dataType}[$key]['resident_id'] = $resident->id;
                $this->{$dataType}[$key]['facility_id'] = $facility->id;
            } else {
                $this->{$dataType}[$key]['deleted_at'] = Null;
            }
        } else {
            $this->{$dataType}[$key]['current'] += $payer->code != "Private" ? ((float) $row[28] > 0 ? (float) $row[28] : 0) : (float) $row[35];
            $this->{$dataType}[$key]['bucket_30'] += $payer->code != "Private" ? ((float) $row[29] > 0 ? (float) $row[29] : 0) : (float) $row[36];
            $this->{$dataType}[$key]['bucket_60'] += $payer->code != "Private" ? ((float) $row[30] > 0 ? (float) $row[30] : 0) : (float) $row[37];
            $this->{$dataType}[$key]['bucket_90'] += $payer->code != "Private" ? ((float) $row[31] > 0 ? (float) $row[31] : 0) : (float) $row[38];
            $this->{$dataType}[$key]['bucket_120'] += $payer->code != "Private" ? ((float) $row[32] > 0 ? (float) $row[32] : 0) : (float) $row[39];
            $this->{$dataType}[$key]['bucket_180'] += $payer->code != "Private" ? ((float) $row[33] > 0 ? (float) $row[33] : 0) : (float) $row[40];
            $this->{$dataType}[$key]['bucket_360'] += $payer->code != "Private" ? ((float) $row[34] > 0 ? (float) $row[34] : 0) : (float) $row[41];
        }
        $this->{$dataType}[$key]['total'] =
            $this->{$dataType}[$key]['current'] +
            $this->{$dataType}[$key]['bucket_30'] +
            $this->{$dataType}[$key]['bucket_60'] +
            $this->{$dataType}[$key]['bucket_90'] +
            $this->{$dataType}[$key]['bucket_120'] +
            $this->{$dataType}[$key]['bucket_180'] +
            $this->{$dataType}[$key]['bucket_360'];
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
        $this->calculateBalances($row, $resident, $facility, $payer, null);
        return true;
    }

    /**
     * @param $row
     * @param $resident
     * @param $balance
     * @param $facility
     * @param $payer
     * @return mixed
     */
    protected function balanceUpdate($row, $resident, $balance, $facility, $payer)
    {
        if($balance && $facility->enabled) {
            $this->calculateBalances($row, $resident, $facility, $payer, $balance);
        } elseif($balance && !$balance->deleted_at && !$facility->enabled){
            $balance->touch();
        }
        return $balance;
    }

    /**
     * @param $dataType
     * @return void
     */
    protected function balancesSave($dataType)
    {
        foreach ($this->{$dataType} as $item){
            $metaData = $item['meta'];
            unset($item['meta']);
            if($dataType == 'balancesForCreate') {
                $balance = $this->balanceRepository->createNew($item);
                $this->balanceRepository->save($balance);
                $balance->badges()->create([]);
            } else {
                $balance = $metaData['balance'];
                $balance->update($item);
                !$balance->updated_at->lt($this->import->created_at) ?: $balance->touch();
            }
            $facility = $this->facilities->firstWhere('code', $metaData['facility_code']);
            if($balance && !$balance->deleted_at && $facility->enabled) {
                $resident = $this->residents[$facility->code.'_'.trim($metaData['row'][6])];
                $this->workflowService->createWorkflowOnImport($this->report, $this->currentRow, $this->workflowTemplates, $this->company->id, $resident, $facility, $balance);
            }
        }
    }
}
