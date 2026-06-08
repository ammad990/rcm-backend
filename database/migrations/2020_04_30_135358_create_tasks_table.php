<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTasksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description', 3000)->nullable();
            $table->integer('status');
            $table->date('due_date')->nullable();
            $table->boolean('state')->default(true);
            $table->integer('order')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->unsignedBigInteger('resident_id')->nullable();
            $table->unsignedBigInteger('balance_id')->nullable();
            $table->unsignedBigInteger('workflow_id')->nullable();
            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
//                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('owner_id')
                ->references('id')
                ->on('users')
//                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('resident_id')
                ->references('id')
                ->on('residents')
//                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('balance_id')
                ->references('id')
                ->on('balances')
//                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('workflow_id')
                ->references('id')
                ->on('workflows')
//                ->onDelete('cascade')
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
        Schema::dropIfExists('tasks');
    }
}
