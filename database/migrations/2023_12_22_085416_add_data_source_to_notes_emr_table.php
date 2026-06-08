<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDataSourceToNotesEmrTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('notes_emr', function (Blueprint $table) {
            $table->string('data_source')->nullable()->after('activity_id')->index('data_source_id_index');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('notes_emr', function (Blueprint $table) {
            $table->dropColumn('data_source');
        });
    }
}
