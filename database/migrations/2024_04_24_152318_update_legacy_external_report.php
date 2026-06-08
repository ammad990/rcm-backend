<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateLegacyExternalReport extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('external_reports')
            ->where('name', 'LIKE', 'Legacy Report')
            ->update(['report_id' => 'cd71e11d-5550-43aa-962d-446fb0d0a6c0']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('external_reports')
            ->where('name', 'LIKE', 'Legacy Report')
            ->update(['report_id' => 'f8831625-dc93-43d1-b802-8fa0a1cbf92f']);
    }
}
