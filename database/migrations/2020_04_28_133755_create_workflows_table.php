<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWorkflowsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('workflows', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
            $table->string('color', 30)->default('#ffffff');
            $table->boolean('email_sent')->default(1);
            $table->unsignedBigInteger('workflow_template_id')->nullable();
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('resident_id');
            $table->unsignedBigInteger('balance_id')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('workflow_template_id')
                ->references('id')
                ->on('workflow_templates')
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

            $table->foreign('company_id')
                ->references('id')
                ->on('companies')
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
        Schema::dropIfExists('workflows');
    }
}
