<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDashboardArBucketsIndexes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        // workflows: idx_workflows_template_company
        if (! $this->indexExists('workflows', 'idx_workflows_template_company')) {
            Schema::table('workflows', function (Blueprint $table) {
                $table->index(
                    ['workflow_template_id', 'deleted_at', 'resident_id', 'balance_id', 'bucket_id'],
                    'idx_workflows_template_company'
                );
            });
        }

        // residents: idx_residents_company_facility
        if (! $this->indexExists('residents', 'idx_residents_company_facility')) {
            Schema::table('residents', function (Blueprint $table) {
                $table->index(
                    ['company_id', 'facility_id', 'deleted_at'],
                    'idx_residents_company_facility'
                );
            });
        }

        // tasks: idx_tasks_workflow_status
        if (! $this->indexExists('tasks', 'idx_tasks_workflow_status')) {
            Schema::table('tasks', function (Blueprint $table) {
                $table->index(
                    ['workflow_id', 'deleted_at', 'status'],
                    'idx_tasks_workflow_status'
                );
            });
        }

        // workflow_templates: idx_workflow_templates_company
        if (! $this->indexExists('workflow_templates', 'idx_workflow_templates_company')) {
            Schema::table('workflow_templates', function (Blueprint $table) {
                $table->index(
                    ['company_id', 'attached_to', 'deleted_at', 'id'],
                    'idx_workflow_templates_company'
                );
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
        if ($this->indexExists('workflows', 'idx_workflows_template_company')) {
            Schema::table('workflows', function (Blueprint $table) {
                $table->dropIndex('idx_workflows_template_company');
            });
        }

        if ($this->indexExists('residents', 'idx_residents_company_facility')) {
            Schema::table('residents', function (Blueprint $table) {
                $table->dropIndex('idx_residents_company_facility');
            });
        }

        if ($this->indexExists('tasks', 'idx_tasks_workflow_status')) {
            Schema::table('tasks', function (Blueprint $table) {
                $table->dropIndex('idx_tasks_workflow_status');
            });
        }

        if ($this->indexExists('workflow_templates', 'idx_workflow_templates_company')) {
            Schema::table('workflow_templates', function (Blueprint $table) {
                $table->dropIndex('idx_workflow_templates_company');
            });
        }
    }
    private function indexExists(string $table, string $indexName): bool
    {
        $schema = DB::getDatabaseName();

        return DB::table('information_schema.statistics')
            ->where('table_schema', $schema)
            ->where('table_name', $table)
            ->where('index_name', $indexName)
            ->exists();
    }
}
