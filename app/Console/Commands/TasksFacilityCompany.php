<?php

namespace App\Console\Commands;

use App\ARP\Import\Services\Imports\AbstractImport;
use App\Models\Task;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TasksFacilityCompany extends Command
{

    protected $signature = 'fix:TasksFacilityCompany';

   /**
    * The console command description.
    *
    * @var string
    */
   protected $description = 'This script will update all empty facilities and companies in task table';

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
        $tasks = DB::table('tasks')
            ->join('residents', 'tasks.resident_id', '=', 'residents.id')
            ->whereNull('tasks.facility_id')
            ->whereNotNull('residents.facility_id')
            ->update(['tasks.facility_id' => DB::raw('residents.facility_id')]);
            
            DB::table('tasks')
            ->join('residents', 'tasks.resident_id', '=', 'residents.id')
            ->whereNull('tasks.company_id')
            ->whereNotNull('residents.company_id')
            ->update(['tasks.company_id' => DB::raw('residents.company_id')]);
    }
}