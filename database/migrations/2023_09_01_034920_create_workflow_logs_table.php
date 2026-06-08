<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWorkflowLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('workflow_logs')) {
            Schema::create('workflow_logs', function (Blueprint $table) {
                $table->id();
                $table->timestamps();
                $table->string('type', 45);
                $table->unsignedBigInteger('workflows_id');
                $table->unsignedBigInteger('users_id');

                $table->index('workflows_id');
                $table->index('users_id');

                $table->foreign('workflows_id')
                    ->references('id')
                    ->on('workflows')
                    ->onDelete('NO ACTION')
                    ->onUpdate('NO ACTION');

                $table->foreign('users_id')
                    ->references('id')
                    ->on('users')
                    ->onDelete('NO ACTION')
                    ->onUpdate('NO ACTION');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('workflow_logs');
    }
}
