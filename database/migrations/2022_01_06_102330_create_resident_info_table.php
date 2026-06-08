<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResidentInfoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('resident_info', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('resident_id');
            $table->text('summary')->nullable();
            $table->unsignedBigInteger('creator_id');
            $table->unsignedBigInteger('editor_id')->nullable();
            $table->timestamps();


            $table->foreign('resident_id')
                ->references('id')
                ->on('residents')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('creator_id')
                ->references('id')
                ->on('users')
                ->onUpdate('cascade');

            $table->foreign('editor_id')
                ->references('id')
                ->on('users')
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
        Schema::dropIfExists('resident_info');
    }
}
