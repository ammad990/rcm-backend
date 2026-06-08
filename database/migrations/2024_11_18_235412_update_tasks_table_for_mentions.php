<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UpdateTasksTableForMentions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $sm = Schema::getConnection()->getDoctrineSchemaManager();
        $indexesFound = $sm->listTableIndexes('tasks');

        Schema::table('tasks', function($table){
            if (!Schema::hasColumn('tasks', 'is_notifiable')){
                $table->boolean('is_notifiable')->default(false)->nullable();
            }
        });

        if(!array_key_exists("idx_description_fulltext", $indexesFound)) {
            Schema::table('tasks', function (Blueprint $table) {
                $table->fullText('description', 'idx_description_fulltext');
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
    }
}
