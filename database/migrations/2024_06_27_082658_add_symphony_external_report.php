<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSymphonyExternalReport extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('external_reports')
            ->where('name', '=', 'Legacy Report')
            ->update(['report_id' => 'de98b908-a22e-4598-8ec1-32a2ab229765']);
        DB::table('external_reports')->insert([
            'name' => 'Symphony Report',
            'group_id' => '9f813613-a8e9-426d-979f-ae120652db1d',
            'report_id' => 'de98b908-a22e-4598-8ec1-32a2ab229765',
            'company_id' => 41,
            'only_admins' => 0
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('external_reports')
            ->where('name', '=', 'Legacy Report')
            ->update(['report_id' => 'cd71e11d-5550-43aa-962d-446fb0d0a6c0']);
        DB::table('external_reports')
            ->where('name', '=', 'Symphony Report')
            ->delete();
    }
}
