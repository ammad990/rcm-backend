<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToTaskTemplatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('task_templates', function (Blueprint $table) {
            $table->dropColumn('rules');
            $table->unsignedBigInteger('owner_rule_id')->nullable();
            $table->unsignedBigInteger('editor_id')->nullable();
            $table->boolean('required')->default(false);

            $table->foreign('editor_id')
                ->references('id')
                ->on('users')
                ->onUpdate('cascade');

            $table->foreign('owner_rule_id')
                ->references('id')
                ->on('task_owner_rules')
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
        Schema::table('task_templates', function (Blueprint $table) {
            $table->text('rules')->nullable();
            $table->dropForeign(['owner_rule_id']);
            $table->dropForeign(['editor_id']);
            $table->dropColumn(['owner_rule_id', 'editor_id', 'required']);
        });
    }
}
