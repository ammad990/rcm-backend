<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePayersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable();
            $table->string('code2')->nullable();
            $table->string('desc')->nullable();
            $table->unsignedBigInteger('type_id');
            $table->string('account')->nullable();
            $table->unsignedBigInteger('company_id');
            $table->timestamps();

            $table->foreign('type_id')
                ->references('id')
                ->on('payer_types')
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
        Schema::dropIfExists('payers');
    }
}
