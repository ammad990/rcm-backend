<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewBucketsToBalancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('balances', function (Blueprint $table) {
            $table->decimal('bucket_690', 20, 2)->after('bucket_360');
            $table->decimal('bucket_660', 20, 2)->after('bucket_360');
            $table->decimal('bucket_630', 20, 2)->after('bucket_360');
            $table->decimal('bucket_600', 20, 2)->after('bucket_360');
            $table->decimal('bucket_570', 20, 2)->after('bucket_360');
            $table->decimal('bucket_540', 20, 2)->after('bucket_360');
            $table->decimal('bucket_510', 20, 2)->after('bucket_360');
            $table->decimal('bucket_480', 20, 2)->after('bucket_360');
            $table->decimal('bucket_450', 20, 2)->after('bucket_360');
            $table->decimal('bucket_420', 20, 2)->after('bucket_360');
            $table->decimal('bucket_390', 20, 2)->after('bucket_360');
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
            $table->dropColumn('bucket_390');
            $table->dropColumn('bucket_420');
            $table->dropColumn('bucket_450');
            $table->dropColumn('bucket_480');
            $table->dropColumn('bucket_510');
            $table->dropColumn('bucket_540');
            $table->dropColumn('bucket_570');
            $table->dropColumn('bucket_600');
            $table->dropColumn('bucket_630');
            $table->dropColumn('bucket_660');
            $table->dropColumn('bucket_690');
        });
    }
}