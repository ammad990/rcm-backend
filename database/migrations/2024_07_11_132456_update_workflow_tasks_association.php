<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateWorkflowTasksAssociation extends Migration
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
            ->whereNotNull('workflows.facility_id')
            ->update([
                'tasks.association' => 'App\Models\Facility',
                'tasks.association_label' => 'Facility'
            ]);

        DB::table('tasks')
            ->join('workflows', 'tasks.workflow_id', '=', 'workflows.id')
            ->whereNotNull('tasks.workflow_id')
            ->whereNotNull('workflows.balance_id')
            ->whereNull('workflows.bucket_id')
            ->update([
                'tasks.association' => 'App\Models\Balance',
                'tasks.association_label' => 'Balance'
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
