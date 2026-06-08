<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEvercarePcc extends Migration
{
    protected $companyInternalId = 89;
    protected $companyName = 'Evercare Skilled Nursing';
    protected $reportId = 'e9971398-fdb8-40aa-b64f-b5c175b4e431';
    protected $groupId = '9f813613-a8e9-426d-979f-ae120652db1d';

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('external_reports')->insert([
            'name' => $this->companyName,
            'group_id' => $this->groupId,
            'report_id' => $this->reportId,
            'company_id' => $this->companyInternalId,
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
            ->where('name', $this->companyName)
            ->delete();
    }
}
