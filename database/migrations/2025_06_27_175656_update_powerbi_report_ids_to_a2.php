<?php

use Illuminate\Database\Migrations\Migration;

class UpdatePowerbiReportIdsToA2 extends Migration
{
    const NEW_REPORT_ID = 'cde015cf-6ac1-46f5-b5ee-4f32aff4cc9d';
    const OLD_REPORT_ID = 'e9971398-fdb8-40aa-b64f-b5c175b4e431';

    const COMPANY_IDS = [
       67, 
       41, 
       63, 
       62, 
       93, 
       86, 
       95, 
       72, 
       50, 
       71, 
       79, 
       87, 
       83, 
       85, 
       78, 
       90, 
       84, 
       82, 
       88, 
       91, 
       89
    ];

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('external_reports')
            ->whereIn('company_id', self::COMPANY_IDS)
            ->update(['report_id' => self::NEW_REPORT_ID]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('external_reports')
            ->whereIn('company_id', self::COMPANY_IDS)
            ->update(['report_id' => self::OLD_REPORT_ID]);
    }
}
