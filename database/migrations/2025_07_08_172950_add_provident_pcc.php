<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProvidentPcc extends Migration
{   
    protected $companyInternalId = 9;
    protected $companyName = 'Provident Healthcare Management';
    protected $reportId = 'cde015cf-6ac1-46f5-b5ee-4f32aff4cc9d';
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
