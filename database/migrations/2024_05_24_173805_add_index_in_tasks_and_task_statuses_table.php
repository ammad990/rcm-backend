<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\QueryException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIndexInTasksAndTaskStatusesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        try {
            Schema::table('task_statuses', function (Blueprint $table) {
                $table->index('code', 'task_statuses_code_index');
            });
        } catch (QueryException $e) {}

        try {
            Schema::table('tasks', function (Blueprint $table) {
                $table->index('facility_id', 'tasks_facility_id_index');
                $table->index('company_id', 'tasks_company_id_index');
                $table->index('state', 'tasks_state_index');
                $table->index('deleted_at', 'tasks_deleted_at_index');
                $table->foreign('status')->references('code')->on('task_statuses');
            });
        } catch (QueryException $e) {}

        try {
            Schema::table('workflows', function (Blueprint $table) {
                $table->index('deleted_at', 'workflows_deleted_at_index');
            });
        } catch (QueryException $e) {}
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('workflows', function (Blueprint $table) {
            $table->dropIndex('workflows_deleted_at_index');
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign('tasks_status_foreign');
            $table->dropIndex('tasks_deleted_at_index');
            $table->dropIndex('tasks_state_index');
            $table->dropIndex('tasks_facility_id_index');
            $table->dropIndex('tasks_company_id_index');
        });

        Schema::table('task_statuses', function (Blueprint $table) {
            $table->dropIndex('task_statuses_code_index');
        });
    }
}
