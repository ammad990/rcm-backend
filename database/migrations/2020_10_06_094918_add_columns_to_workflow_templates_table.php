<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToWorkflowTemplatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('workflow_templates', function (Blueprint $table) {
            $table->dropColumn('type_of_creation');
            $table->dropColumn('development_rules');

            $table->boolean('state')->default(false);
            $table->string('current_trigger', 5000)->nullable();
            $table->json('awaiting_implementation')->nullable();
            $table->json('development_rule_ids')->nullable();
            $table->unsignedBigInteger('editor_id')->nullable();
            $table->unsignedBigInteger('report_id')->nullable();

            $table->foreign('editor_id')
                ->references('id')
                ->on('users')
                ->onUpdate('cascade');

            $table->foreign('report_id')
                ->references('id')
                ->on('reports')
                ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('workflow_templates', function (Blueprint $table) {
            $table->dropForeign(['report_id']);
            $table->dropColumn(['state', 'current_trigger', 'new_trigger', 'development_rule_ids', 'report_id']);
            $table->string('type_of_creation');
            $table->text('development_rules')->nullable();
        });
    }
}
