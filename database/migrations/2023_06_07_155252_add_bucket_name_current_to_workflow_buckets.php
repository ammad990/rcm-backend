<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBucketNameCurrentToWorkflowBuckets extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('workflow_buckets', function (Blueprint $table) {
            $table->date('bucket_date')->after('user_id')->nullable();
            $table->string('bucket_name_current')->after('bucket_date')->nullable()->index('bucket_name_current_index');;
            $table->string('bucket_balance')->after('bucket_name_current')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('workflow_buckets', function (Blueprint $table) {            
            $table->dropColumn('bucket_date');
            $table->dropColumn('bucket_name_current');
            $table->dropColumn('bucket_balance');
        });
    }
}
