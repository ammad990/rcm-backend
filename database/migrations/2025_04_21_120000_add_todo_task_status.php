<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

class AddTodoTaskStatus extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Insert "To Do" status
        DB::table('task_statuses')->insert([
            'name' => 'To Do',
            'code' => 0,
            'category' => 'not done',
            'description' => '',
            'color' => '#0095ff',
            'default' => 0,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Create task_status_company table
        Schema::create('task_status_company', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('task_status_id');

            $table->unsignedInteger('list_order')->default(0);
            $table->boolean('enabled')->default(true);

            $table->timestamps();

            $table->unsignedBigInteger('updated_by')->nullable();

            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('task_status_id')->references('id')->on('task_statuses')->onDelete('cascade');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
        });

        // Migrate legacy data for visible companies
        $visibleCompanyIds = DB::table('companies')
            ->where('is_visible', true)
            ->pluck('id');

        $legacyStatuses = DB::table('company_task_statuses')
            ->whereIn('company_id', $visibleCompanyIds)
            ->get();

        $now = Carbon::now();

        $taskStatusCodes = DB::table('task_statuses')->pluck('code', 'id');

        // Insert legacy status links
        foreach ($legacyStatuses as $status) {
            $listOrder = $taskStatusCodes[$status->task_status_id] ?? 0;
            DB::table('task_status_company')->insert([
                'company_id' => $status->company_id,
                'task_status_id' => $status->task_status_id,
                'list_order' => $listOrder,
                'enabled' => $status->enabled,
                'created_at' => $now,
                'updated_at' => $now,
                'updated_by' => null,
            ]);
        }

        // Add "To Do" for each visible company with enabled = 0
        $toDoStatusId = DB::table('task_statuses')
            ->where('code', 0)
            ->value('id');

        foreach ($visibleCompanyIds as $companyId) {
            DB::table('task_status_company')->insert([
                'company_id' => $companyId,
                'task_status_id' => $toDoStatusId,
                'list_order' => 0,
                'enabled' => false,
                'created_at' => $now,
                'updated_at' => $now,
                'updated_by' => null,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('task_status_company');
        DB::table('task_statuses')->where('name', 'To Do')->delete();
    }
}
