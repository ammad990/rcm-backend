<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PopulateTasksAssociation extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('tasks')
            ->whereNull('association')
            ->whereNotNull('balance_id')
            ->update(['association' => 'App\Models\Balance']);

        DB::table('tasks')
            ->whereNull('association')
            ->whereNull('balance_id')
            ->update(['association' => 'App\Models\Resident']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
}
