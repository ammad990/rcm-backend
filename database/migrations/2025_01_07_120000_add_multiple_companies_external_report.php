<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMultipleCompaniesExternalReport extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $reports = [
            ['name' => 'Healthbridge Report', 'company_id' => 79],
            ['name' => 'Jenmax Report', 'company_id' => 71],
            ['name' => 'Symphony RCM Legacy Report', 'company_id' => 62],
            ['name' => 'Symphony RCM Tower Report', 'company_id' => 63],
        ];

        foreach ($reports as $report) {
            DB::table('external_reports')->insert([
                'name' => $report['name'],
                'group_id' => '9f813613-a8e9-426d-979f-ae120652db1d',
                'report_id' => 'de98b908-a22e-4598-8ec1-32a2ab229765',
                'company_id' => $report['company_id'],
                'only_admins' => 0
            ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $reportNames = ['Aperion Report', 'Goldwater Report', 'Arcadia Report', 'Elevate Report'];

        DB::table('external_reports')
            ->whereIn('name', $reportNames)
            ->delete();
    }
}
