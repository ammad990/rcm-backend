<?php

namespace App\Imports;

use App\Imports\Helpers\RowShiftDetector;
use App\Models\Import;

use App\Models\InsuranceCompany;
use App\Models\Payer;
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
class CentralReachReceivablesWithBucketsByDateOfServiceReportImport extends AbstractBalanceReportImport
{
    use RowShiftDetector;

    private const COLUMNS = [
        'insurance_type' => 1,
        'payor_id' => 2,
        'payor_name' => 3,
        'payor_nick_name' => 4,
        'plan_name' => 5,
        'client_id' => 6,
        'client_first_name' => 8,
        'client_last_name' => 9,
        'insurance_bucket_0' => 28,
        'insurance_bucket_30' => 29,
        'insurance_bucket_60' => 30,
        'insurance_bucket_90' => 31,
        'insurance_bucket_120' => 32,
        'insurance_bucket_150' => 33,
        'insurance_bucket_180' => 34,
        'insurance_bucket_210' => 35,
        'insurance_bucket_240' => 36,
        'insurance_bucket_270' => 37,
        'insurance_bucket_300' => 38,
        'insurance_bucket_330' => 39,
        'insurance_bucket_360' => 40,
        'patient_service_0' => 41,
        'patient_service_30' => 42,
        'patient_service_60' => 43,
        'patient_service_90' => 44,
        'patient_service_120' => 45,
        'patient_service_150' => 46,
        'patient_service_180' => 47,
        'patient_service_210' => 48,
        'patient_service_240' => 49,
        'patient_service_270' => 50,
        'patient_service_300' => 51,
        'patient_service_330' => 52,
        'patient_service_360' => 53,
    ];

    /**
     * @var array
     */
    private $balancesForCreate = [];

    /**
     * @var array
     */
    private $balancesForUpdate = [];
    private $payer;
    private $payerType;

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
        if (!$this->facilitiesValidationCustom($rows)) return;

        $this->isNeedUpdateBalances = $this->isTimeFor('update balances');

        if ($this->company->external_id == 22) {
            $facility_code = $facility_name = "Operations";
        } else if ($this->company->external_id == 47) {
            $facility_code = $facility_name = 'North Carolina';
        } else if ($this->company->external_id == 71) {
            $facility_code = $facility_name = 'CareLinks ABA';
        } else return;

        foreach ($rows as $index => $row) {
            if ($index == 0) {
                AbstractReportImport::$csvHeaders = $row->toArray();
                continue;
            }
            if ($row[self::COLUMNS['insurance_type']]
                && $row[self::COLUMNS['client_id']]
                && trim($row[self::COLUMNS['client_id']]) !== 'null') {

                if ($this->isNeedUpdateBalances) {
                    $facility = $this->getFacilityByCode($facility_code, $facility_name);
                    if (!$facility) continue;

                    $resident = $this->getResident($facility, trim($row[self::COLUMNS['client_id']]), $row);
                    if (!$resident) continue;

                    $this->currentRow = $row->toArray();
                    $payerType = $this->getPayerType($row[self::COLUMNS['plan_name']] ? 'Insurance' : 'Private');
//                    $desc = $row[self::COLUMNS['payor_name']];
                    $payer = $this->getPayerPrivate(
                        $payerType,
                        $row[self::COLUMNS['plan_name']],
                        $row[self::COLUMNS['client_id']],
                        $row[self::COLUMNS['payor_name']],
                        null
                    );
                    $this->payer = $payer;
                    $this->payerType = $payerType;

                    $this->balanceStoreOrUpdate($row, $resident, $facility, $payer);

                    $payerType = $this->getPayerType("Private");
                    $payer = $this->getPayer($payerType, "Private", null, "Private", null);
                    $this->balanceStoreOrUpdate($row, $resident, $facility, $payer);
                }
            }
        }

        $this->balancesSave('balancesForCreate');
        $this->balancesSave('balancesForUpdate');

        $this->import->update(['row_shift' => $this->row_shift, 'non_zero_rows' => $this->non_zero_row_update, 'left_shift' => $this->row_left_shift]);

