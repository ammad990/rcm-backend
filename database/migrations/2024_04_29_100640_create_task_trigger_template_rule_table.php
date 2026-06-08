<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTaskTriggerTemplateRuleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('task_trigger_template_rule', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('task_id')->index('task_trigger_template_rule_task_id');
            $table->unsignedBigInteger('workflow_id')->index('task_trigger_template_rule_workflow_id');
            $table->text('detail')->nullable();
            $table->text('task_details')->nullable();
            $table->text('trigger_rules')->nullable();
            $table->boolean('update')->default(0);
            $table->dateTime('date_trigger')->nullable();
            $table->timestamps();

            // Define foreign key constraints
            $table->foreign('task_id')->references('id')->on('task_templates');
            $table->foreign('workflow_id')->references('id')->on('workflows');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('task_trigger_template_rule');
    }
}
