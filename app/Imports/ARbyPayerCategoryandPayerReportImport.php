<?php

namespace App\Imports;

use App\Imports\Helpers\RowShiftDetector;
use App\Models\Resident;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

use Exception;

class ARbyPayerCategoryandPayerReportImport extends AbstractBalanceReportImport
{
    use RowShiftDetector;

    /**
     * ARbyPayerCategoryandPayerReportImport constructor.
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
        if (!$this->facilitiesValidation($rows, 0, null)) return;

        foreach ($rows as $index => $row) {
            if ($index == 0) {
                AbstractReportImport::$csvHeaders = $row->toArray();
                continue;
            }
            if ($index > 0 && $row[23]) {
                $facility = $this->getFacilityByName($row[0]);
                if (!$facility) continue;

                $resident = $this->getResident($facility, $facility->id . '_' . $row[23], $row);
                if (!$resident) continue;

                $row = $this->prepareBucketsData($row);
                $this->currentRow = $row->toArray();
                $payerType = $this->getPayerType($row[1]);
                $payer = $this->getPayer($payerType, null, null, $row[12], null);
                $balance = $this->balanceStoreOrUpdate($row, $resident, $facility, $payer);
                if (!$balance || $balance->deleted_at || !$facility->enabled) continue;

                $this->workflowService->createWorkflowOnImport($this->report, $this->currentRow, $this->workflowTemplates, $this->company->id, $resident, $facility, $balance);
            }
        }

        // commented as part of AW-2474
        // $this->import->update(['row_shift' => $this->row_shift, 'non_zero_rows' => $this->non_zero_row_update]);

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
        if (Arr::has($this->residents, $residentId)) {
            return $this->residents[$residentId];
        } else {
            $resident = Resident::firstWhere([
                'facility_id' => $facility->id,
                'first_name' => $this->getResidentData($row[23], 'first_name'),
                'last_name' => $this->getResidentData($row[23], 'last_name'),
                'middle_name' => $this->getResidentData($row[23], 'middle_name'),
                'company_id' => $this->company->id
            ]);
            return $this->residents[$residentId] = $resident ? $resident : $this->createResident($row, $facility);
        }
    }

    /**
     * @param $row
     * @param $facility
     * @return object
     */
    protected function createResident($row, $facility)
    {
        if (!$facility->enabled) return false;

        $residentData = [
            'facility_id' => $facility->id,
            'first_name' => $this->getResidentData($row[23], 'first_name'),
            'last_name' => $this->getResidentData($row[23], 'last_name'),
            'middle_name' => $this->getResidentData($row[23], 'middle_name'),
            'company_id' => $this->company->id
        ];
        $resident = $this->residentRepository->createNew($residentData);
        $this->residentRepository->save($resident);
        return $resident;
    }

    /**
     * @param $row
     * @param $resident
     * @param $facility
     * @param $payer
     * @return mixed
     */
    protected function balanceStore($row, $resident, $facility, $payer)
    {
        if (!$facility->enabled) return false;

        $balanceData = [
            'company_id' => $this->company->id,
            'resident_id' => $resident->id,
            'facility_id' => $facility->id,
            'payer_id' => $payer->id,

            'total' => trim($row[24]),
            'current' => trim($row[26]),
            'bucket_30' => trim($row[27]),
            'bucket_60' => trim($row[28]),
            'bucket_90' => trim($row[29]),
            'bucket_120' => trim($row[30]),
            'bucket_150' => trim($row[31]),
            'bucket_360' => trim($row[32]),
        ];
        $balance = $this->balanceRepository->createNew($balanceData);
        $this->balanceRepository->save($balance);
        $balance->badges()->create([]);
        return $balance;
    }

    /**
     * @param $row
     * @param $resident
     * @param $balance
     * @param $facility
     * @param $payer
     * @return bool|mixed
     */
    protected function balanceUpdate($row, $resident, $balance, $facility, $payer)
    {
        if ($balance && $facility->enabled) {
            $balanceData = [
                'total' => trim($row[24]),
                'current' => trim($row[26]),
                'bucket_30' => trim($row[27]),
                'bucket_60' => trim($row[28]),
                'bucket_90' => trim($row[29]),
                'bucket_120' => trim($row[30]),
                'bucket_150' => trim($row[31]),
                'bucket_360' => trim($row[32]),
                'deleted_at' => Null,
            ];

            // commented as part of AW-2474
            // $this->shiftMatch(
            //     $balance->only([
            //         'current', 'bucket_30', 'bucket_60', 'bucket_90', 'bucket_120', 'bucket_150', 'bucket_360'
            //     ]),
            //     $balanceData
            // );

            $balance->update($balanceData);
            !$balance->updated_at->lt($this->import->created_at) ?: $balance->touch();
        } elseif ($balance && !$balance->deleted_at && !$facility->enabled) {
            $balance->touch();
        }

        return $balance;
    }

    /**
     * @param $payerType
     * @param $code
     * @param $code2
     * @param $desc
     * @param $account
     * @return mixed
     */
    protected function getPayer($payerType, $code, $code2, $desc, $account)
    {
        if (Arr::has($this->payers, $payerType . $desc)) {
            return $this->payers[$payerType . $desc];
        } else {
            return $this->payers[$payerType . $desc] = $this->payerRepository->updateOrCreate(
                [
                    'company_id' => $this->company->id,
                    'type_id' => $payerType->id,
                    'desc' => trim($desc),
                ],
                []
            );
        }
    }

    /**
     * @param $residentData
     * @param $field
     * @return mixed|string
     */
    private function getResidentData($residentData, $field)
    {
        $data = null;
        switch ($field) {
            case 'last_name':
                preg_match('#(.*?)\,#', trim($residentData), $matches);
                $data = $matches[1];
                break;
            case 'first_name':
                $data = trim(str_replace(',', '', strrchr($residentData, ',')));
                if (substr_count($data, ' ')) {
                    preg_match('#(.*?)\ #', $data, $matches);
                    $data = $matches[1];
                }
                break;
            case 'middle_name':
                $firstNameAndMiddleName = trim(str_replace(',', '', strrchr($residentData, ',')));
                !substr_count($firstNameAndMiddleName, ' ') ?: $data = substr(trim(strrchr($residentData, ' ')), 0, 1);
                break;
        }
        return $data;
    }

    /**
     * @param $row
     * @return mixed
     */
    private function prepareBucketsData($row)
    {
        return $row->map(function ($item, $key) {
            if (in_array($key, [24, 26, 27, 28, 29, 30, 31, 32])) {
                $item = str_replace(['$', ',', ')'], '', trim($item));
                return str_replace(['('], '-', trim($item));
            }
            return $item;
        });
    }
}
