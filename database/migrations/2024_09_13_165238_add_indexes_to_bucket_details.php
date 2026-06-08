<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIndexesToBucketDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bucket_details', function (Blueprint $table) {
            $table->index(['color', 'bucket_name_current'], 'idx_bucket_details_color_bucket_name_current');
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
            $table->dropIndex('idx_bucket_details_color_bucket_name_current');
        });
    }
}
