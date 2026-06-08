<?php

namespace App\Console\Commands;

use App\Models\Balance;
use App\Models\Facility;
use App\Models\Company;
use App\Models\Resident;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use App\ARP\Import\Services\Imports\AbstractImport;

class FixArcadiaFacility extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:FixArcadiaFacility';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix facility issue in Arcadia 59';

    private $companyCode = 59;
    private $facility_5179_code = 5170;
    private $facility_lit_code = 'LIT';
    private $company;

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        AbstractImport::authSystem();

        DB::beginTransaction();

        try {
            $this->company = Company::where('external_id', $this->companyCode)->first();

            if (!$this->company) {
                Log::error("Company with external_id {$this->companyCode} not found.");
                return;
            }

            $facility_5179 = $this->findFacilityByCode($this->facility_5179_code);
            $facility_lit = $this->findFacilityByCode($this->facility_lit_code);
            if (!$facility_5179 || !$facility_lit) {
                Log::error("Facilities with codes {$this->facility_5179_code} or {$this->facility_lit_code} not found.");
                return;
            }

            // Update balances from 5170 to LIT
            Balance::where('facility_id', $facility_5179->id)
                ->where('company_id', $this->company->id)
                ->update(['facility_id' => $facility_lit->id]);

            // Update 'LIT' facility code to 5170
            $this->updateFacilityCode($facility_lit, $this->facility_5179_code);    
            // Disable foreign key constraints for deletion
            Schema::disableForeignKeyConstraints();

            // Delete old facility 5170
            $this->deleteFacility($facility_5179->id);
            $this->deleteResident($facility_5179->id);

            // Re-enable foreign key constraints
            Schema::enableForeignKeyConstraints();

            // Update facility_code_resident_id in resident table
            $this->updateFacilityCodeResidentId($facility_lit);
            DB::commit();

            Log::info('Facility update and balance transfer completed successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error during facility update: " . $e->getMessage());
        }
    }

    /**
     * Find a facility by code within the current company.
     *
     * @param string|int $code
     * @return Facility|null
     */
    private function findFacilityByCode($code)
    {
        return Facility::where('company_id', $this->company->id)
            ->where('code', $code)
            ->first();
    }

    /**
     * Update the facility code.
     *
     * @param Facility $facility
     * @param string|int $newCode
     * @return void
     */
    private function updateFacilityCode(Facility $facility, $newCode)
    {
        $facility->update(['code' => $newCode, 'enabled' => 1]);
    }

    /**
     * Delete a facility by code within the current company.
     *
     * @param string|int $code
     * @return void
     */
    private function deleteFacility($id)
    {
        Facility::where('id', $id)
            ->delete();
    }
    /**
     * Delete a Resident by code within the current company.
     *
     * @param string|int $code
     * @return void
     */
    private function deleteResident($id)
    {
        Resident::where('facility_id', $id)->where('company_id', $this->company->id)
            ->delete();
    }
    /**
     * Update a Resident by code within the current company.
     *
     * @param facility
     * @return void
     */
    public function updateFacilityCodeResidentId($facility) {
        $residents = Resident::where('facility_id', $facility->id)->where('company_id', $this->company->id)->get();
        foreach($residents as $resident) {
            $code = $facility->code."_".$resident->resident_id;
            $resident->update(['facility_code_resident_id' => $code]);
        }


    }
}
