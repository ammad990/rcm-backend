<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddWorkflowsPerformanceIndex extends Migration
{
    /**
     * Run the migrations.
     *
     * Performance optimization for /api/get-balances endpoint
     * Addresses slow query in workflow templates retrieval (2088.57ms -> ~200-400ms)
     * 
     * Query being optimized:
     * SELECT w.workflow_template_id, w.name FROM workflows w
     * INNER JOIN workflow_templates wt ON w.workflow_template_id = wt.id
     * INNER JOIN balances b ON w.balance_id = b.id
     * WHERE w.company_id = 69 AND wt.attached_to = 'Balance' 
     * AND wt.deleted_at IS NULL AND w.deleted_at IS NULL AND b.deleted_at IS NULL
     * GROUP BY w.workflow_template_id
     *
     * @return void
     */
    public function up()
    {
        Schema::table('workflows', function (Blueprint $table) {
            $table->index(['company_id', 'deleted_at', 'workflow_template_id', 'balance_id'], 'idx_workflows_company_template_balance');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('workflows', function (Blueprint $table) {
            $table->dropIndex('idx_workflows_company_template_balance');
        });
    }
}
