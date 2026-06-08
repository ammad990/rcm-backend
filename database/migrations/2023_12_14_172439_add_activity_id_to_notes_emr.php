<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddActivityIdToNotesEmr extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('notes_emr', function (Blueprint $table) {
            $table->unsignedBigInteger('activity_id')->nullable()->after('balance_id')->index('activity_id_index');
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
            $table->dropColumn('activity_id');
        });
    }
}
