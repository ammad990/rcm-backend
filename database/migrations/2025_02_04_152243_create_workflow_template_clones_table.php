<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWorkflowTemplateClonesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('workflow_template_clone_map')) {
            Schema::create('workflow_template_clone_map', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('template_id');
                $table->unsignedBigInteger('clone_id');
                $table->timestamps();

                // Indexes
                $table->index('template_id', 'workflow_template_clone_map_template_id_index');
                $table->index('clone_id', 'workflow_template_clone_map_clone_id_index');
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
        Schema::dropIfExists('workflow_template_clone_map');
    }
}
