<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UpdatedStaffToEmployeeDevelopmenetRules extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('workflow_development_rules')
            ->where('code', '32')
            ->update(['attached_to' => 'Employee', 'name' => 'The Employee does not have this workflow active for the same workflow detail']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('workflow_development_rules')
            ->where('code', '32')
            ->update(['attached_to' => 'Staff', 'name' => 'The Staff does not have this workflow active for the same workflow detail']);
    }
}
