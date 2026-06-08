<?php

namespace App\Imports;

use App\Models\Resident;

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Exception;

class CentralReachContactsReportImport extends AbstractReportImport
{
    const EMAIL = 7;
    const PHONE = 29;
    const PHONEHOME = 28;
    const LABEL = 21;
    const ID = 1;
    const FIRSTNAME = 4;
    const LASTNAME = 5;
    const ACTIVE = 12;
    const TYPE = 20;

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
        if (!$this->fileValidation($rows)) return;
        if (!$this->facilitiesValidationCustom($rows)) return;

        foreach ($rows as $index => $row) {
            if ($index == 0) {
                AbstractReportImport::$csvHeaders = $row->toArray();
                continue;
            }
            $facility = $this->getFacility($row[21]);
            if (!$facility || !$facility->enabled) continue;

            $resident = $this->getResident($facility, $row[1], $row);
            if (!$resident) continue;
            $staff = $this->getStaff(
                $row[self::ID],
                $row[self::FIRSTNAME],
                $row[self::LASTNAME],
                $row[self::EMAIL],
                $row[self::ACTIVE],
                $row[self::TYPE]
            );
            $this->currentRow = $row->toArray();
            $this->workflowService->createWorkflowOnImport($this->report, $this->currentRow, $this->workflowTemplates, $this->company->id, $resident, $facility, null, null, null, null, null, $staff);

        }

        $this->afterImport();
    }

    /**
     * @param $rows
     * @return bool
     */
    protected function facilitiesValidationCustom($rows)
    {
        $facilities = [];

        if ($this->company->facilities()->count() == 0) return true;

        foreach ($rows as $index => $row) {
            if ($index > 0) {
                $facilityName = null;

                if ($this->company->external_id == 22) {
                    if (strpos(strtolower($row[21]), strtolower('Lincoln Nebraska')) !== false) {
                        $facilityName = 'Lincoln';
                    } elseif (strpos(strtolower($row[21]), strtolower('Omaha Nebraska')) !== false) {
                        $facilityName = 'Omaha';
                    } elseif (strpos(strtolower($row[21]), strtolower('Georgia')) !== false) {
                        $facilityName = 'Georgia';
                    } elseif (strpos(strtolower($row[21]), strtolower('Oklahoma City Oklahoma')) !== false) {
                        $facilityName = 'Oklahoma City';
                    } elseif (strpos(strtolower($row[21]), strtolower('Tulsa Oklahoma')) !== false) {
                        $facilityName = 'Tulsa';
                    } elseif (strpos(strtolower($row[21]), strtolower('Fort Wayne Indiana')) !== false) {
                        $facilityName = 'Fort Wayne';
                    } elseif (strpos(strtolower($row[21]), strtolower('Indianapolis Indiana')) !== false) {
                        $facilityName = 'Indianapolis';
                    } elseif (strpos(strtolower($row[21]), strtolower('Greensboro North Carolina')) !== false) {
                        $facilityName = 'Greensboro';
                    } elseif (strpos(strtolower($row[21]), strtolower('Charlotte North Carolina')) !== false) {
                        $facilityName = 'Charlotte';
                    } elseif (strpos(strtolower($row[21]), strtolower('Raleigh North Carolina')) !== false) {
                        $facilityName = 'Raleigh';
                    } elseif (strpos(strtolower($row[21]), strtolower('Winston-Salem North Carolina')) !== false) {
                        $facilityName = 'Winston-Salem';
                    }
                } else if ($this->company->external_id == 47) {
                    if (strpos(strtolower($row[21]), strtolower('North Carolina')) !== false) {
                        $facilityName = 'North Carolina';
                    }
                } else if ($this->company->external_id == 71) {
                    if (strpos(strtolower($row[21]), strtolower('CareLinks ABA')) !== false) {
                        $facilityName = 'CareLinks ABA';
                    }
                }
                $facilityKey = $facilityName;
                $conditions = [
                    'company_id' => $this->company->id,
                    'name' => $facilityName,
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

    private function getFacility($str)
    {
        $facilityName = null;

        if ($this->company->external_id == 22) {
            if (strpos(strtolower($str), strtolower('Lincoln Nebraska')) !== false) {
                $facilityName = 'Lincoln';
            } elseif (strpos(strtolower($str), strtolower('Omaha Nebraska')) !== false) {
                $facilityName = 'Omaha';
            } elseif (strpos(strtolower($str), strtolower('Georgia')) !== false) {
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
        } else if ($this->company->external_id == 47) {
            if (strpos(strtolower($str), strtolower('North Carolina')) !== false) {
                $facilityName = 'North Carolina';
            }
        } else if ($this->company->external_id == 71) {
            if (strpos(strtolower($str), strtolower('CareLinks ABA')) !== false) {
                $facilityName = 'CareLinks ABA';
            }
        }

        if ($facilityName) {
            return $this->getFacilityByName($facilityName);
        }
        return $facilityName;
    }

    /**
     * @param $row
     * @param $facility
     */
    protected function createResident($row, $facility)
    {
        $residentData = [
            'resident_id' => trim($row[1]),
            'facility_id' => $facility->id,
            'facility_code_resident_id' => $facility->code . '_' . trim($row[1]),
            'first_name' => trim($row[4]),
            'last_name' => trim($row[5]),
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
     * @return mixed
     */
    protected function updateResident($row, $resident, $facility)
    {
        if ($facility->enabled) {
            $residentData = [
                'last_name' => trim($row[4]),
                'first_name' => trim($row[5]),
            ];

            $resident->update($residentData);
        }

        return $resident;
    }
}
