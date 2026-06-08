<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddLabelAtInColorLabelChangeLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasColumn('color_label_change_logs', 'labeled_at') && !Schema::hasColumn('color_label_change_logs', 'log_type')) {
            Schema::table('color_label_change_logs', function (Blueprint $table) {
                $table->timestamp('labeled_at')->after('updated_at')->nullable();
                $table->string('log_type', 60)->after('labeled_at')->default('color_changed')->nullable();
            });
            DB::statement("UPDATE color_label_change_logs SET labeled_at = created_at");
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if(Schema::hasColumn('color_label_change_logs', 'labeled_at') && Schema::hasColumn('color_label_change_logs', 'log_type')) {
            Schema::table('color_label_change_logs', function (Blueprint $table) {
                $table->dropColumn('labeled_at');
                $table->dropColumn('log_type');
            });
        }
    }
}
