<?php

namespace App\Imports;

use Exception;
use App\Models\Resident;
use Illuminate\Support\Collection;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Notifications\NewFacilityNotification;

class FacilityAddressReportImport extends AbstractReportImport
{
    const FACILITY_ID = 0;

    /**
     * FacilityAddressReportImport constructor.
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
        if (!$this->facilitiesValidation($rows, 1, 0)) return;
        foreach ($rows as $index => $row) {
            if ($index == 0) {
                AbstractReportImport::$csvHeaders = $row->toArray();
                continue;
            }
            try {
                DB::beginTransaction();
                $facility = $this->getFacilityByCode(trim($row[self::FACILITY_ID]), $row[1]);
                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }

            $address = $row[2].", ".$row[3].", ".$row[4]." ".$row[5]; // Concatenate address components
            $address = str_replace(",,", ",", $address); // Remove double commas

            $facilityData = [
                'name' => $row[1],
                'address' => $address,
                'city' => $row[3],
                'state' => $row[4],
                'zip' => $row[5],
                'phone' => $row[6]
            ];

            $facility->update($facilityData);

            if (Carbon::now()->diffInHours($facility->created_at) < 1) {
                new NewFacilityNotification($facility);
            }
            $residentKey = $facility->code."_".$facility->code;
            $resident = $facility->residents()->where('facility_code_resident_id', '=', $residentKey)
                ->where('facility_id', '=', $facility->id)
                ->where('company_id', '=', $this->company->id)
                ->first();
            if (!$resident) continue;

            $this->currentRow = $row->toArray();
            $this->workflowService->createWorkflowOnImport($this->report, $this->currentRow, $this->workflowTemplates, $this->company->id, $resident, $facility);

            //we update admit date after we check development rule;
            $resident->update(['admit' => Carbon::now()]);

        }

        $this->afterImport();
    }
}
