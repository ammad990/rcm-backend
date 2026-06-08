<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDefaultValuesToNewBuckets extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('balances', function (Blueprint $table) {
            $table->decimal('bucket_690', 20, 2)->default(0.00)->change();
            $table->decimal('bucket_660', 20, 2)->default(0.00)->change();
            $table->decimal('bucket_630', 20, 2)->default(0.00)->change();
            $table->decimal('bucket_600', 20, 2)->default(0.00)->change();
            $table->decimal('bucket_570', 20, 2)->default(0.00)->change();
            $table->decimal('bucket_540', 20, 2)->default(0.00)->change();
            $table->decimal('bucket_510', 20, 2)->default(0.00)->change();
            $table->decimal('bucket_480', 20, 2)->default(0.00)->change();
            $table->decimal('bucket_450', 20, 2)->default(0.00)->change();
            $table->decimal('bucket_420', 20, 2)->default(0.00)->change();
            $table->decimal('bucket_390', 20, 2)->default(0.00)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('balances', function (Blueprint $table) {
            $table->decimal('bucket_690', 20, 2)->nullable();
            $table->decimal('bucket_660', 20, 2)->nullable();
            $table->decimal('bucket_630', 20, 2)->nullable();
            $table->decimal('bucket_600', 20, 2)->nullable();
            $table->decimal('bucket_570', 20, 2)->nullable();
            $table->decimal('bucket_540', 20, 2)->nullable();
            $table->decimal('bucket_510', 20, 2)->nullable();
            $table->decimal('bucket_480', 20, 2)->nullable();
            $table->decimal('bucket_450', 20, 2)->nullable();
            $table->decimal('bucket_420', 20, 2)->nullable();
            $table->decimal('bucket_390', 20, 2)->nullable();
        });
    }
}
