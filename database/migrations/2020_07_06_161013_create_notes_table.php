<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNotesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->dateTime('date');
            $table->string('created_by');
            $table->string('type');
            $table->text('note');
            $table->unsignedBigInteger('resident_id')->nullable();
            $table->unsignedBigInteger('balance_id')->nullable();
            $table->timestamps();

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
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('notes');
    }
}
