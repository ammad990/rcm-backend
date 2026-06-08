<?php

use App\Models\Company;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Update24BucketsInCompaniesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->boolean('is_24_buckets')->default(0)->after('external_id');
            $table->index('is_24_buckets');
        });

        $companies24Buckets = [36, 48, 46, 57, 58, 59, 60, 1111];
        Company::whereIn('external_id', $companies24Buckets)->update(['is_24_buckets' => 1]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn('is_24_buckets');
        });
    }
}
