<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveTasksArchived extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('tasks_archived');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (!Schema::hasTable('tasks_archived')) {
            Schema::create('tasks_archived', function (Blueprint $table) {
                $table->id();
                $table->string('name', 255);
                $table->string('description', 3000)->nullable();
                $table->integer('status')->nullable();
                $table->date('due_date')->nullable();
                $table->boolean('state')->default(1);
                $table->integer('order')->nullable();

                $table->unsignedBigInteger('user_id')->nullable();
                $table->unsignedBigInteger('owner_id')->nullable();
                $table->unsignedBigInteger('resident_id')->nullable();
                $table->unsignedBigInteger('balance_id')->nullable();
                $table->unsignedBigInteger('workflow_id')->nullable();
                $table->unsignedBigInteger('task_template_id')->nullable();

                $table->timestamps();
                $table->longText('badge')->nullable();

                $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
                $table->foreign('owner_id')->references('id')->on('users')->onDelete('set null');
                $table->foreign('resident_id')->references('id')->on('residents')->onDelete('set null');
                $table->foreign('balance_id')->references('id')->on('balances')->onDelete('set null');
                $table->foreign('workflow_id')->references('id')->on('workflows')->onDelete('set null');
                $table->foreign('task_template_id')->references('id')->on('task_templates')->onDelete('set null');

                $table->index('user_id', 'tasks_user_id_foreign');
                $table->index('owner_id', 'tasks_owner_id_foreign');
                $table->index('resident_id', 'tasks_resident_id_foreign');
                $table->index('balance_id', 'tasks_balance_id_foreign');
                $table->index('workflow_id', 'tasks_workflow_id_foreign');
                $table->index('task_template_id', 'tasks_task_template_id_foreign');
            });
        }
    }
}
