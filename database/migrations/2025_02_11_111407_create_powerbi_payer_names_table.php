<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePowerbiPayerNamesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('powerbi_payer_names', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable();
            $table->string('code2')->nullable();
            $table->string('description')->nullable();
            $table->unsignedBigInteger('payer_type_id');
            $table->integer('company_external_id');
            $table->timestamps();

            $table->foreign('payer_type_id')
                ->references('id')
                ->on('powerbi_payer_types')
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
        Schema::dropIfExists('powerbi_payer_names');
    }
}
