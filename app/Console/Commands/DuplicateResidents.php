<?php

namespace App\Console\Commands;

use App\Models\Balance;
use App\Models\Resident;
use App\Models\Workflow;
use App\Models\Task;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class DuplicateResidents extends Command
{
    protected $signature = 'fix:DuplicateResidents {company_external_id}';
    protected $description = 'Fix duplicate residents for legacy systems';

    private $companyId;

    public function handle()
    {
        $this->companyId = $this->argument('company_external_id');

        if (!$this->companyId) {
            $this->error('Invalid company_external_id provided.');
            return;
        }

        DB::beginTransaction();
        try {
            $this->info('Starting duplicate resident cleanup process...');

            // Step 1: Delete duplicate residents without balances or workflows
            $residentIds = $this->getDuplicateResidentsWithoutBalancesOrWorkflows();
            $this->processResidents($residentIds, 'No duplicate residents without balances or workflows found.');

            // Step 2: Delete duplicate residents with workflows but no balances
            $residentIds = $this->getDuplicateResidentsWithoutBalances();
            $this->processResidents($residentIds, 'No duplicate residents with workflows but no balances found.');

            // Step 3: Delete duplicate residents with only deleted balances
            $residentIds = $this->getDuplicateResidentsWithDeletedBalances();
            $this->processResidents($residentIds, 'No duplicate residents with only deleted balances found.');

            DB::commit();
            $this->info('Duplicate resident cleanup process completed successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error during duplicate resident cleanup: ' . $e->getMessage());
            $this->error('An error occurred: ' . $e->getMessage());
        }
    }

    private function getDuplicateQuery()
    {
        return DB::table('residents')
            ->select('resident_id', 'first_name', 'last_name')
            ->where('company_id', $this->companyId)
            ->groupBy('resident_id', 'first_name', 'last_name')
            ->havingRaw('COUNT(*) > 1');
    }

    private function getDuplicateResidentsWithoutBalancesOrWorkflows()
    {
        $duplicates = $this->getDuplicateQuery();
        return DB::table('residents as r')
            ->joinSub($duplicates, 'duplicates', function ($join) {
                $join->on('r.resident_id', '=', 'duplicates.resident_id')
                     ->on('r.first_name', '=', 'duplicates.first_name')
                     ->on('r.last_name', '=', 'duplicates.last_name');
            })
            ->leftJoin('workflows as w', 'r.id', '=', 'w.resident_id')
            ->leftJoin('balances as b', 'r.id', '=', 'b.resident_id')
            ->whereNull('w.resident_id')
            ->whereNull('b.resident_id')
            ->orderBy('r.created_at', 'asc')
            ->pluck('r.id');
    }

    private function getDuplicateResidentsWithoutBalances()
    {
        $duplicates = $this->getDuplicateQuery();
        return DB::table('residents as r')
            ->joinSub($duplicates, 'duplicates', function ($join) {
                $join->on('r.resident_id', '=', 'duplicates.resident_id')
                     ->on('r.first_name', '=', 'duplicates.first_name')
                     ->on('r.last_name', '=', 'duplicates.last_name');
            })
            ->leftJoin('balances as b', 'r.id', '=', 'b.resident_id')
            ->whereNull('b.resident_id')
            ->orderBy('r.created_at', 'asc')
            ->pluck('r.id');
    }

    private function getDuplicateResidentsWithDeletedBalances()
    {
        $duplicates = $this->getDuplicateQuery();
        return DB::table('residents as r')
            ->joinSub($duplicates, 'duplicates', function ($join) {
                $join->on('r.resident_id', '=', 'duplicates.resident_id')
                     ->on('r.first_name', '=', 'duplicates.first_name')
                     ->on('r.last_name', '=', 'duplicates.last_name');
            })
            ->leftJoin('balances as b', 'r.id', '=', 'b.resident_id')
            ->groupBy('r.id')
            ->havingRaw('COUNT(CASE WHEN b.deleted_at IS NULL THEN 1 END) = 0')
            ->orderBy('r.created_at', 'asc')
            ->pluck('r.id');
    }

    private function processResidents($residentIds, $emptyMessage)
    {
        if ($residentIds->isEmpty()) {
            $this->info($emptyMessage);
            return;
        }

        $this->deleteWorkflows($residentIds);
        $this->deleteManualTasks($residentIds);

        Resident::whereIn('id', $residentIds)->each(function ($resident) {
            $resident->delete(); // Soft delete
        });

        $this->info(count($residentIds) . ' residents processed successfully.');
    }

    private function deleteWorkflows($residentIds)
    {
        Workflow::whereIn('resident_id', $residentIds)
            ->where('company_id', $this->companyId)
            ->get()
            ->each(function ($workflow) {
                $workflow->tasks()->delete();
                $workflow->delete();
            });
    }

    private function deleteManualTasks($residentIds)
    {
        Task::whereIn('resident_id', $residentIds)
            ->where('company_id', $this->companyId)
            ->delete();
    }
}
