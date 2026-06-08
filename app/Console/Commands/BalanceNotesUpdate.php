<?php

namespace App\Console\Commands;

use App\Models\Payer;
use App\Models\Company;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BalanceNotesUpdate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:BalanceNotesUpdate {company_external_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update Archived balances to in the notes with the active';

    /**
     * Execute the console command.
     */

    public function handle()
    {
        $companyId = $this->argument('company_external_id');

        if (!$companyId) {
            $this->error('Invalid company_external_id provided.');
            return;
        }
        $query = Company::query();
        $companies = $query->where('external_id', $companyId)
        ->where('is_visible', 1)->get();
        // Process each company
        foreach ($companies as $company) {
            $this->info("Processing company: {$company->name} (ID: {$company->external_id})");
            $zeroBalances = $this->getZeroBalance($company);
            $this->info("Processing Notes");
            $mappedBalances = $this->processBalances($zeroBalances, $company);
            $this->updateBalanceId($mappedBalances);
            $this->info("Process payers for Archived Balances");
            $mappedPayers = $this->processPayers($zeroBalances, $company);
            $this->updatePayers($mappedPayers);
        }
        foreach ($companies as $company) {
            $duplicatePayers = $this->getDuplicatePayers($company);
            $this->info("Delete Duplicate Payers");
            $deletePayers = $this->deletePayers($duplicatePayers, $company);
        }

    }

    public function getZeroBalance($company){

          $zeroBalances = DB::table('balances')
            ->where('balances.total', 0)
            ->where('balances.company_id', $company->id)
            ->whereNotNull('balances.deleted_at')
            ->select('balances.id as balance_id', 'balances.resident_id', 'balances.facility_id', 'balances.payer_id')
            ->get();
            return $zeroBalances;
    }
    public function getDuplicatePayers($company){

          $duplicatePayers = DB::table('payers')
            ->where('company_id', $company->id)
            ->groupBy('code', 'code2')
            ->get();
            return $duplicatePayers;
    }
    public function processBalances($zeroBalances, $company){
        $filteredZeroBalances = [];
        foreach ($zeroBalances as $zeroBalance) {
            $zeroPayer = DB::table('payers')->where('id', $zeroBalance->payer_id)->first();
            if(!$zeroPayer) {
                continue;
            }
            $payerIds = DB::table('payers')
            ->where('code', $zeroPayer->code)
            ->where(function ($query) use ($zeroPayer) {
                if (empty($zeroPayer->code2)) {
                    $query->whereNull('code2')->orWhere('code2', '');
                } else {
                    $query->where('code2', $zeroPayer->code2);
                }
            })
            ->where('company_id', $company->id)
            ->pluck('id')
            ->toArray();
            if (empty($payerIds)) {
                continue;
            }
            $activeBalances = DB::table('balances')
                ->where('total', '>', 0)
                ->where('resident_id', $zeroBalance->resident_id)
                ->where('facility_id', $zeroBalance->facility_id)
                ->whereIn('payer_id', $payerIds)
                ->select('id as active_balance_id', 'resident_id', 'facility_id', 'payer_id')
                ->first();
            if ($activeBalances) {
                $zeroBalance->active_balance_id = $activeBalances->active_balance_id;
                $zeroBalance->active_balance_payer_id = $activeBalances->payer_id;
                $filteredZeroBalances[] = $zeroBalance;
            }
        }
        return $filteredZeroBalances;
    }
    public function processPayers($zeroBalances, $company){
        $filteredPayers = [];
        foreach ($zeroBalances as $zeroBalance) {
            $zeroPayer = DB::table('payers')->where('id', $zeroBalance->payer_id)->first();
            if(!$zeroPayer) {
                continue;
            }
            $payerId = DB::table('payers')
            ->where('code', $zeroPayer->code)
            ->where(function ($query) use ($zeroPayer) {
                if (empty($zeroPayer->code2)) {
                    $query->whereNull('code2')->orWhere('code2', '');
                } else {
                    $query->where('code2', $zeroPayer->code2);
                }
            })
            ->where('company_id', $company->id)
            ->orderByDesc('id')
            ->first(['id']);
            if(!$payerId) {
                continue;
            }
            $filteredPayers[] = [
                'balance_id' => $zeroBalance->balance_id,
                 'old_payer_id' =>$zeroBalance->payer_id,
                 'new_payer_id' => $payerId->id,
             ];
        }
        return $filteredPayers;
    }

    public function updateBalanceId($mappedBalances) {
            foreach($mappedBalances as $balance) {
                if (!empty($balance->balance_id) && isset($balance->active_balance_id)) {
                    $balance_id = $balance->balance_id;
                    $active_balance_id = $balance->active_balance_id;
                    $this->info("Balance {$balance_id} is updating with active balance ID = {$active_balance_id}");
                    DB::table('notes')
                        ->where('notable_id', $balance_id)
                        ->update(['notable_id' => $active_balance_id]);

                    DB::table('bucket_notes')
                        ->where('balance_id', $balance_id)
                        ->update(['balance_id' => $active_balance_id]);

                    DB::table('notes_emr')
                        ->where('balance_id', $balance_id)
                        ->update(['balance_id' => $active_balance_id]); 

                    DB::table('tasks')
                        ->where('balance_id', $balance_id)
                        ->update(['balance_id' => $active_balance_id]);

                    DB::table('workflows')
                        ->where('balance_id', $balance_id)
                        ->update(['balance_id' => $active_balance_id]);

                    DB::table('bucket_details')
                        ->where('balance_id', $balance_id)
                        ->update(['balance_id' => $active_balance_id]);

                    DB::table('workflow_buckets')
                        ->where('balance_id', $balance_id)
                        ->update(['balance_id' => $active_balance_id]);
                    //Remove duplicate balance
                     DB::table('balances')
                        ->where('id', $balance_id)
                        ->delete();
                }
            }
    }
    public function updatePayers($mappedPayers) {
        foreach($mappedPayers as $payer) {
            $balance_id = $payer['balance_id'];
            $old_payer_id = $payer['old_payer_id'];
            $new_payer_id = $payer['new_payer_id'];
            if($old_payer_id !=$new_payer_id) {
                $this->info("Updating  {$balance_id} from Payer {$old_payer_id} to new  = {$new_payer_id}");
                DB::table('balances')
                        ->where('id', $balance_id)
                        ->update(['payer_id' => $new_payer_id]);
            }
        }
    }
    public function deletePayers($duplicatePayers, $company) {
    foreach ($duplicatePayers as $payer) {
        $lastPayer = DB::table('payers')
            ->where('code', $payer->code)
            ->where(function ($query) use ($payer) {
                if (empty($payer->code2)) {
                    $query->whereNull('code2')->orWhere('code2', '');
                } else {
                    $query->where('code2', $payer->code2);
                }
            })
            ->where('company_id', $company->id)
            ->orderByDesc('id')
            ->first(['id']); // Get the last payer

        if ($lastPayer) {
            // Delete all payers except the last one
            DB::table('payers')
                ->where('code', $payer->code)
                ->where(function ($query) use ($payer) {
                    if (empty($payer->code2)) {
                        $query->whereNull('code2')->orWhere('code2', '');
                    } else {
                        $query->where('code2', $payer->code2);
                    }
                })
                ->where('company_id', $company->id)
                ->where('id', '!=', $lastPayer->id) // Exclude the last payer
                ->delete();
        }
    }
}

}
