<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateWorkflowTasks extends Migration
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
            ->join('workflow_buckets', 'workflows.bucket_id', '=', 'workflow_buckets.id')
            ->whereNotNull('tasks.workflow_id')
            ->whereNotNull('workflows.bucket_id')
            ->update([
                'tasks.association' => 'App\Models\Balance',
                'tasks.bucket_name' => DB::raw('workflow_buckets.bucket_name'),
                'tasks.bucket_name_current' => DB::raw('workflow_buckets.bucket_name_current'),
                'tasks.association_label' => DB::raw("
                    CASE
                        WHEN workflow_buckets.bucket_name_current = 'current' THEN 'Bucket Current'
                        ELSE CONCAT(
                            UCASE(SUBSTRING(SUBSTRING_INDEX(REPLACE(workflow_buckets.bucket_name_current, '_', ' '), ' ', 1), 1, 1)),
                            SUBSTRING(SUBSTRING_INDEX(REPLACE(workflow_buckets.bucket_name_current, '_', ' '), ' ', 1), 2),
                            ' ',
                            SUBSTRING_INDEX(REPLACE(workflow_buckets.bucket_name_current, '_', ' '), ' ', -1)
                        )
                    END
                ")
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
