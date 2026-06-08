<?php

namespace App\Console\Commands;

use App\Models\Balance;
use App\Models\Company;
use App\Models\NoteEMR;
use App\Models\Resident;
use App\Models\Task;
use App\Models\TaskOwnerRule;
use App\Models\TaskTemplate;
use App\Models\User;
use App\Models\Workflow;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DeleteCompany extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'delete:company';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete company by using external id';

    private $tables = [
        'workflows',
        'residents',
        'facilities',
    ];

    private $additional_tables = [
        'company_role_position',
        'company_position',
        'imports',
        'company_report',
        'workflow_development_rules',
        'workflow_templates',
        'support',
        'settings',
        'task_owner_rules'
    ];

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
        $external_id = $this->ask('Enter company external id:');
        $company = Company::where('external_id', $external_id)->first();
        if ($company) {
            $this->info("You cannot retrieve {$company->name} ($company->external_id) once you remove it");
            if ($this->confirm('Are you sure ?')) {
                $progress = $this->output->createProgressBar(count($this->tables) + 2);
                $progress->setFormat("%message%\n %current%/%max% [%bar%] %percent:3s%%");
                $progress->setMessage('Starting...');
                $progress->setProgress(0);

                Balance::withTrashed()->where('company_id', $company->id)->get()->each(function ($balance) {
                    NoteEMR::where('balance_id', $balance->id)->delete();
                    Task::where('balance_id', $balance->id)->delete();
                });
                $progress->setMessage("Remove NoteEMR");
                $progress->advance();

                Balance::where('company_id', $company->id)->forceDelete();
                $progress->setMessage("Remove Balances");
                $progress->advance();

                Workflow::withTrashed()->where('company_id', $company->id)->get()->each(function ($workflow) {
                    Task::where('workflow_id', $workflow->id)->delete();
                    TaskTemplate::withTrashed()->where('workflow_template_id', $workflow->id)->forceDelete();
                });
                Workflow::withTrashed()->where('company_id')->forceDelete();
                $progress->setMessage("Remove Workflow Task");

                Resident::where('company_id', $company->id)->get()->each(function ($resident) {
                    Task::where('resident_id', $resident->id)->delete();
                    NoteEMR::where('resident_id', $resident->id)->delete();
                });

                TaskOwnerRule::where('company_id', $company->id)->get()->each(function ($taskOwnerRule) {
                    TaskTemplate::withTrashed()->where('owner_rule_id', $taskOwnerRule->id)->forceDelete();
                });


                foreach ($this->tables as $table) {
                    DB::table($table)->where('company_id', $company->id)->delete();
                    $progress->setMessage("Remove {$table}");
                    $progress->advance();
                }
                $progress->finish();
                $this->newLine();
                $this->info("All data associate with company {$company->name} has been removed");
                if ($this->confirm('You want to delete the company as well ?')) {
                    foreach ($this->additional_tables as $table) {
                        DB::table($table)->where('company_id', $company->id)->delete();
                        $progress->setMessage("Remove {$table}");
                        $progress->advance();
                    }
                    User::withTrashed()->where('company_id', $company->id)->update(['company_id' => null]);
                    $company->delete();
                }
            }
        } else {
            $this->error('we could not found any company');
        }

    }
}
