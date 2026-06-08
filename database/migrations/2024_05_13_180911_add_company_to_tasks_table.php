<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCompanyToTasksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->string('company_id')->nullable();
        });

        DB::table('tasks')
            ->join('residents', 'tasks.resident_id', '=', 'residents.id')
            ->whereNotNull('residents.company_id')
            ->update(['tasks.company_id' => DB::raw('residents.company_id')]);

        Schema::table('tasks', function (Blueprint $table) {
            $table->string('company_id')->nullable(false)->change();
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
            $table->dropColumn('company_id');
        });
    }
}
