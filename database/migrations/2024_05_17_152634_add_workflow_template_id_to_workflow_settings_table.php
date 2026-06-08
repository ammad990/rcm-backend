<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddWorkflowTemplateIdToWorkflowSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('workflow_settings', function (Blueprint $table) {
            $table->unsignedBigInteger('workflow_template_id')->nullable()->after('settings');
            $table->integer('report_code')->nullable()->after('settings');
            $table->text('rules')->nullable()->after('settings');
            $table->index('workflow_template_id', 'workflow_settings_workflow_template_id_index');
            $table->index('workflow_type', 'workflow_settings_workflow_type_index');
            $table->index('trigger_type', 'workflow_settings_trigger_type_index');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('workflow_settings', function (Blueprint $table) {
            $table->dropColumn('workflow_template_id');
            $table->dropColumn('report_code');
            $table->dropColumn('rules');
            $table->dropIndex('workflow_settings_workflow_template_id_index');
            $table->dropIndex('workflow_settings_workflow_type_index');
            $table->dropIndex('workflow_settings_trigger_type_index');
        });
    }
}
