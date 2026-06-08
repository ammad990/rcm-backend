<?php

namespace App\Console\Commands\temp;

use App\Models\Import;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class BalanceBucketOffsetOct2023 extends Command
{

    private $companies = [
        4, 5, 10, 12, 15, 16, 17, 18, 19, 20,
        21, 22, 23, 25, 27, 28, 29, 30, 32, 33,
        34, 35, 36, 37, 38, 39, 40, 41, 42, 43,
        44, 46, 47, 48
    ];

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'offset:BalanceBucketOffsetOct2023';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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
        $this->info("BalanceBucketOffsetOct2023 Started");
        foreach ($this->companies as $company_external_id) {
            $this->info("$company_external_id color shift started " . now()->toDateTimeString());
            dispatch(function () use ($company_external_id) {
                Artisan::call('offset:BalanceBucketsCompany', ['company_external_id' => $company_external_id]);
            })->onQueue("default")->onConnection('database');
            $this->info("$company_external_id color shift done " . now()->toDateTimeString());
        }
        $this->info("BalanceBucketOffsetOct2023 Complete");
    }
}
