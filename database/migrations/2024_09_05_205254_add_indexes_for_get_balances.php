<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIndexesForGetBalances extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('balances', function (Blueprint $table) {
            $table->index('deleted_at', 'idx_balances_deleted_at');
        });

        Schema::table('workflows', function (Blueprint $table) {
            $table->index(['balance_id', 'deleted_at'], 'idx_workflows_balance_id_deleted_at');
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
            $table->dropIndex('idx_balances_deleted_at');
        });

        Schema::table('workflows', function (Blueprint $table) {
            $table->dropIndex('idx_workflows_balance_id_deleted_at');
        });
    }
}
