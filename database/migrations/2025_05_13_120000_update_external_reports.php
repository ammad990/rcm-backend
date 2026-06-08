<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateExternalReports extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $updatedCompanies = [41, 50, 62, 63, 67, 71, 72, 79, 82, 83, 84, 85, 88, 90, 91, 93];

        DB::table('external_reports')
            ->whereIn('company_id', $updatedCompanies)
            ->update(['report_id' => 'e9971398-fdb8-40aa-b64f-b5c175b4e431']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $updatedCompanies = [41, 50, 62, 63, 67, 71, 72, 79, 82, 83, 84, 85, 88, 90, 91, 93];

        DB::table('external_reports')
            ->whereIn('company_id', $updatedCompanies)
            ->update(['report_id' => 'de98b908-a22e-4598-8ec1-32a2ab229765']);
    }
}
