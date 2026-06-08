<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIndexesToTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('balances', function (Blueprint $table) {
            $table->index(['company_id', 'deleted_at', 'facility_id', 'id'], 'idx_balances_company_id_deleted_at_facility_id_id');
        });

        Schema::table('facilities', function (Blueprint $table) {
            $table->index(['id', 'enabled'], 'idx_facilities_id_enabled');
        });

        Schema::table('workflows', function (Blueprint $table) {
            $table->index(['balance_id', 'deleted_at', 'id'], 'idx_workflows_balance_id_deleted_at_id');
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->index(['workflow_id', 'deleted_at', 'status'], 'idx_tasks_workflow_id_deleted_at_status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('balances', function (Blueprint $table) {
            $table->dropIndex('idx_balances_company_id_deleted_at_facility_id_id');
        });

        Schema::table('facilities', function (Blueprint $table) {
            $table->dropIndex('idx_facilities_id_enabled');
        });

        Schema::table('workflows', function (Blueprint $table) {
            $table->dropIndex('idx_workflows_balance_id_deleted_at_id');
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->dropIndex('idx_tasks_workflow_id_deleted_at_status');
        });
    }
}
