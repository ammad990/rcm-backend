<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTaskOwnerRulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('task_owner_rules', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('current_rule', 5000)->nullable();
            $table->json('awaiting_implementation')->nullable();
            $table->json('rule', 5000)->nullable();
            $table->integer('code');
            $table->boolean('required')->default(false);
            $table->unsignedBigInteger('editor_id')->nullable();
            $table->unsignedBigInteger('report_id')->nullable();
            $table->unsignedBigInteger('company_id');
            $table->timestamps();

            $table->foreign('editor_id')
                ->references('id')
                ->on('users')
                ->onUpdate('cascade');

            $table->foreign('report_id')
                ->references('id')
                ->on('reports')
                ->onUpdate('cascade');

            $table->foreign('company_id')
                ->references('id')
                ->on('companies')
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
        Schema::dropIfExists('task_owner_rules');
    }
}
