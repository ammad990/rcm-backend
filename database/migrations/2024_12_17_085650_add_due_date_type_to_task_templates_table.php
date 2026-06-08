<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDueDateTypeToTaskTemplatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('task_templates', function (Blueprint $table) {
            $table->string('due_date_type')->nullable();
        });
        DB::table('task_templates')->whereNull('due_date_type')->update(['due_date_type' => 'task']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('task_templates', function (Blueprint $table) {
            $table->dropColumn('due_date_type');
        });
    }
}
