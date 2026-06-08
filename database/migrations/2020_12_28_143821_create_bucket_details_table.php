<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBucketDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bucket_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('balance_id');
            $table->unsignedBigInteger('user_id');
            $table->string('bucket_name');
            $table->string('bucket_name_current');
            $table->string('bucket_balance');
            $table->string('color')->nullable();
            $table->integer('count_bucket_notes')->default(0);
            $table->json('count_users_watched_notes')->nullable();

            $table->timestamps();

            $table->foreign('balance_id')
                ->references('id')
                ->on('balances')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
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
        Schema::dropIfExists('bucket_details');
    }
}
