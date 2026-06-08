<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use App\Models\Task;

class AddFacilityToTasksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->string('facility_id')->nullable();
        });

        DB::table('tasks')
            ->join('residents', 'tasks.resident_id', '=', 'residents.id')
            ->whereNotNull('residents.facility_id')
            ->update(['tasks.facility_id' => DB::raw('residents.facility_id')]);

        Schema::table('tasks', function (Blueprint $table) {
            $table->string('facility_id')->nullable(false)->change();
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
            $table->dropColumn('facility_id');
        });
    }
}
