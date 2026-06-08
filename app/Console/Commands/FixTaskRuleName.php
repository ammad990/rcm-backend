<?php

namespace App\Console\Commands;

use App\Models\CompanyPosition;
use App\Models\Position;
use App\Models\TaskOwnerRule;
use Illuminate\Console\Command;

class FixTaskRuleName extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'trigger:fixTaskRuleName {ruleName}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command will fix Rule Names';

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
     * @return int
     */
    public function handle()
    {
       $ruleName = $this->argument('ruleName');       
       $results = CompanyPosition::select('company_position.id as company_position_id', 'positions.id as position_id', 'company_position.name as company_position_name', 'positions.name as position_name', 'task_owner_rules.name as rules_name')
            ->join('positions', 'company_position.position_id', '=', 'positions.id')
            ->join('task_owner_rules', 'task_owner_rules.owner_id', '=', 'positions.id')
            ->where('company_position.company_id', '=', 50)
            ->where('company_position.name', $ruleName)
            ->get();
        foreach($results as $result){
            $companyPositionName = $result->company_position_name;
            $position = Position::find($result->position_id)->update(['name' => $companyPositionName]);
            $taskOwner = TaskOwnerRule::where('owner_id', $result->position_id)->update(['name' => $companyPositionName]);
        }
    }
}
