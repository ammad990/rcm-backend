<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameNotesPssToNotesEmr extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('notes_emr', function (Blueprint $table) {
            Schema::rename('notes_pcc', 'notes_emr');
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
            Schema::rename('notes_emr', 'notes_pcc');
        });
    }
}
