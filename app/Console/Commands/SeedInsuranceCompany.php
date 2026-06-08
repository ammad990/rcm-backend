<?php

namespace App\Console\Commands;

use App\Models\Balance;
use App\Models\Company;
use App\Models\InsuranceCompany;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Console\Helper\ProgressBar;

class SeedInsuranceCompany extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:balance-insurance-company';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command will create insurance company by the balance insurance_co and update the balance table with insurance_company_id column';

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
        $companies = Company::all();
        foreach ($companies as $company) {
            $balances = Balance::where('company_id', $company->id)->get();
            foreach ($balances as $balance) {
                if ($balance->insurance_co) {
                    $balance->timestamps = false;
                    $balance->insurance_company_id = $this->getInsuranceCompanyID($balance->insurance_co, $company);
                    $balance->update();
                    $balance->timestamps = true;
                }
            }
        }
    }

    private function getInsuranceCompanyID(string $insurance_company_name, Company $company)
    {
        $this->info("Insurance Company : {$insurance_company_name} | $company->id");
        if ($insurance_company_name) {
            $insurance_company = InsuranceCompany::where('company_id', $company->id)->where('name', $insurance_company_name)->first();
            if (!$insurance_company) {
                $insurance_company = new InsuranceCompany();
                $insurance_company->name = $insurance_company_name;
                $insurance_company->company_id = $company->id;
                $insurance_company->save();
            }
            $this->info("Insurance Company ID: {$insurance_company->id} | {$company->id}");
            return $insurance_company->id;
        }
        return null;
    }


}