        $eventText = $this->isNeedUpdateBalances ? Import::EVENT_UPDATE_BALANCES . ', ' . Import::EVENT_ADD_NOTES : Import::EVENT_ADD_NOTES;
        $this->afterImport($eventText);
    }

    private function getPayerPrivate($payerType, $code, $code2, $desc, $account)
    {
        return Payer::updateOrCreate(
            [
                'company_id' => $this->company->id,
                'code' => $code,
                'code2' => $code2,
                'desc' => trim($desc),
            ],
            [
                'type_id' => $payerType ? $payerType->id : null,
                'account' => trim($account),
            ]
        );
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
            if ($index > 0) {
                $facilityCode = $facilityName = null;
                if ($this->company->external_id == 22) {
                    $facilityCode = $facilityName = "Operations";
                } else if ($this->company->external_id == 47) {
                    $facilityCode = $facilityName = 'North Carolina';
                } else if ($this->company->external_id == 71) {
                    $facilityCode = $facilityName = 'CareLinks ABA';
                }

                $facilityKey = $facilityName . '_' . $facilityCode;
                $conditions = [
                    'company_id' => $this->company->id,
                    'name' => $facilityName,
                    'code' => $facilityCode,
                ];
                if ($facilityKey && !Arr::has($facilities, $facilityKey)) {
                    $facilities[$facilityKey] = $this->facilityRepository->getWhere($conditions);
                }
            }
        }

        if (count(array_filter(array_values($facilities))) == 0) {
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
        if (!$facility->enabled) return false;

        $residentData = [
            'resident_id' => trim($row[self::COLUMNS['client_id']]),
            'facility_id' => $facility->id,
            'company_id' => $this->company->id,
            'facility_code_resident_id' => $facility->code . '_' . trim($row[self::COLUMNS['client_id']]),
            'last_name' => trim($row[self::COLUMNS['client_first_name']]),
            'first_name' => trim($row[self::COLUMNS['client_last_name']]),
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
                'last_name' => trim($row[self::COLUMNS['client_last_name']]),
                'first_name' => trim($row[self::COLUMNS['client_first_name']]),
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
        $key = $payer->code == "Private" ?
            $row[self::COLUMNS['client_id']] . "Private" : // 3331212Private Other44353Rifat32134
            $row[self::COLUMNS['plan_name']] . $row[self::COLUMNS['payor_name']] . $row[self::COLUMNS['client_id']];

        if (!array_key_exists($key, $this->{$dataType})) {
            if (($payer->code == "Private" && $row[41] == 0 && $row[42] == 0 && $row[43] == 0 &&
                $row[44] == 0 && $row[45] == 0 && $row[46] == 0 && $row[47] == 0 && $row[48] == 0
                && $row[49] == 0 && $row[50] == 0 && $row[51] == 0 && $row[52] == 0 && $row[53] == 0
            )) return;

            $this->{$dataType}[$key] = [
                'payer_id' => $payer->id,
                'current' => $payer->code != "Private" ? (float)$row[self::COLUMNS['insurance_bucket_0']] : (float)$row[self::COLUMNS['patient_service_0']],
                'bucket_30' => $payer->code != "Private" ? (float)$row[self::COLUMNS['insurance_bucket_30']] : (float)$row[self::COLUMNS['patient_service_30']],
                'bucket_60' => $payer->code != "Private" ? (float)$row[self::COLUMNS['insurance_bucket_60']] : (float)$row[self::COLUMNS['patient_service_60']],
                'bucket_90' => $payer->code != "Private" ? (float)$row[self::COLUMNS['insurance_bucket_90']] : (float)$row[self::COLUMNS['patient_service_90']],
                'bucket_120' => $payer->code != "Private" ? (float)$row[self::COLUMNS['insurance_bucket_120']] : (float)$row[self::COLUMNS['patient_service_120']],
                'bucket_150' => $payer->code != "Private" ? (float)$row[self::COLUMNS['insurance_bucket_150']] : (float)$row[self::COLUMNS['patient_service_150']],
                'bucket_180' => $payer->code != "Private" ? (float)$row[self::COLUMNS['insurance_bucket_180']] : (float)$row[self::COLUMNS['patient_service_180']],
                'bucket_210' => $payer->code != "Private" ? (float)$row[self::COLUMNS['insurance_bucket_210']] : (float)$row[self::COLUMNS['patient_service_210']],
                'bucket_240' => $payer->code != "Private" ? (float)$row[self::COLUMNS['insurance_bucket_240']] : (float)$row[self::COLUMNS['patient_service_240']],
                'bucket_270' => $payer->code != "Private" ? (float)$row[self::COLUMNS['insurance_bucket_270']] : (float)$row[self::COLUMNS['patient_service_270']],
                'bucket_300' => $payer->code != "Private" ? (float)$row[self::COLUMNS['insurance_bucket_300']] : (float)$row[self::COLUMNS['patient_service_300']],
                'bucket_330' => $payer->code != "Private" ? (float)$row[self::COLUMNS['insurance_bucket_330']] : (float)$row[self::COLUMNS['patient_service_330']],
                'bucket_360' => $payer->code != "Private" ? (float)$row[self::COLUMNS['insurance_bucket_360']] : (float)$row[self::COLUMNS['patient_service_360']],
//                'insurance_company_id' => $payer->code != "Private" ?: $this->getInsuranceCompanyID(trim($row[5])),
                'meta' => [
                    'row' => $row,
                    'facility_code' => $facility->code,
                    'balance' => $balance
                ],
            ];
            $payer->code == "Private" ?: $this->{$dataType}[$key]['insurance_co'] = trim($row[self::COLUMNS['plan_name']]);
            if (!$balance) {
                $this->{$dataType}[$key]['company_id'] = $this->company->id;
                $this->{$dataType}[$key]['resident_id'] = $resident->id;
                $this->{$dataType}[$key]['facility_id'] = $facility->id;
            } else {
                $this->{$dataType}[$key]['deleted_at'] = Null;
            }
        } else {
            $this->{$dataType}[$key]['current'] += $payer->code != "Private" ? (float)$row[self::COLUMNS['insurance_bucket_0']] : (float)$row[self::COLUMNS['patient_service_0']];
            $this->{$dataType}[$key]['bucket_30'] += $payer->code != "Private" ? (float)$row[self::COLUMNS['insurance_bucket_30']] : (float)$row[self::COLUMNS['patient_service_30']];
            $this->{$dataType}[$key]['bucket_60'] += $payer->code != "Private" ? (float)$row[self::COLUMNS['insurance_bucket_60']] : (float)$row[self::COLUMNS['patient_service_60']];
            $this->{$dataType}[$key]['bucket_90'] += $payer->code != "Private" ? (float)$row[self::COLUMNS['insurance_bucket_90']] : (float)$row[self::COLUMNS['patient_service_90']];
            $this->{$dataType}[$key]['bucket_120'] += $payer->code != "Private" ? (float)$row[self::COLUMNS['insurance_bucket_120']] : (float)$row[self::COLUMNS['patient_service_120']];
            $this->{$dataType}[$key]['bucket_150'] += $payer->code != "Private" ? (float)$row[self::COLUMNS['insurance_bucket_150']] : (float)$row[self::COLUMNS['patient_service_150']];
            $this->{$dataType}[$key]['bucket_180'] += $payer->code != "Private" ? (float)$row[self::COLUMNS['insurance_bucket_180']] : (float)$row[self::COLUMNS['patient_service_180']];
            $this->{$dataType}[$key]['bucket_210'] += $payer->code != "Private" ? (float)$row[self::COLUMNS['insurance_bucket_210']] : (float)$row[self::COLUMNS['patient_service_210']];
            $this->{$dataType}[$key]['bucket_240'] += $payer->code != "Private" ? (float)$row[self::COLUMNS['insurance_bucket_240']] : (float)$row[self::COLUMNS['patient_service_240']];
            $this->{$dataType}[$key]['bucket_270'] += $payer->code != "Private" ? (float)$row[self::COLUMNS['insurance_bucket_270']] : (float)$row[self::COLUMNS['patient_service_270']];
            $this->{$dataType}[$key]['bucket_300'] += $payer->code != "Private" ? (float)$row[self::COLUMNS['insurance_bucket_300']] : (float)$row[self::COLUMNS['patient_service_300']];
            $this->{$dataType}[$key]['bucket_330'] += $payer->code != "Private" ? (float)$row[self::COLUMNS['insurance_bucket_330']] : (float)$row[self::COLUMNS['patient_service_330']];
            $this->{$dataType}[$key]['bucket_360'] += $payer->code != "Private" ? (float)$row[self::COLUMNS['insurance_bucket_360']] : (float)$row[self::COLUMNS['patient_service_360']];
        }
        $this->{$dataType}[$key]['total'] =
            $this->{$dataType}[$key]['current'] +
            $this->{$dataType}[$key]['bucket_30'] +
            $this->{$dataType}[$key]['bucket_60'] +
            $this->{$dataType}[$key]['bucket_90'] +
            $this->{$dataType}[$key]['bucket_120'] +
            $this->{$dataType}[$key]['bucket_150'] +
            $this->{$dataType}[$key]['bucket_180'] +
            $this->{$dataType}[$key]['bucket_210'] +
            $this->{$dataType}[$key]['bucket_240'] +
            $this->{$dataType}[$key]['bucket_270'] +
            $this->{$dataType}[$key]['bucket_300'] +
            $this->{$dataType}[$key]['bucket_330'] +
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
        if (!$facility->enabled) return false;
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
        $balance->insurance_company_id = $this->getInsuranceCompanyID(trim($row[self::COLUMNS['plan_name']]));
        if ($balance && $facility->enabled) {
            $this->calculateBalances($row, $resident, $facility, $payer, $balance);
        } elseif ($balance && !$balance->deleted_at && !$facility->enabled) {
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
        foreach ($this->{$dataType} as $item) {
            $item['insurance_company_id'] = $this->getInsuranceCompanyID(trim($item['meta']['row'][self::COLUMNS['plan_name']]));
            $metaData = $item['meta'];
            unset($item['meta']);
            if ($dataType == 'balancesForCreate') {
                $balance = $this->balanceRepository->createNew($item);
                $this->balanceRepository->save($balance);
                $balance->badges()->create([]);
            } else {
                $oldBalance = [
                    'current' => $metaData['balance']['current'],
                    'bucket_30' => $metaData['balance']['bucket_30'],
                    'bucket_60' => $metaData['balance']['bucket_60'],
                    'bucket_90' => $metaData['balance']['bucket_90'],
                    'bucket_120' => $metaData['balance']['bucket_120'],
                    'bucket_150' => $metaData['balance']['bucket_150'],
                    'bucket_180' => $metaData['balance']['bucket_180'],
                    'bucket_210' => $metaData['balance']['bucket_210'],
                    'bucket_240' => $metaData['balance']['bucket_240'],
                    'bucket_270' => $metaData['balance']['bucket_270'],
                    'bucket_300' => $metaData['balance']['bucket_300'],
                    'bucket_330' => $metaData['balance']['bucket_330'],
                    'bucket_360' => $metaData['balance']['bucket_360'],
                ];
                $newBalance = [
                    'current' => $item['current'],
                    'bucket_30' => $item['bucket_30'],
                    'bucket_60' => $item['bucket_60'],
                    'bucket_90' => $item['bucket_90'],
                    'bucket_120' => $item['bucket_120'],
                    'bucket_150' => $item['bucket_150'],
                    'bucket_180' => $item['bucket_180'],
                    'bucket_210' => $item['bucket_210'],
                    'bucket_240' => $item['bucket_240'],
                    'bucket_270' => $item['bucket_270'],
                    'bucket_300' => $item['bucket_300'],
                    'bucket_330' => $item['bucket_330'],
                    'bucket_360' => $item['bucket_360'],
                ];

                $this->shiftMatch($oldBalance, $newBalance);

                $balance = $metaData['balance'];
                $balance->update($item);
                !$balance->updated_at->lt($this->import->created_at) ?: $balance->touch();

            }
            $facility = $this->facilities->firstWhere('code', $metaData['facility_code']);
            if ($balance && !$balance->deleted_at && $facility->enabled) {
                $resident = $this->residents[$facility->code . '_' . trim($metaData['row'][self::COLUMNS['client_id']])];
                $this->workflowService->createWorkflowOnImport($this->report, $this->currentRow, $this->workflowTemplates, $this->company->id, $resident, $facility, $balance, null, null, $this->payer, $this->payerType);
            }
        }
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
}
