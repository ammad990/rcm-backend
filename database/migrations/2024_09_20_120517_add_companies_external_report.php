<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCompaniesExternalReport extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $reports = [
            ['name' => 'Aperion Report', 'company_id' => 82],
            ['name' => 'Goldwater Report', 'company_id' => 83],
            ['name' => 'Arcadia Report', 'company_id' => 84],
            ['name' => 'Elevate Report', 'company_id' => 85],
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
