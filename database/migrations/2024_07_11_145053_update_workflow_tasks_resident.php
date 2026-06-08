<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateWorkflowTasksResident extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('tasks')
            ->join('workflows', 'tasks.workflow_id', '=', 'workflows.id')
            ->whereNotNull('tasks.workflow_id')
            ->whereNotNull('workflows.resident_id')
            ->whereNull('workflows.facility_id')
            ->whereNull('workflows.balance_id')
            ->whereNull('workflows.bucket_id')
            ->update([
                'tasks.association' => 'App\Models\Resident',
                'tasks.association_label' => 'Resident'
            ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
