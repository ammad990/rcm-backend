<?php

namespace App\Imports;

use App\Imports\Helpers\RowShiftDetector;
use App\Models\Balance;
use App\Models\Company;
use App\Models\InsuranceCompany;
use App\Models\NoteEMR;
use App\Models\Import;

use App\Models\Payer;
use App\Models\Resident;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Events\BeforeImport;
use Maatwebsite\Excel\Events\AfterImport;

/**
 * Class ARAging24ReportImport
 * @package App\Imports
 */
class ARAging24ReportImport extends AbstractBalanceReportImport
{

    use RowShiftDetector;

    const PAYER = 13;

    /**
     * ARAging24ReportImport constructor.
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

        $this->isNeedUpdateBalances = $this->isTimeFor('update balances');

        //get company id !!! not company external_id
        $companyId = $this->getCompaniesId();

        $totals = $this->getTotalsByRow($rows, 'Payer Desc', 'Total');

        $this->residents = Resident::where('company_id', $companyId)
            ->orderBy('created_at', 'asc')
            ->get()
            ->unique('facility_code_resident_id')
            ->keyBy('facility_code_resident_id');

        $balances = Balance::withTrashed()->where([
            'company_id' => $companyId,
        ])->get()
            ->mapWithKeys(function (Balance $balance) {
                $key = 'r'.$balance->resident_id.'f'.$balance->facility_id.'p'.$balance->payer_id;
                return [$key => $balance];
            });

        $payers = Payer::where([
            'company_id' => $companyId,
        ])->orderBy('id', 'asc')->get()
            ->mapWithKeys(function (Payer $payer) {
                $key = $payer->code.'_'.$payer->code2;
                return [$key => $payer];
            });   
        foreach ($rows as $index => $row) {
            if ($index == 0) {
                AbstractReportImport::$csvHeaders = $row->toArray();
                continue;
            }

            if ($index > 0 && $row[1] && $row[8] && trim($row[8]) !== 'null') {

                if ($this->isNeedUpdateBalances) {
                    $facility = $this->getFacilityByCode($row[1], $row[0]);
                    if (!$facility) continue;
                    $resident = $this->getResident($facility, trim($row[8]), $row, false);
                    if (!$resident) continue;

                    $this->currentRow = $row;
                    $payerType = $this->getPayerType($row[14]);
                    if (isset($payers[trim($row[11]).'_'.trim($row[12])])) {
                        $payer = $payers[trim($row[11]).'_'.trim($row[12])];
                        $payer->update([
                            'code' => trim($row[11]),
                            'code2' => trim($row[12]),
                            'desc' => trim($row[13]),
                            'type_id' => $payerType ? $payerType->id : null,
                        ]);
                    } else {
                        $payer = $this->payerRepository->createNew([
                            'company_id' => $this->company->id,
                            'code' => trim($row[11]),
                            'code2' => trim($row[12]),
                            'desc' => trim($row[13]),
                            'type_id' => $payerType ? $payerType->id : null,
                        ]);
                        $key = (trim($row[11]).'_'.trim($row[12]).'_'.trim($row[13]));
                        $payers[$key] = $payer;
                        $this->payerRepository->save($payer);
                    }
                    if (isset($balances['r'.$resident->id.'f'.$facility->id.'p'.$payer->id])) {
                        $balance = $balances['r'.$resident->id.'f'.$facility->id.'p'.$payer->id];
                        $balance = $this->balanceUpdate($row, $resident, $balance, $facility, $payer);
                    } else {
                        $balance = $this->balanceStore($row, $resident, $facility, $payer);
                        $balances['r'.$resident->id.'f'.$facility->id.'p'.$payer->id] = $balance;
                    }

                    //we delete balance if total is 0
                    if ($balance && (float)$balance->total == 0.0) {
                        $balance->delete();
                    }

                    if (!$balance || $balance->deleted_at || !$facility->enabled) continue;

                    $this->currentRow[19] = $this->updateTotalColumn($this->currentRow);

                    $this->workflowService->createWorkflowOnImport($this->report, $this->currentRow, $this->workflowTemplates, $this->company->id, $resident, $facility, $balance, $totals, $rows, $payer, $payerType);
                    $this->noteStore($row, $resident->id, $balance);
                } elseif (!$this->isNeedUpdateBalances && !empty($row[33])) {
                    $balance = $this->balanceRepository->searchByRelation($this->company->id, trim($row[8]), trim($row[1]), trim($row[11]), trim($row[12]))->first();
                    !$balance || $balance->deleted_at ?: $this->noteStore($row, $balance->resident_id, $balance);
                }
            }
        }

        $this->import->update(['row_shift' => $this->row_shift, 'non_zero_rows' => $this->non_zero_row_update, 'left_shift' => $this->row_left_shift]);
        $eventText = $this->isNeedUpdateBalances ? Import::EVENT_UPDATE_BALANCES . ', ' . Import::EVENT_ADD_NOTES : Import::EVENT_ADD_NOTES;
        $this->afterImport($eventText);
    }

    /**
     * @param Collection $collection
     * @param string $whereColumn
     * @param string $sumOfColumn
     * @return array
     */
    protected function getTotalsByRow(Collection $collection, string $whereColumn, string $sumOfColumn): array
    {
        $collectionRows = $collection->skip(1);
        $headers = $collection->first()->toArray();
        $totals = [];

        $payerDescKey = array_search($whereColumn, $headers);
        $totalKey = array_search($sumOfColumn, $headers);

        if (!$payerDescKey && !$totalKey) {
            return $totals;
        }

        $payersDesc = $collectionRows->pluck($payerDescKey)->unique()->sort();
        $payersDesc->each(function ($payerDesc) use ($collectionRows, &$totals, $totalKey, $payerDescKey) {
            return $totals[$payerDesc] = $collectionRows->where($payerDescKey, '=', $payerDesc)->sum($totalKey);
        });

        return $totals;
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
            'resident_id' => trim($row[8]),
            'facility_id' => $facility->id,
            'company_id' => $this->company->id,
            'facility_code_resident_id' => trim($row[1]) . '_' . trim($row[8]),
            'last_name' => trim($row[5]),
            'first_name' => trim($row[6]),
            'middle_name' => trim($row[7]),
            'birth_date' => $this->formatSlashDataToDate($row[9]),
            'discharged_date' => $this->formatSlashDataToDate($row[10]),
            'contact_number' => trim($row[4]),
            'contact_last_name' => trim($row[2]),
            'contact_first_name' => trim($row[3])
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
                'last_name' => trim($row[5]),
                'first_name' => trim($row[6]),
                'middle_name' => trim($row[7]),
                'birth_date' => $this->formatSlashDataToDate($row[9]),
                'discharged_date' => $this->formatSlashDataToDate($row[10]),
                'contact_number' => trim($row[4]),
                'contact_last_name' => trim($row[2]),
                'contact_first_name' => trim($row[3])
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
     */
    protected function balanceStore($row, $resident, $facility, $payer)
    {
        if (!$facility->enabled) return false;

        $balanceData = [
            'company_id' => $this->company->id,
            'resident_id' => $resident->id,
            'facility_id' => $facility->id,
            'payer_id' => $payer->id,
            'insurance_co' => trim($row[16]),
            'insurance_company_id' => $this->getInsuranceCompanyID(trim($row[16])),
            'policy_number' => trim($row[17]),
            //task AW-1302 total column is not correct for company 38 Symphony Network (Revenue Recovery) external_id 26
            'total' => $this->updateTotalColumn($row),
            'current' => (float)trim($row[20]),
            'bucket_30' => (float)trim($row[21]),
            'bucket_60' => (float)trim($row[22]),
            'bucket_90' => (float)trim($row[23]),
            'bucket_120' => (float)trim($row[24]),
            'bucket_150' => (float)trim($row[25]),
            'bucket_180' => (float)trim($row[26]),
            'bucket_210' => (float)trim($row[27]),
            'bucket_240' => (float)trim($row[28]),
            'bucket_270' => (float)trim($row[29]),
            'bucket_300' => (float)trim($row[30]),
            'bucket_330' => (float)trim($row[31]),
            'bucket_360' => (float)trim($row[32]),
            'bucket_390' => (float)trim($row[33]),
            'bucket_420' => (float)trim($row[34]),
            'bucket_450' => (float)trim($row[35]),
            'bucket_480' => (float)trim($row[36]),
            'bucket_510' => (float)trim($row[37]),
            'bucket_540' => (float)trim($row[38]),
            'bucket_570' => (float)trim($row[39]),
            'bucket_600' => (float)trim($row[40]),
            'bucket_630' => (float)trim($row[41]),
            'bucket_660' => (float)trim($row[42]),
            'bucket_690' => (float)trim($row[43]),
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
                //task AW-1302 total column is not correct for company 38 Symphony Network (Revenue Recovery) external_id 26
                'total' => $this->updateTotalColumn($row),
                'current' => (float)trim($row[20]),
                'bucket_30' => (float)trim($row[21]),
                'bucket_60' => (float)trim($row[22]),
                'bucket_90' => (float)trim($row[23]),
                'bucket_120' => (float)trim($row[24]),
                'bucket_150' => (float)trim($row[25]),
                'bucket_180' => (float)trim($row[26]),
                'bucket_210' => (float)trim($row[27]),
                'bucket_240' => (float)trim($row[28]),
                'bucket_270' => (float)trim($row[29]),
                'bucket_300' => (float)trim($row[30]),
                'bucket_330' => (float)trim($row[31]),
                'bucket_360' => (float)trim($row[32]),
                'bucket_390' => (float)trim($row[33]),
                'bucket_420' => (float)trim($row[34]),
                'bucket_450' => (float)trim($row[35]),
                'bucket_480' => (float)trim($row[36]),
                'bucket_510' => (float)trim($row[37]),
                'bucket_540' => (float)trim($row[38]),
                'bucket_570' => (float)trim($row[39]),
                'bucket_600' => (float)trim($row[40]),
                'bucket_630' => (float)trim($row[41]),
                'bucket_660' => (float)trim($row[42]),
                'bucket_690' => (float)trim($row[43]),
                'payer_id' => $payer->id,
                'insurance_co' => trim($row[16]),
                'insurance_company_id' => $this->getInsuranceCompanyID(trim($row[16])),
                'policy_number' => trim($row[17]),
                'deleted_at' => Null,
            ];
            // before we store we can compare the value and increase shift match count
            $this->shiftMatch($balance->toArray(), $balanceData);

            $balance->update($balanceData);
            !$balance->updated_at->lt($this->import->created_at) ?: $balance->touch();
        } elseif ($balance && !$balance->deleted_at && !$facility->enabled) {
            $balance->touch();
        }

        return $balance;
    }

