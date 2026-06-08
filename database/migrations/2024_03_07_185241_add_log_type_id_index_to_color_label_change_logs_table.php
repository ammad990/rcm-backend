<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLogTypeIdIndexToColorLabelChangeLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('color_label_change_logs', function (Blueprint $table) {
            $table->index('log_type_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('color_label_change_logs', function (Blueprint $table) {
            $table->dropIndex(['log_type_id']);
        });
    }
}
