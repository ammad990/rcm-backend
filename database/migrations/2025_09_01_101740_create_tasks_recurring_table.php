<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTasksRecurringTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tasks_recurring', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('task_id');
            $table->json('recur_every')->nullable();
            $table->boolean('is_recurring')->default(false);
            $table->date('expected_due_date')->nullable();
            $table->timestamps();
            $table->unsignedBigInteger('updated_by')->nullable();

            // Foreign keys
            $table->foreign('task_id')->references('id')->on('tasks')->onDelete('cascade');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tasks_recurring');
    }
}