    /**
     * @param string|null $insurance_company_name
     * @return int| null
     */
    private function getInsuranceCompanyID(?string $insurance_company_name)
    {
        if ($insurance_company_name) {
            $insurance_company = InsuranceCompany::where('name', $insurance_company_name)->where('company_id', $this->company->id)->first();
            if (!$insurance_company) {
                $insurance_company = new InsuranceCompany();
                $insurance_company->name = $insurance_company_name;
                $insurance_company->company_id = $this->company->id;
                $insurance_company->save();
            }
            return $insurance_company->id;
        }
        return null;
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

    /**
     * @param $row
     * @param $residentId
     * @param $balance
     */
    private function noteStore($row, $residentId, $balance)
    {
        if (!$balance->deleted_at && !empty($row[44])) {
            if (strpos($row[44], '-') !== null) {
                try {
                    $row[44] = Carbon::parse($row[44])->format('n/j/Y H:i');
                } catch (Exception $exception) {
                    $row[44] = null;
                }
            }
            $noteData = [
                'date' => $this->formatDataForNote($row[44]),
                'created_by' => $row[45],
                'type' => $row[46],
                'note' => trim($row[47]),
                'resident_id' => $residentId,
                'balance_id' => $balance->id // Enabled it for the ticket #AW-1581
            ];
            //We will not import EMR Notes from AR Aging due to Data Relay
            if($this->company->external_id === 36){
                return;
            }
            if (!NoteEMR::firstWhere($noteData)) {
                NoteEMR::create($noteData);
                // pass $balance->id for the ticket #AW-1581
                // before this the balance->id was not passed
                $this->balanceRepository->increaseEMRNotes($residentId, $balance->id);
            }
        }
    }

    /**
     * @param $row
     * @return float
     */
    protected function updateTotalColumn($row): float
    {
        $array = [
            // (float)trim($row[20]), //future cash
            (float)trim($row[20]), //'current'
            (float)trim($row[21]), //'bucket_30'
            (float)trim($row[22]), //'bucket_60'
            (float)trim($row[23]), //'bucket_90'
            (float)trim($row[24]), //'bucket_120'
            (float)trim($row[25]), //'bucket_150'
            (float)trim($row[26]), //'bucket_180'
            (float)trim($row[27]), //'bucket_210'
            (float)trim($row[28]), //'bucket_240' Bucket #9
            (float)trim($row[29]), //'bucket_270' Bucket #10
            (float)trim($row[30]), //'bucket_300' Bucket #11
            (float)trim($row[31]), //'bucket_330' Bucket #12
            (float)trim($row[32]), //'bucket_360' Bucket #13
            (float)trim($row[33]), //'bucket_390' Bucket #14
            (float)trim($row[34]), //'bucket_420' Bucket #15
            (float)trim($row[35]), //'bucket_450' Bucket #16
            (float)trim($row[36]), //'bucket_480' Bucket #17
            (float)trim($row[37]), //'bucket_510' Bucket #18
            (float)trim($row[38]), //'bucket_540' Bucket #19
            (float)trim($row[39]), //'bucket_570' Bucket #20
            (float)trim($row[40]), //'bucket_600' Bucket #21
            (float)trim($row[41]), //'bucket_630' Bucket #22
            (float)trim($row[42]), //'bucket_660' Bucket #23
            (float)trim($row[43]), //'bucket_690' Bucket #24
        ];

        return (float)array_sum($array);
    }
}
