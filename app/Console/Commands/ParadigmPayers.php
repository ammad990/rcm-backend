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

class ParadigmPayers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:ParadigmPayers';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix Payers in paradigm';

    private $companyId = 72;
    private $company;

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        AbstractImport::authSystem();

                $payerData = [
            ['code' => 'UMY', 'code2' => 'UHC', 'old_desc' => 'UHC Mycare Medicaid', 'new_desc' => 'MGD Medicaid - UHC Mycare'],
            ['code' => 'BCB', 'code2' => '', 'old_desc' => 'Anthem Medicaid Advantage', 'new_desc' => 'MGD Medicaid - Anthem Advantage'],
            ['code' => 'CSC', 'code2' => '', 'old_desc' => 'Caresource Mycare Medicaid', 'new_desc' => 'MGD Medicaid - Caresource Mycare'],
            ['code' => 'BMM', 'code2' => '', 'old_desc' => 'Buckeye Managed Care Medicaid', 'new_desc' => 'MGD Medicaid - Buckeye'],
            ['code' => 'ABH', 'code2' => '', 'old_desc' => 'Aetna Better Health Mycare Medicaid', 'new_desc' => 'MGD Medicaid - Aetna Better Health Mycare'],
            ['code' => 'CSS', 'code2' => '', 'old_desc' => 'Caresource Managed Medicaid', 'new_desc' => 'MGD Medicaid - Caresource'],
            ['code' => 'UMM', 'code2' => '', 'old_desc' => 'UHC Managed Medicaid', 'new_desc' => 'MGD Medicaid - UHC'],
            ['code' => 'MHM', 'code2' => '', 'old_desc' => 'Molina Mycare Medicaid', 'new_desc' => 'MGD Medicaid - Molina Mycare'],
            ['code' => 'MOM', 'code2' => '', 'old_desc' => 'Molina Managed Care Medicaid', 'new_desc' => 'MGD Medicaid - Molina'],
            ['code' => 'MMG', 'code2' => 'Ohio', 'old_desc' => 'Managed Medicaid - Ohio', 'new_desc' => 'MGD Medicaid - Amerihealth Caritas'],
            ['code' => 'HMA', 'code2' => '', 'old_desc' => 'Humana Healthy Horizon Medicaid', 'new_desc' => 'MGD Medicaid - Humana Healthy Horizon'],
        ];

        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            DB::beginTransaction();

            foreach ($payerData as $payer) {
                DB::table('payers')
                    ->where('code', $payer['code'])
                    ->where('code2', $payer['code2'])
                    ->where('desc', $payer['new_desc'])
                    ->where('company_id', $this->companyId)
                    ->delete();

                // Step 2: Update the old description with the new description
                DB::table('payers')
                    ->where('code', $payer['code'])
                    ->where('code2', $payer['code2'])
                    ->where('desc', $payer['old_desc'])
                    ->where('company_id', $this->companyId)
                    ->update(['desc' => $payer['new_desc']]);
            }

            DB::commit();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            echo "Payer descriptions updated and cleaned successfully.";
        } catch (\Exception $e) {
            DB::rollBack();
            echo "An error occurred: " . $e->getMessage();
        }
    
    }
    
}
