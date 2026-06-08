<?php

namespace App\Console\Commands;

use App\ARP\Import\Services\Imports\AbstractImport;
use App\Models\Company;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CleanupDeletedBalanceTasks extends Command
{
    /**
    * The name and signature of the console command.
    *
    * @var string
    */
    protected $signature = 'fix:CleanupDeletedBalanceTasks {company_external_id}';

   /**
    * The console command description.
    *
    * @var string
    */
   protected $description = 'Cleanup Tasks with Deleted Balances';
   private $company;

   /**
    * Create a new command instance.
    *
    * @return void
    */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        AbstractImport::authSystem();
        $this->company = Company::where('external_id', $this->argument('company_external_id'))->first();
        if (!$this->company) {
            $this->info('Company Does not exist');
            return 1;
        }
        try {
            DB::transaction(function (){
                error_log('Cleaning for company '.$this->company->external_id);
                DB::table('tasks as t')
                ->join('balances as b', 't.balance_id', '=', 'b.id')
                ->where('b.total', 0)
                ->where('t.state', 1)
                ->where('b.company_id', $this->company->id)
                ->whereNull('t.deleted_at')
                ->update([
                    't.state' => 0,
                    't.deleted_at' => DB::raw('CURRENT_TIMESTAMP')
                ]);
            });
        } catch (Exception $exception) {
            Log::alert("CleanupDeletedBalanceTasks: ".$exception->getMessage(), ['exception' => $exception]);
        }
    }
}