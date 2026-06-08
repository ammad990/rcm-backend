<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\BucketDetail;

class DropForeignBalanceIdFromBucketDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bucket_details', function (Blueprint $table) {
            $table->dropForeign(['balance_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bucket_details', function (Blueprint $table) {
            $table->foreign('balance_id')
                ->references('id')
                ->on('balances')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }
}
