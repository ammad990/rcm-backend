<?php

namespace App\Imports;

use App\Imports\Helpers\RowShiftDetector;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Events\BeforeImport;
use Maatwebsite\Excel\Events\AfterImport;
use Illuminate\Support\Facades\DB;
use App\Models\Payer;
use Log as MessageLog;

/**
 * Class ARAgingReportImport
 * @package App\Imports
 */
class ARAgingKleinReportImport extends AbstractBalanceReportImport
{
    use RowShiftDetector;
    const RESIDENT_ADMIT_DATE = 30;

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
        if (!$this->fileValidation($rows)) return;
        if (!$this->facilitiesValidation($rows, 5, 4)) return;

        $this->isNeedUpdateBalances = $this->isTimeFor('update balances');
        foreach ($rows as $index => $row) {
            if ($index == 0) {
                AbstractReportImport::$csvHeaders = $row->toArray();
                continue;
            }
            if ($index > 0 && $row[5] && $row[9] && trim($row[9]) !== 'null') {

                if ($this->isNeedUpdateBalances) {
                    $facility = $this->getFacilityByCode($row[4], $row[5]);
                    if (!$facility) continue;

                    $resident = $this->getResident($facility, trim($row[9]), $row);
                    if (!$resident) continue;

                    $this->currentRow = $row->toArray();
                    $payerType = $this->getPayerType($row[8]);
                    $payer = $this->getPayer($payerType->id, $row[6], NULL, $row[7], NULL);
                    $balance = $this->getBalance($row, $facility, $resident, $payerType, $payer);
                    if (!$balance || $balance->deleted_at || !$facility->enabled) continue;

                    $this->workflowService->createWorkflowOnImport($this->report, $this->currentRow, $this->workflowTemplates, $this->company->id, $resident, $facility, $balance, null, null, $payer, $payerType);
                }
            }
        }

        $this->import->update(['row_shift' => $this->row_shift, 'non_zero_rows' => $this->non_zero_row_update, 'left_shift' => $this->row_left_shift]);

