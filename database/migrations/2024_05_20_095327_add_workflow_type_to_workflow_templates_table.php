<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddWorkflowTypeToWorkflowTemplatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('workflow_templates', function (Blueprint $table) {
            $table->integer('workflow_type')->default(0)->after('editor_id')->index('workflow_templates_workflow_type_index');
            $table->integer('workflow_selection_type')->default(0)->after('editor_id')->index('workflow_templates_workflow_selection_type_index');
        });
        DB::table('workflow_templates')->where('state', 0)->update(['workflow_type' => 0, 'workflow_selection_type' =>0]);
        DB::table('workflow_templates')->where('state', 1)->update(['workflow_type' => 1, 'workflow_selection_type' =>1]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('workflow_templates', function (Blueprint $table) {
            $table->dropColumn('workflow_type');
            $table->dropColumn('workflow_selection_type');
        });
    }
}
