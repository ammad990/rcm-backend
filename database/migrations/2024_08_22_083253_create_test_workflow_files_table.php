<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTestWorkflowFilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('test_workflow_files', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->index('test_workflow_files_user_id');
            $table->integer('company_id')->index('test_workflow_files_company_id');
            $table->integer('report_id');
            $table->text('file_name');
            $table->unsignedBigInteger('file_size');
            $table->text('mime_type');
            $table->text('url');
            $table->timestamps();
            $table->softDeletes();
        });
        DB::statement('ALTER TABLE `test_workflow_files` ADD INDEX `test_workflow_files_file_name_index` (`file_name`(100));');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('test_workflow_files');
    }
}
