<?php

namespace App\Imports;

use App\Models\Import;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class CentralReachAuthorizationImport extends AbstractReportImport
{
    const PAYOR_NAME  = 36;
    const PAYOR_ID    = 35;
    const PAYOR_TYPE  = 1;
    const CLIENT_ID   = 27;
    const CLIENT_NAME = 28;
    const CLIENT_FULL_NAME = 29;
    const CLIENT_LABELS = 148;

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
    */
    public function collection(Collection $rows)
    {
        if(!$this->fileValidation($rows)) return;
        if(!$this->facilitiesValidationCustom($rows)) return;

        foreach ($rows as $index => $row){
            if ($index == 0) {
                AbstractReportImport::$csvHeaders = $row->toArray();
                continue;
            }

            $facility = $this->getFacility($row[self::CLIENT_LABELS]);
            if(!$facility || !$facility->enabled) continue;

            $resident = $this->getResident($facility, $row[self::CLIENT_ID], $row);
            if(!$resident) continue;

            $this->currentRow = $row->toArray();
            $this->workflowService->createWorkflowOnImport($this->report, $this->currentRow, $this->workflowTemplates, $this->company->id, $resident, $facility);
        }

        $this->afterImport();
    }

    /**
     * @param $rows
     * @return bool
     */
    protected function facilitiesValidationCustom($rows): bool
    {
        $facilities = [];

        if($this->company->facilities()->count() == 0) return true;

        foreach ($rows as $index => $row) {
            if($index > 0) {
                $facilityName = null;

                if($this->company->external_id == 22) {
                    if (strpos(strtolower($row[self::CLIENT_LABELS]), strtolower('Lincoln Nebraska')) !== false) {
                        $facilityName = 'Lincoln';
                    } elseif (strpos(strtolower($row[self::CLIENT_LABELS]), strtolower('Omaha Nebraska')) !== false) {
                        $facilityName = 'Omaha';
                    } elseif (strpos(strtolower($row[self::CLIENT_LABELS]), strtolower('Atlanta Georgia')) !== false) {
                        $facilityName = 'Georgia';
                    } elseif (strpos(strtolower($row[self::CLIENT_LABELS]), strtolower('Oklahoma City Oklahoma')) !== false) {
                        $facilityName = 'Oklahoma City';
                    } elseif (strpos(strtolower($row[self::CLIENT_LABELS]), strtolower('Tulsa Oklahoma')) !== false) {
                        $facilityName = 'Tulsa';
                    } elseif (strpos(strtolower($row[self::CLIENT_LABELS]), strtolower('Fort Wayne Indiana')) !== false) {
                        $facilityName = 'Fort Wayne';
                    } elseif (strpos(strtolower($row[self::CLIENT_LABELS]), strtolower('Indianapolis Indiana')) !== false) {
                        $facilityName = 'Indianapolis';
                    } elseif (strpos(strtolower($row[self::CLIENT_LABELS]), strtolower('Greensboro North Carolina')) !== false) {
                        $facilityName = 'Greensboro';
                    } elseif (strpos(strtolower($row[self::CLIENT_LABELS]), strtolower('Charlotte North Carolina')) !== false) {
                        $facilityName = 'Charlotte';
                    } elseif (strpos(strtolower($row[self::CLIENT_LABELS]), strtolower('Raleigh North Carolina')) !== false) {
                        $facilityName = 'Raleigh';
                    } elseif (strpos(strtolower($row[self::CLIENT_LABELS]), strtolower('Winston-Salem North Carolina')) !== false) {
                        $facilityName = 'Winston-Salem';
                    }
                }else if($this->company->external_id == 47){
                    $facilityName = 'North Carolina';
                } else if($this->company->external_id == 71){
                    $facilityName = 'CareLinks ABA';
                }
                $facilityKey = $facilityName;
                $conditions = [
                    'company_id' => $this->company->id,
                    'name' => $facilityName,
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
     * @param $str
     * @return mixed|string|null
     */
    private function getFacility($str)
    {
        $facilityName = null;

        if($this->company->external_id == 22) {
            if (strpos(strtolower($str), strtolower('Lincoln Nebraska')) !== false) {
                $facilityName = 'Lincoln';
            } elseif (strpos(strtolower($str), strtolower('Omaha Nebraska')) !== false) {
                $facilityName = 'Omaha';
            } elseif (strpos(strtolower($str), strtolower('Atlanta Georgia')) !== false) {
                $facilityName = 'Georgia';
            } elseif (strpos(strtolower($str), strtolower('Oklahoma City Oklahoma')) !== false) {
                $facilityName = 'Oklahoma City';
            } elseif (strpos(strtolower($str), strtolower('Tulsa Oklahoma')) !== false) {
                $facilityName = 'Tulsa';
            } elseif (strpos(strtolower($str), strtolower('Fort Wayne Indiana')) !== false) {
                $facilityName = 'Fort Wayne';
            } elseif (strpos(strtolower($str), strtolower('Indianapolis Indiana')) !== false) {
                $facilityName = 'Indianapolis';
            } elseif (strpos(strtolower($str), strtolower('Greensboro North Carolina')) !== false) {
                $facilityName = 'Greensboro';
            } elseif (strpos(strtolower($str), strtolower('Charlotte North Carolina')) !== false) {
                $facilityName = 'Charlotte';
            } elseif (strpos(strtolower($str), strtolower('Raleigh North Carolina')) !== false) {
                $facilityName = 'Raleigh';
            } elseif (strpos(strtolower($str), strtolower('Winston-Salem North Carolina')) !== false) {
                $facilityName = 'Winston-Salem';
            }
        }

        if($facilityName) {
            return $this->getFacilityByName($facilityName);
        }
        return $facilityName;
    }

    /**
     * @param $row
     * @param $facility
     * @return mixed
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

    /**
     * @param $row
     * @param $resident
     * @param $facility
     * @return mixed
     */
    protected function updateResident($row, $resident, $facility)
    {
        $residentName = self::getResidentName($row[self::CLIENT_FULL_NAME]);

        if($facility->enabled) {
            $residentData  = [
                'last_name'     => $residentName['last_name'],
                'middle_name'   => $residentName['middle_name'],
                'first_name'    => $residentName['first_name'],
            ];

            $resident->update($residentData);
        }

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
}
