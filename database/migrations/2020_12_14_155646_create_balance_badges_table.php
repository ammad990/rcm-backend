<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBalanceBadgesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('balance_badges', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('balance_id');
            $table->integer('count_balance_notes')->default(0);
            $table->integer('count_task_notes')->default(0);
            $table->json('count_users_watched_notes')->nullable();
            $table->timestamps();

            $table->foreign('balance_id')
                ->references('id')
                ->on('balances')
                ->onDelete('cascade')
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
        Schema::dropIfExists('balance_badges');
    }
}
