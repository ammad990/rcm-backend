<?php

use App\Models\WorkflowTemplate;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UpdateWorkflowAttachmentsResidentToPatient extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('workflow_attachments')
            ->where('slug', 'resident')
            ->update(['title' => 'Patient', 'description' => 'Start a workflow whose Tasks are related to patients.']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('workflow_attachments')
            ->where('title', 'Patient')
            ->update(['title' => WorkflowTemplate::ATTACHED_TO_RESIDENT, 'description' => 'Start a workflow whose Tasks are related to residents.']);
    }
}
