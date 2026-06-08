<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateCompaniesExternalId4NameTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('companies')->updateOrInsert(
            ['external_id' => 4],
            ['name' => 'Accolade Healthcare Old']
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('companies')->updateOrInsert(
            ['external_id' => 4],
            ['name' => 'Accolade Healthcare']
        );
    }
}
