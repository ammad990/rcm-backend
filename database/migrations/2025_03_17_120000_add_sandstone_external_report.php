<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSandstoneExternalReport extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('external_reports')->insert([
            'name' => 'Sandstone Report',
            'group_id' => '9f813613-a8e9-426d-979f-ae120652db1d',
            'report_id' => 'de98b908-a22e-4598-8ec1-32a2ab229765',
            'company_id' => 93,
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
            ->where('name', 'Sandstone Report')
            ->delete();
    }
}
