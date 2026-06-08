<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAttachFilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('attach_files')){
            Schema::create('attach_files', function (Blueprint $table) {
                $table->id();
                $table->morphs('notable');
                $table->decimal('notable_balance', 18, 2)->nullable();
                $table->text('notable_bucket')->nullable();
                $table->date('notable_date')->nullable();
                $table->bigInteger('user_id');
                $table->text('file_name');
                $table->bigInteger('file_size');
                $table->text('mime_type');
                $table->text('url');
                $table->timestamps();
                $table->timestamp('deleted_at', 0)->nullable();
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
        Schema::dropIfExists('attach_files');
    }
}
