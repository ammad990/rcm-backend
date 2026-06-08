<?php

namespace App\Console\Commands;

use App\Models\Company;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DisableCompanyAndDeleteReports extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'disable:company-and-reports {--external_id=}';

    protected $company = null;

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command will disable the company and delete its reports';

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $companyExternalId = $this->option('external_id');
        if (!$companyExternalId) {
            $this->error('Please provide company external id.');
            return Command::FAILURE;
        }

        $company = Company::firstWhere(['external_id' => $companyExternalId]);
        if (!$company) {
            $this->error('Company with external id `' . $companyExternalId . '` not found.');
            return Command::FAILURE;
        }

        $areYouSure = $this->ask('Are you sure you want to disable company '.$company->name.' ('.$company->external_id.') and its reports? (yes/no)', 'no');

        if (strtolower($areYouSure) !== 'yes') {
            $this->info('Aborting...');
            return Command::FAILURE;
        }

        $this->company = $company;

        $this->disableReports();
        $this->disableCompany();

        return Command::SUCCESS;
    }

    private function disableReports()
    {
        $this->printLine();
        $this->info('Deleting company reports for company: ' . $this->company->name);

        DB::table('company_report')->where('company_id', $this->company->id)->delete();

        $this->info('Company reports deleted successfully.');
        $this->printLine();
    }

    private function disableCompany()
    {
        $this->printLine();
        $this->info('Disabling company: ' . $this->company->name);

        $this->company->is_scraped = false;
        $this->company->is_visible = false;
        $this->company->save();

        $this->info('Company disabled successfully.');
        $this->printLine();
    }

    private function printLine(){
        $this->line('----------------------------------------');
    }
}
