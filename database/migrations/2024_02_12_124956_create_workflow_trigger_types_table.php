<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWorkflowTriggerTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('workflow_trigger_types', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->text('icon');
            $table->string('slug');
            $table->string('workflow_type');

        });
        // Inserting Existing records
        DB::table('workflow_trigger_types')->insert([
            ['title' => 'Activity in your EMR software', 'description' => 'Trigger based on values in a report file we pull from your EMR (or other software).', 'icon' =>'/assets/images/workflow-types/activity-emr-software.png', 'slug'=> 'activity-emr-software', 'workflow_type'=> 'automatic-trigger'],
            ['title' => 'Activity in AR Proactive', 'description' => 'Trigger based on values in our database.', 'icon' =>'/assets/images/workflow-types/activity-ar-proactive.png', 'slug'=> 'activity-ar-proactive', 'workflow_type'=> 'automatic-trigger']           
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('workflow_trigger_types');
    }
}
