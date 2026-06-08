<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class OptimizeIndexesForBalancesQuery extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('facilities', function (Blueprint $table) {
            $table->index(['enabled', 'company_id']);
        });

        Schema::table('payer_types', function (Blueprint $table) {
            $table->index(['name']);
        });

        Schema::table('payers', function (Blueprint $table) {
            $table->index(['desc']);
        });

        Schema::table('balances', function (Blueprint $table) {
            $table->index(['deleted_at', 'resident_id', 'payer_id']);
        });

       
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('facilities', function (Blueprint $table) {
            $table->dropIndex(['enabled', 'company_id']);
        });

        Schema::table('payer_types', function (Blueprint $table) {
            $table->dropIndex(['name']);
        });

        Schema::table('payers', function (Blueprint $table) {
            $table->dropIndex(['desc']);
        });

        Schema::table('balances', function (Blueprint $table) {
            $table->dropIndex(['deleted_at', 'resident_id', 'payer_id']);
        });


    }
}