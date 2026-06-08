<?php

namespace App\Console\Commands;

use App\ARP\Import\Services\Imports\AbstractImport;
use App\Models\Company;
use App\Models\Facility;
use App\Models\Task;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OneTimeTasks extends Command
{
    const COMPANY_EXTERNAL_ID    = 36;//Legacy Healthcare (id: 36)

    /**
    * The name and signature of the console command.
    *
    * @var string
    */
    protected $signature = 'clean:OneTimeTasks';

   /**
    * The console command description.
    *
    * @var string
    */
   protected $description = 'This script will clean one time tasks with no workflows';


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
        $company  = Company::query()->where('external_id', '=', self::COMPANY_EXTERNAL_ID)->first();
        if (!$company) {
            return;
        }
        $onetimetasks = DB::table('residents AS r')
		    ->select('t.id', 'r.resident_id', 't.name', 't.state', 't.status')
		    ->join('tasks AS t', 'r.id', '=', 't.resident_id')
		    ->whereNull('t.workflow_id')
		    ->where('r.company_id', $company->id)
		    ->whereIn('r.resident_id', Facility::LEGACY_CODES)
			->whereIn('t.status',[3,4])->get();
			foreach($onetimetasks as $onetime){
				$task = Task::where('id', $onetime->id)->first();
				error_log('Task ID = '.$onetime->id);
				$task->update(['state'=>0]);
			}
    }
}