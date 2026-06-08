<?php

use Illuminate\Database\Migrations\Migration;

class UpdateChristianPcc extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('external_reports')
            ->where('company_id', 78)
            ->update(['report_id' => 'e9971398-fdb8-40aa-b64f-b5c175b4e431']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('external_reports')
            ->where('company_id', 78)
            ->update(['report_id' => 'de98b908-a22e-4598-8ec1-32a2ab229765']);
    }
}
