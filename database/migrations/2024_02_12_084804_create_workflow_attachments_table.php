<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\WorkflowTemplate;

class CreateWorkflowAttachmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('workflow_attachments', function (Blueprint $table) {
            $table->id();
            $table->string('title')->index('title_index');
            $table->text('description');
            $table->text('icon');
            $table->string('slug');
            $table->boolean('active')->index('active_index')->default(true);
        });
        // Inserting Existing records
        DB::table('workflow_attachments')->insert([
            ['title' => WorkflowTemplate::ATTACHED_TO_RESIDENT, 'description' => 'Start a workflow whose Tasks are related to residents.', 'icon' =>'/assets/images/workflow-types/resident.png', 'slug'=> 'resident'],
            ['title' => WorkflowTemplate::ATTACHED_TO_BALANCE, 'description' => 'Start a workflow whose Tasks are related to balances.', 'icon' =>'/assets/images/workflow-types/balance.png', 'slug'=> 'balance'],
            ['title' => WorkflowTemplate::ATTACHED_TO_BUCKET, 'description' => 'Start a workflow whose Tasks are related to buckets (for example the current, 30, 60 or 90 day buckets).', 'icon' =>'/assets/images/workflow-types/bucket.png', 'slug'=> 'bucket'],
            ['title' => WorkflowTemplate::ATTACHED_TO_FACILITY, 'description' => 'Start a workflow whose Tasks are related to facilities.', 'icon' =>'/assets/images/workflow-types/facility.png', 'slug'=> 'facility'],
            ['title' => WorkflowTemplate::ATTACHED_TO_COMPANY, 'description' => 'Start a workflow whose Tasks are related to the whole Company.', 'icon' =>'/assets/images/workflow-types/company.png', 'slug'=> 'company'],
            ['title' => WorkflowTemplate::ATTACHED_TO_STAFF, 'description' => 'Start a workflow whose Tasks are related to  employee members.', 'icon' =>'/assets/images/workflow-types/staff.png', 'slug'=> 'employee'],
            ['title' => 'Payer Type', 'description' => 'Start a workflow whose Tasks are related to Payer Types.', 'icon' =>'/assets/images/workflow-types/payer-type.png', 'slug'=> 'PayerType'],
            ['title' => WorkflowTemplate::ATTACHED_TO_PAYER, 'description' => 'Start a workflow whose Tasks are related to Payers.', 'icon' =>'/assets/images/workflow-types/payer.png', 'slug'=> 'payer'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('workflow_attachments');
    }
}
