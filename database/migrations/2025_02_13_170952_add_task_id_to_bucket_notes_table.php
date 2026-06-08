<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTaskIdToBucketNotesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $columnExists = DB::select("SELECT COLUMN_NAME 
                                    FROM INFORMATION_SCHEMA.COLUMNS 
                                    WHERE TABLE_NAME = 'bucket_notes' 
                                    AND COLUMN_NAME = 'task_id'");

        if (!$columnExists) {
            Schema::table('bucket_notes', function (Blueprint $table) {
                $table->unsignedBigInteger('task_id')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bucket_notes', function (Blueprint $table) {
            if (Schema::hasColumn('bucket_notes', 'task_id')) {
                $table->dropColumn('task_id');              
            }
        });
    }
}
