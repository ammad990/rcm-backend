<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UpdateTasksTemplateNameField extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('task_templates') && Schema::hasColumn('task_templates', 'name')) {
            DB::statement('ALTER TABLE `task_templates` CHANGE `name` `name` VARCHAR(500) NOT NULL');
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //! We don't want to go back to limit the column that's why we shouldn't use down method.
    }
}
