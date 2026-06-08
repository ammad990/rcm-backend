<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class RefactorDataRelayNotesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('data_relay_notes', function (Blueprint $table) {
            DB::statement('ALTER TABLE data_relay_notes MODIFY id BIGINT UNSIGNED NOT NULL');
            DB::statement('ALTER TABLE data_relay_notes DROP PRIMARY KEY');
            Schema::table('data_relay_notes', function (Blueprint $table) {
                $table->dropUnique('data_relay_notes_activity_id_unique');
            });
            DB::statement('ALTER TABLE data_relay_notes ADD PRIMARY KEY (company_id, activity_id)');
            Schema::table('data_relay_notes', function (Blueprint $table) {
                $table->index('id', 'data_relay_notes_id_index');
            });
            DB::statement('ALTER TABLE data_relay_notes MODIFY id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('data_relay_notes', function (Blueprint $table) {
            DB::statement('ALTER TABLE data_relay_notes MODIFY id BIGINT UNSIGNED NOT NULL');
            Schema::table('data_relay_notes', function (Blueprint $table) {
                $table->dropIndex('data_relay_notes_id_index');
            });
            DB::statement('ALTER TABLE data_relay_notes DROP PRIMARY KEY');
            $table->unique('activity_id', 'data_relay_notes_activity_id_unique');
            DB::statement('ALTER TABLE data_relay_notes MODIFY id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY');
        });
    }
}
