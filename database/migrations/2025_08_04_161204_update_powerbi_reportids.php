<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdatePowerbiReportIDS extends Migration
{

    const NEW_REPORT_ID = '861a472a-933a-4c11-8c9d-5e80bbc7dd82';
    const OLD_REPORT_ID_COMPANYS = 'c8ecb6ca-2cff-42b0-b840-5bd6d42cc075';
    const OLD_REPORT_ID_COMPANY = 'a0f46014-bf4d-4a3c-8d77-ffbd886946c3';
    const COMPANY = 70;
    const COMPANY_IDS = [
        50,
        41,
        67,
        82,
        83,
        84,
        85,
        88,
        79,
        71,
        62,
        63,
        72,
        90,
        78,
        91,
        93,
        87,
        86,
        95,
        89,
        9,
        92,
    ];

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('external_reports')
            ->whereIn('company_id',  self::COMPANY_IDS)
            ->where('report_id',  self::OLD_REPORT_ID_COMPANYS)
            ->update(['report_id' =>  self::NEW_REPORT_ID]);

        DB::table('external_reports')
            ->where('company_id',  self::COMPANY)
            ->where('report_id',  self::OLD_REPORT_ID_COMPANY)
            ->update(['report_id' =>  self::NEW_REPORT_ID]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {

        DB::table('external_reports')
            ->whereIn('company_id',  self::COMPANY_IDS)
            ->where('report_id',  self::NEW_REPORT_ID)
            ->update(['report_id' =>  self::OLD_REPORT_ID_COMPANYS]);

        DB::table('external_reports')
            ->where('company_id',  self::COMPANY)
            ->where('report_id',  self::NEW_REPORT_ID)
            ->update(['report_id' =>  self::OLD_REPORT_ID_COMPANY]);
    }
}
