<?php

namespace App\Console\Commands;

use App\Models\Payer;
use App\Models\Company;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PayerLogic extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:payerLogic';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update payers to set payer_id based on code and code2';

    /**
     * Execute the console command.
     */
    private $aragingCompanies = [5, 23, 25, 43, 44, 50, 51, 54, 55, 64, 66, 67, 36, 46, 48, 57, 58, 59, 60, 61, 62, 63, 65, 27];
    public function handle()
    {
        $query = Company::query();
        $companies = $query->whereIn('external_id', $this->aragingCompanies)
        ->where('is_visible', 1)->get();
        // Process each company
        foreach ($companies as $company) {
            $this->info("Processing company: {$company->name} (ID: {$company->external_id})");
            $this->updatePayerBalances($company);
        }
        $this->info("Payer logic update completed.");
    }

    /**
     * Update payer balances for a given company.
     */
    public function updatePayerBalances($company)
    {
        $updateNull = Payer::where('code2', '')
        ->where('company_id', $company->id)
        ->update(['code2' => null]);

        // Step 1: Get all payers that have the same code and code2 but different desc
        $payersWithDifferentDesc = DB::table('payers')
    ->selectRaw('MAX(id) AS id, code, code2, company_id, COUNT(id) as total_count')
    ->whereIn('company_id', [$company->id])
    ->groupBy('company_id', 'code', 'code2')
    ->havingRaw('COUNT(id) > 1')
    ->get();
        // Step 2: Iterate over each unique payer group
        foreach ($payersWithDifferentDesc as $payer) {
            // Find all payers with the same code and code2
            $matchingPayers = DB::table('payers')
                ->where('code', $payer->code)
                ->where('code2', $payer->code2)
                ->where('company_id', $payer->company_id)
                ->get();
            // If there are multiple payers with the same code and code2
            if ($matchingPayers->count() > 1) {
                $firstPayer =    $matchingPayers->first();
                $lastPayer =    $matchingPayers->last();
                $updated  = DB::table('balances')
                    ->whereIn('payer_id', $matchingPayers->pluck('id'))
                    ->whereNull('deleted_at')
                    ->update(['payer_id' => $payer->id]);
                $updated  = DB::table('balances')
                    ->whereIn('payer_id', $matchingPayers->pluck('id'))
                    ->whereNotNull('deleted_at')
                    ->update(['payer_id' => $firstPayer->id]);
                $this->info("Updated balances for company_code: {$company->external_id}, code: {$payer->code}, code2: {$payer->code2}");
            }
        }
    }
}
