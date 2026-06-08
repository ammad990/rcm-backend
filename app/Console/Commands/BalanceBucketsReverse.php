<?php

namespace App\Console\Commands;

use App\Models\BucketDetail;
use App\Models\BucketNotes;
use App\Models\Company;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class BalanceBucketsReverse extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reverse:BalanceBuckets {company : external id company}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    private $bucketNames = [
        'current',
        'bucket_30',
        'bucket_60',
        'bucket_90',
        'bucket_120',
        'bucket_150',
        'bucket_180',
        'bucket_210',
        'bucket_240',
        'bucket_270',
//        'bucket_300',
//        'bucket_330',
//        'bucket_360',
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
    public function handle(): int
    {
        $companyExternalId = $this->argument('company');

        $company = Company::where('external_id', $companyExternalId)->with('balances')->first();
        if (!$company) {
            $this->error('No company found!');
            return 0;
        }
        $balanceIds = $company->balances->pluck('id')->toArray();

        DB::transaction(function () use ($balanceIds) {
            $this->reverseBucketNotes($balanceIds);
            $this->reverseBucketDetails($balanceIds);
        });

        $this->info('The command was successful!');
        return 0;
    }

    /**
     * @param array $balanceIds
     * @return void
     */
    private function reverseBucketNotes(array $balanceIds)
    {
        foreach ($this->bucketNames as $key => $value){
            if($key > 0){
                BucketNotes::where(['bucket_name_current' => $value])
                    ->where(function (Builder $query) {
                        $query->getModel()->timestamps = false;
                    })
                    ->whereIn('balance_id', $balanceIds)
                    ->where('updated_at', '<', Carbon::parse('2022-08-02'))
                    ->update([
                        'bucket_name_current' => $this->bucketNames[$key-1]
                    ]);
            }
        }
    }

    /**
     * @param array $balanceIds
     * @return void
     */
    private function reverseBucketDetails(array $balanceIds)
    {
        foreach ($this->bucketNames as $key => $value){
            if($key > 0){
                BucketDetail::where('bucket_name_current', '=', $value)
                    ->whereIn('balance_id', $balanceIds)
                    ->where('updated_at', '<', Carbon::parse('2022-08-02'))
                    ->update([
                        'bucket_name_current' => $this->bucketNames[$key-1]
                    ]);
            }
        }
    }
}
