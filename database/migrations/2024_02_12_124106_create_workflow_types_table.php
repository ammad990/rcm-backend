<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWorkflowTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('workflow_types', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->text('icon');
            $table->string('slug');
        });
        // Inserting Existing records
        DB::table('workflow_types')->insert([
            ['title' => 'Automatic trigger', 'description' => 'Trigger the Workflow automatically.', 'icon' =>'/assets/images/workflow-types/automatic-trigger.png', 'slug'=> 'automatic-trigger'],
            ['title' => 'Scheduled trigger', 'description' => 'Set up a recurring trigger that repeats at specific date and time.', 'icon' =>'/assets/images/workflow-types/scheduled-trigger.png', 'slug'=> 'scheduled-trigger'],
            ['title' => 'Manual trigger', 'description' => 'Trigger the Workflow manually.', 'icon' =>'/assets/images/workflow-types/manual-trigger.png', 'slug'=> 'manual-trigger']            
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('workflow_types');
    }
}
