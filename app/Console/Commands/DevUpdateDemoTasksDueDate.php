<?php

namespace App\Console\Commands;

use App\Models\Company;
use App\Models\Resident;
use App\Models\Task;

use Illuminate\Console\Command;
use Carbon\Carbon;

class DevUpdateDemoTasksDueDate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:DemoTasksDueDate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Add 1 day to demo tasks due date';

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
     * @return mixed
     */
    public function handle()
    {
        $company = $this->getCompany();

        $residents = Resident::where('company_id', $company->id)->get();
        $tasks = Task::whereIn('resident_id', $residents->pluck('id'))->where('state', Task::STATE_ACTIVE)->get();
        $tasks->each(function ($task){
//            if (rand(0, 1)) {
//                $newDueDate = Carbon::parse($task->due_date)->addDay(1);
//            } else {
//                $newDueDate = Carbon::now()->subDay(5)->toDateString();
//                Task::find($task->id)->update(['due_date' => $newDueDate]);
//            }
            $newDueDate = Carbon::parse($task->due_date)->addDay(1);
            Task::find($task->id)->update(['due_date' => $newDueDate]);
        });
    }

    private function getCompany()
    {
        return Company::where('name', 'Demo Nursing Home')->get()->first();
    }

}
