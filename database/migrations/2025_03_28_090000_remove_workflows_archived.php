<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveWorkflowsArchived extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('workflows_archived');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (!Schema::hasTable('workflows_archived')) {
            Schema::create('workflows_archived', function (Blueprint $table) {
                $table->id();
                $table->string('name', 255)->nullable();
                $table->string('description', 255)->nullable();
                $table->string('color', 30)->default('#ffffff');
                $table->boolean('email_sent')->default(1);

                $table->unsignedBigInteger('workflow_template_id')->nullable();
                $table->unsignedBigInteger('company_id')->nullable();
                $table->unsignedBigInteger('resident_id')->nullable();
                $table->unsignedBigInteger('balance_id')->nullable();

                $table->timestamps();
                $table->timestamp('deleted_at')->nullable();

                $table->foreign('workflow_template_id')->references('id')->on('workflow_templates')->onDelete('set null');
                $table->foreign('company_id')->references('id')->on('companies')->onDelete('set null');
                $table->foreign('resident_id')->references('id')->on('residents')->onDelete('set null');
                $table->foreign('balance_id')->references('id')->on('balances')->onDelete('set null');

                $table->index('workflow_template_id', 'workflows_workflow_template_id_foreign');
                $table->index('company_id', 'workflows_company_id_foreign');
                $table->index('resident_id', 'workflows_resident_id_foreign');
                $table->index('balance_id', 'workflows_balance_id_foreign');
            });
        }
    }
}
