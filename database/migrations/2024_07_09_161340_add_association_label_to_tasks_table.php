<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAssociationLabelToTasksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tasks', function (Blueprint $table) {
            $associationCondition = "CASE
                                  WHEN `association` = 'App\\\\Models\\\\Resident' THEN 'Resident'
                                  WHEN `association` = 'App\\\\Models\\\\Balance' AND `bucket_name_current` IS NULL THEN 'Balance'
                                  WHEN `association` = 'App\\\\Models\\\\Balance' AND `bucket_name_current` = 'current' THEN 'Bucket Current'
                                  WHEN `association` = 'App\\\\Models\\\\Balance' AND `bucket_name_current` = 'bucket_30' THEN 'Bucket 30'
                                  WHEN `association` = 'App\\\\Models\\\\Balance' AND `bucket_name_current` = 'bucket_60' THEN 'Bucket 60'
                                  WHEN `association` = 'App\\\\Models\\\\Balance' AND `bucket_name_current` = 'bucket_90' THEN 'Bucket 90'
                                  WHEN `association` = 'App\\\\Models\\\\Balance' AND `bucket_name_current` = 'bucket_120' THEN 'Bucket 120'
                                  WHEN `association` = 'App\\\\Models\\\\Balance' AND `bucket_name_current` = 'bucket_150' THEN 'Bucket 150'
                                  WHEN `association` = 'App\\\\Models\\\\Balance' AND `bucket_name_current` = 'bucket_180' THEN 'Bucket 180'
                                  WHEN `association` = 'App\\\\Models\\\\Balance' AND `bucket_name_current` = 'bucket_210' THEN 'Bucket 210'
                                  WHEN `association` = 'App\\\\Models\\\\Balance' AND `bucket_name_current` = 'bucket_240' THEN 'Bucket 240'
                                  WHEN `association` = 'App\\\\Models\\\\Balance' AND `bucket_name_current` = 'bucket_270' THEN 'Bucket 270'
                                  WHEN `association` = 'App\\\\Models\\\\Balance' AND `bucket_name_current` = 'bucket_300' THEN 'Bucket 300'
                                  WHEN `association` = 'App\\\\Models\\\\Balance' AND `bucket_name_current` = 'bucket_330' THEN 'Bucket 330'
                                  WHEN `association` = 'App\\\\Models\\\\Balance' AND `bucket_name_current` = 'bucket_360' THEN 'Bucket 360'
                                  WHEN `association` = 'App\\\\Models\\\\Balance' AND `bucket_name_current` = 'bucket_390' THEN 'Bucket 390'
                                  WHEN `association` = 'App\\\\Models\\\\Balance' AND `bucket_name_current` = 'bucket_420' THEN 'Bucket 420'
                                  WHEN `association` = 'App\\\\Models\\\\Balance' AND `bucket_name_current` = 'bucket_450' THEN 'Bucket 450'
                                  WHEN `association` = 'App\\\\Models\\\\Balance' AND `bucket_name_current` = 'bucket_480' THEN 'Bucket 480'
                                  WHEN `association` = 'App\\\\Models\\\\Balance' AND `bucket_name_current` = 'bucket_510' THEN 'Bucket 510'
                                  WHEN `association` = 'App\\\\Models\\\\Balance' AND `bucket_name_current` = 'bucket_540' THEN 'Bucket 540'
                                  WHEN `association` = 'App\\\\Models\\\\Balance' AND `bucket_name_current` = 'bucket_570' THEN 'Bucket 570'
                                  WHEN `association` = 'App\\\\Models\\\\Balance' AND `bucket_name_current` = 'bucket_600' THEN 'Bucket 600'
                                  WHEN `association` = 'App\\\\Models\\\\Balance' AND `bucket_name_current` = 'bucket_630' THEN 'Bucket 630'
                                  WHEN `association` = 'App\\\\Models\\\\Balance' AND `bucket_name_current` = 'bucket_660' THEN 'Bucket 660'
                                  WHEN `association` = 'App\\\\Models\\\\Balance' AND `bucket_name_current` = 'bucket_690' THEN 'Bucket 690'
                                  WHEN `association` = 'App\\\\Models\\\\Facility' THEN 'Facility'
                                  WHEN `association` = 'App\\\\Models\\\\Payer' THEN 'Payer'
                                  WHEN `association` = 'App\\\\Models\\\\PayerType' THEN 'Payer Type'
                                  WHEN `association` = 'App\\\\Models\\\\Company' THEN 'Company'
                                  WHEN `association` = 'App\\\\Models\\\\Staff' THEN 'Employee'
                                  ELSE 'Unknown'
                               END";
            Schema::table('tasks', function (Blueprint $table) {
                $table->string('association_label')->nullable();
            });
            DB::statement("UPDATE tasks SET association_label = ".$associationCondition);
            Schema::table('tasks', function (Blueprint $table) {
                $table->index('association_label', 'index_association_label');
            });
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropIndex('index_association_label');
            $table->dropColumn('association_label');
        });
    }
}
