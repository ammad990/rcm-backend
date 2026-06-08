<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBalancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('balances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('resident_id');
            $table->unsignedBigInteger('facility_id');
            $table->unsignedBigInteger('payer_id');
            $table->decimal('total')->default(0);
            $table->decimal('current')->default(0);
            $table->decimal('bucket_30')->default(0);
            $table->decimal('bucket_60')->default(0);
            $table->decimal('bucket_90')->default(0);
            $table->decimal('bucket_120')->default(0);
            $table->decimal('bucket_150')->default(0);
            $table->decimal('bucket_180')->default(0);
            $table->decimal('bucket_210')->default(0);
            $table->decimal('bucket_240')->default(0);
            $table->decimal('bucket_270')->default(0);
            $table->decimal('bucket_300')->default(0);
            $table->decimal('bucket_330')->default(0);
            $table->decimal('bucket_360')->default(0);
            $table->string('insurance_co')->nullable();
            $table->string('policy_number', 500)->nullable();
            $table->boolean('state')->default(true);
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('resident_id')
                ->references('id')
                ->on('residents')
//                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('facility_id')
                ->references('id')
                ->on('facilities')
//                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('company_id')
                ->references('id')
                ->on('companies')
//                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('payer_id')
                ->references('id')
                ->on('payers')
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
        Schema::dropIfExists('balances');
    }
}
