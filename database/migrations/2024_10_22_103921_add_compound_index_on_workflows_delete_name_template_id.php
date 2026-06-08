<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCompoundIndexOnWorkflowsDeleteNameTemplateId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $sm = Schema::getConnection()->getDoctrineSchemaManager();
        $indexesFound = $sm->listTableIndexes('workflows');

        if(!array_key_exists("idx_workflows_deleted_template", $indexesFound)) {
            Schema::table('workflows', function (Blueprint $table) {
                $table->index(['deleted_at', 'name', 'workflow_template_id'], 'idx_workflows_deleted_template');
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
        $sm = Schema::getConnection()->getDoctrineSchemaManager();
        $indexesFound = $sm->listTableIndexes('workflows');

        if(array_key_exists("idx_workflows_deleted_template", $indexesFound)) {
            Schema::table('workflows', function (Blueprint $table) {
                $table->dropIndex('idx_workflows_deleted_template');
            });
        }
    }
}
