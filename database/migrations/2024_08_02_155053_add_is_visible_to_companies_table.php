<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsVisibleToCompaniesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->boolean('is_visible')->after('is_scraped')->default(1);
        });
        $this->populateIsVisibleColumn();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn('is_visible');
        });
    }

    private function populateIsVisibleColumn()
    {
        $inactiveCompanyIds = [1, 2, 3, 4, 6, 8, 9, 10, 11, 13, 14, 16, 17, 18, 21, 24, 30, 31, 32, 33, 35, 37, 38, 39, 40, 42, 45, 49];
        DB::table('companies')
            ->whereIn('external_id', $inactiveCompanyIds)
            ->update(['is_visible' => 0]);
    }
}