        $this->afterImport();
    }

    /**
     * @param $row
     * @param $facility
     * @param $resident
     * @param $payerType
     * @param $payer
     * @return bool|mixed|null
     */
    private function getBalance($row, $facility, $resident, $payerType, $payer)
    {
        if ($payer) {
            $balance = $this->balanceRepository->getWhereWithTrashed([
                'company_id' => $this->company->id,
                'resident_id' => $resident->id,
                'facility_id' => $facility->id,
                'payer_id' => $payer->id
            ]);
            $balance = $balance ?
                $this->balanceUpdate($row, $resident, $balance, $facility, $payer) :
                $this->getBalanceByAdditionalLogic($row, $facility, $resident, $payerType);

        } else $balance = $this->getBalanceByAdditionalLogic($row, $facility, $resident, $payerType);

        return $balance;
    }

    /**
     * @param $row
     * @param $facility
     * @param $resident
     * @param $payerType
     * @return bool|mixed|null
     */
    private function getBalanceByAdditionalLogic($row, $facility, $resident, $payerType)
    {
        $balance = null;
        $potentialPayers = $this->getPotentialPayers($row[6], NULL, $row[7]);
        $payer = $this->getPayer($payerType->id, $row[6], NULL, $row[7], NULL, true);
        $balanceFound = false;
        if ($potentialPayers->count() > 0) {
            $potentialPayers->each(function ($potentialPayer) use ($row, $facility, $resident, &$balance, $payer, &$balanceFound) {
                $balance = $this->balanceRepository->getWhereWithTrashed([
                    'company_id' => $this->company->id,
                    'resident_id' => $resident->id,
                    'facility_id' => $facility->id,
                    'payer_id' => $potentialPayer->id
                ]);
                if ($balance) {
                    $balanceFound = true;
                    $balance = $this->balanceUpdate($row, $resident, $balance, $facility, $payer);
                    DB::table('balances')->where([
                        'company_id' => $this->company->id,
                        'facility_id' => $facility->id,
                        'payer_id' => $potentialPayer->id
                    ])
                        ->update(['payer_id' => $payer->id]);
                }
                if (!$potentialPayer->balances()->withTrashed()->count()) $potentialPayer->delete();
            });
            if (!$balanceFound) $balance = $this->balanceStore($row, $resident, $facility, $payer);
        } else $balance = $this->balanceStore($row, $resident, $facility, $payer);

        return $balance;
    }

    /**
     * @param $payerTypeId
     * @param $code
     * @param $code2
     * @param $desc
     * @param $account
     * @param $create
     * @return mixed|null
     */
    protected function getPayer($payerTypeId, $code, $code2, $desc, $account, $create = false)
    {
        if (Arr::has($this->payers, $payerTypeId . '_' . $code . '_' . $code2 . '_' . $desc)) {
            return $this->payers[$payerTypeId . '_' . $code . '_' . $code2 . '_' . $desc];
        }
        if ($create) {
            return $this->payers[$payerTypeId . '_' . $code . '_' . $code2 . '_' . $desc] = $this->payerRepository->updateOrCreate(
                [
                    'company_id' => $this->company->id,
                    'code' => trim($code),
                    'code2' => trim($code2),
                    'desc' => trim($desc),
                ],
                [
                    'type_id' => $payerTypeId,
                    'account' => trim($account),
                ]
            );
        }

        $payer = $this->payerRepository->getWhere([
            'company_id' => $this->company->id,
            'code' => trim($code),
            'code2' => trim($code2),
            'desc' => trim($desc),
        ]);
        if (!$payer) return $payer;
        $payer->update([
            'type_id' => $payerTypeId,
            'account' => trim($account),
        ]);
        return $this->payers[$payerTypeId . '_' . $code . '_' . $code2 . '_' . $desc] = $payer;
    }

    /**
     * @param $code
     * @param $code2
     * @param $desc
     * @return mixed
     */
    protected function getPotentialPayers($code, $code2, $desc)
    {
        return Payer::where([
            'company_id' => $this->company->id,
            'code' => trim($code),
            'code2' => trim($code2)
        ])->where('desc', '!=', $desc)->get();
    }

    /**
     * @param $row
     * @param $facility
     * @return bool|mixed|null
     */
    protected function createResident($row, $facility)
    {
        if (!$facility->enabled) return false;

        $residentData = [
            'resident_id' => trim($row[9]),
            'facility_id' => $facility->id,
            'company_id' => $this->company->id,
            'facility_code_resident_id' => trim($row[4]) . '_' . trim($row[9]),
            'last_name' => trim($row[10]),
            'first_name' => trim($row[11]),
            'middle_name' => trim($row[12]),
            'birth_date' => trim($row[13]) ? trim($row[13]) : Null,
            'discharged_date' => $this->getFormatDate(trim($row[14])),
            'admit' => $this->getResidentAdmitDate($row, self::RESIDENT_ADMIT_DATE),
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
        if ($facility->enabled) {
            $residentData = [
                'last_name' => trim($row[10]),
                'first_name' => trim($row[11]),
                'middle_name' => trim($row[12]),
                'birth_date' => trim($row[13]) ? trim($row[13]) : Null,
                'discharged_date' => $this->getFormatDate(trim($row[14])),
                'admit' => $this->getResidentAdmitDate($row, self::RESIDENT_ADMIT_DATE),
            ];
            $resident->update($residentData);

        }

        return $resident;
    }

    /**
     * @param $date
     * @return string|null
     */
    public function getFormatDate($date): ?string
    {
        if ($date) {
            $formats = ['Y-m-d', 'm/d/Y'];
            foreach ($formats as $format) {
                try {
                    return Carbon::createFromFormat($format, $date)->toDateString();
                } catch (Exception $exception) {
                    continue;
                }
            }
            MessageLog::warning("Invalid date format: " . $date);
            return null;
        }
        return null;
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
        if (!$facility->enabled) return false;

        $balanceData = [
            'company_id' => $this->company->id,
            'resident_id' => $resident->id,
            'facility_id' => $facility->id,
            'payer_id' => $payer->id,
            'policy_number' => trim($row[15]),

            'total' => trim($row[29]),
            'current' => trim($row[28]),
            'bucket_30' => trim($row[27]),
            'bucket_60' => trim($row[26]),
            'bucket_90' => trim($row[25]),
            'bucket_120' => trim($row[24]),
            'bucket_150' => trim($row[23]),
            'bucket_180' => trim($row[22]),
            'bucket_210' => trim($row[21]),
            'bucket_240' => trim($row[20]),
            'bucket_270' => trim($row[19]),
            'bucket_300' => trim($row[18]),
            'bucket_330' => trim($row[17]),
            'bucket_360' => trim($row[16]),
        ];

        $balance = $this->balanceRepository->createNew($balanceData);
        $this->balanceRepository->save($balance);
        $balance->badges()->create([]);
        $this->updatePreviousBalance($balance);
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
        if ($balance && $facility->enabled) {
            $this->updatePreviousBalance($balance);
            $balanceData = [
                'total' => trim($row[29]),
                'current' => trim($row[28]),
                'bucket_30' => trim($row[27]),
                'bucket_60' => trim($row[26]),
                'bucket_90' => trim($row[25]),
                'bucket_120' => trim($row[24]),
                'bucket_150' => trim($row[23]),
                'bucket_180' => trim($row[22]),
                'bucket_210' => trim($row[21]),
                'bucket_240' => trim($row[20]),
                'bucket_270' => trim($row[19]),
                'bucket_300' => trim($row[18]),
                'bucket_330' => trim($row[17]),
                'bucket_360' => trim($row[16]),
                'policy_number' => trim($row[15]),
                'payer_id' => $payer->id,
                'deleted_at' => Null,
            ];

            $this->shiftMatch($balance->toArray(), $balanceData);

            $balance->update($balanceData);
            !$balance->updated_at->lt($this->import->created_at) ?: $balance->touch();
        } elseif ($balance && !$balance->deleted_at && !$facility->enabled) {
            $balance->touch();
        }

        return $balance;
    }
    /**
     * Get the formatted admission date for a resident.
     * @param array $row The row containing resident data.
     * @param int $index The index of the admission date in the row.
     * @return The formatted admission date or null if not set.
     */
    protected function getResidentAdmitDate($row, $index) {
        if(isset($row[$index])) {
            return $this->getFormatDate(trim($row[$index]));
        }else {
            return null;
        }
    }
}
