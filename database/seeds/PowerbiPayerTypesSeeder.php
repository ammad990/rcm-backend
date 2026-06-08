<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class PowerbiPayerTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $payerTypes = [
            'Insurance Coinsurance',
            'Managed Care',
            'Managed Care Part B',
            'Managed Care Skilled',
            'Managed Medicaid',
            'Medicaid',
            'Medicaid Coinsurance',
            'Medicaid Pending',
            'Medicare A',
            'Medicare B',
            'Other',
            'Outpatient',
            'Patient Liability',
            'Private',
            'Private Coinsurance',
            'Private Pay',
            'VA',
        ];

        foreach ($payerTypes as $type) {
            DB::table('powerbi_payer_types')->insert([
                'name' => $type,
                'company_external_id' => 36,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
    }
}
