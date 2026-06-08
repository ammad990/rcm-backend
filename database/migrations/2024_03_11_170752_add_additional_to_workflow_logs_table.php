<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAdditionalToWorkflowLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('workflow_logs', function (Blueprint $table) {
            $table->text('additional')->nullable()->after('users_id');
            $table->string('balance')->nullable()->after('additional');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('workflow_logs', function (Blueprint $table) {
            $table->dropColumn('additional');
            $table->dropColumn('balance');
        });
    }
}
