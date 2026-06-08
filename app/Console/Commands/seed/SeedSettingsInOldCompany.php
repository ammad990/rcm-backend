<?php

namespace App\Console\Commands\seed;

use App\Models\Company;
use App\Models\Setting;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;

class SeedSettingsInOldCompany extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'seed:setting {company?} {--all}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command will add four newly created settings (related with bucket not count and color label)';

    private $settings;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
        $this->settings = collect([
            [
                'category_name' => 'ar-aging-note-counter',
                'name' => 'when a Bucket is paid ($0.00) or has a credit balance (less than $0.00)',
                'detail' => '<p style="font-size: 18px;">
                <b>when a Bucket is paid</b> ($0.00) <b>or has a credit balance</b> (less than $0.00)
            </p>',
                'state' => false,
                'code' => 6
            ],
            [
                'category_name' => 'ar-aging-note-counter',
                'name' => 'when a Bucket is paid ($0.00) but not when it has a credit balance (less then $0.00)',
                'detail' => '<p style="font-size: 18px;">
                <b>when a Bucket is paid</b> ($0.00) but <b>not</b> when it has a credit balance (less than $0.00)
            </p>',
                'state' => false,
                'code' => 7
            ],
            [
                'category_name' => 'ar-aging-bucket-color',
                'name' => 'when a Bucket is paid ($0.00) or has a credit balance less',
                'detail' => '<p style="font-size: 18px;">
                <b>when a Bucket is paid</b> ($0.00) <b>or has a credit balance</b> (less than $0.00)
            </p>',
                'state' => true,
                'code' => 8
            ],
            [
                'category_name' => 'ar-aging-bucket-color',
                'name' => 'when a Bucket is paid ($0.00) but not when it has a credit balance (less then $0.00)',
                'detail' => '<p style="font-size: 18px;">
                <b>when a Bucket is paid</b> ($0.00) <b>but</b> not when it has a credit balance (less then $0.00)
            </p>',
                'state' => false,
                'code' => 9
            ]
        ]);
    }

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        $company_external_id = $this->argument('company');
        $all = $this->option('all');

        if ($all) {
            $this->info('This command will execute for all company');
            if ($this->confirm('Are you sure ?')) {
                foreach (Company::all() as $company) {
                    $this->updateSettings($company);
                }
            }
            $this->info('all');
        } elseif ($company_external_id) {
            $company = Company::where('external_id', $company_external_id)->firstOrFail();
            $this->info("This command will execute for {$company->name} ({$company->external_id})");
            $this->updateSettings($company);
        }
    }

    private function updateSettings(Company $company)
    {
        foreach ($this->settings as $setting) {
            $existingRecord = Setting::where('company_id', $company->id)->where('code', $setting['code'])->first();

            if (!$existingRecord) {
                $nSetting = array_merge($setting, [
                    'company_id' => $company->id,
                ]);
                Setting::create($nSetting);
            }
        }
        $this->info('Done for company ' . $company->name);
    }
}
