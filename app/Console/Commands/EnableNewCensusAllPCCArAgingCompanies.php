<?php
namespace App\Console\Commands;

use App\Models\Company;
use App\Models\Report;
use Illuminate\Console\Command;

class EnableNewCensusAllPCCArAgingCompanies extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'enable:new-census-report-pcc-companies';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Enable new census report for all PCC AR aging companies that have a AR Aging 13 or 24 Bucket Report';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $report = Report::whereCode(Report::DETAILED_CENSUS_NEW_REPORT_CODE)->first();
        if(!$report){
            $this->error("New census detailed report with code " . Report::DETAILED_CENSUS_NEW_REPORT_CODE . " not found");
            return 1;
        }

        $newCensusReport = [
            'report_id' => $report->id,
            'update_interval_m' => 1,
            'update_start_time' => '00:00:01',
            'watch_date' => true,
            'notification' => true
        ];

        $companies = Company::whereDoesntHave('reports', function($query) {
            $query->where('code', Report::DETAILED_CENSUS_NEW_REPORT_CODE);
        })->whereHas('reports', function($query){
            $query->where('code', Report::AR_AGING_24_REPORT_CODE);
            $query->orWhere('code', Report::AR_AGING_REPORT_CODE);
        })->whereIsVisible(1)->get();

        if($companies->isEmpty()){
            $this->info("No companies found with PCC AR Aging 13 or 24 Bucket Report and without new census detailed report");
            return 0;
        }

        $total = 0;
        foreach($companies as $company){
            $this->info("Enabling new census report for {$company->name}");
            $company->reports()->attach(Report::DETAILED_CENSUS_NEW_REPORT_CODE, $newCensusReport);
            $total++;
        }

        $this->info("Enabled new census report for $total companies");
    }
}
