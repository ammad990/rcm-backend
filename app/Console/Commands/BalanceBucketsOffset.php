<?php

namespace App\Console\Commands;

use App\Models\BucketNotes;
use App\Models\BucketDetail;

use App\Models\Company;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\ARP\Company\Services\CompanyService;

class BalanceBucketsOffset extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'offset:BalanceBuckets';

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
        'bucket_300',
        'bucket_330',
        'bucket_360',
    ];

    private $bucketNames24 = [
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
        'bucket_300',
        'bucket_330',
        'bucket_360',
        'bucket_390',
        'bucket_420',
        'bucket_450',
        'bucket_480',
        'bucket_510',
        'bucket_540',
        'bucket_570',
        'bucket_600',
        'bucket_630',
        'bucket_660',
        'bucket_690',
    ];

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Make offset for buckets data of balances each month';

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
        DB::transaction(function () {
            $this->offsetBucketNotes();
            $this->offsetBucketDetails();
        });
    }

    private function offsetBucketNotes()
    {
        $symphonyNetworkCompany = Company::where('external_id', 26)->with('balances')->first();
        $symphonyBalanceIds = $symphonyNetworkCompany->balances->pluck('id')->toArray();

        $bucketNames = $this->bucketNames;
        if (CompanyService::is24BucketCompany($this->company->external_id)) {
            $bucketNames = $this->bucketNames24;
        }

        foreach (array_reverse($bucketNames) as $key => $value){
            if($key > 0){
                BucketNotes::where(['bucket_name_current' => $value])
                    ->where(function (Builder $query) {
                        $query->getModel()->timestamps = false;
                    })
                    ->whereNotIn('balance_id', $symphonyBalanceIds)
                    ->update(['bucket_name_current' => array_reverse($bucketNames)[$key-1]]);
            }
        }
    }

    private function offsetBucketDetails()
    {
        $symphonyNetworkCompany = Company::where('external_id', 26)->with('balances')->first();
        $symphonyBalanceIds = $symphonyNetworkCompany->balances->pluck('id')->toArray();

        $bucketNames = $this->bucketNames;
        if (CompanyService::is24BucketCompany($this->company->external_id)) {
            $bucketNames = $this->bucketNames24;
        }

        foreach (array_reverse($bucketNames) as $key => $value){
            if($key == 0){
                BucketDetail::where(['bucket_name_current' => $value])
                    ->whereNotIn('balance_id', $symphonyBalanceIds)
                    ->update(['color' => null]);
            } elseif($key == 1){
                $bucketsPenultimate = BucketDetail::where(['bucket_name_current' => $value])
                    ->whereNotIn('balance_id', $symphonyBalanceIds)
                    ->get();
                $bucketsPenultimate->each(function ($bucketPenultimate) use ($key, $value){
                    $bucketsLast = BucketDetail::firstWhere([
                        'balance_id' => $bucketPenultimate->balance_id,
                        'bucket_name_current' => array_reverse($bucketNames)[$key-1],
                    ]);
                    if($bucketsLast){
                        $data = [
                            'bucket_name_current' => array_reverse($bucketNames)[$key-1],
                            'color' => $bucketPenultimate->color,
                        ];
                        if(!$bucketPenultimate->count_users_watched_notes && $bucketsLast->count_users_watched_notes){
                            $data['count_users_watched_notes'] = $bucketsLast->count_users_watched_notes;
                            $data['count_bucket_notes'] = $bucketsLast->count_bucket_notes;
                        } elseif($bucketPenultimate->count_users_watched_notes && $bucketsLast->count_users_watched_notes){
                            $data['count_users_watched_notes'] = $bucketPenultimate->count_users_watched_notes;
                            $data['count_bucket_notes'] = $bucketPenultimate->count_bucket_notes += $bucketsLast->count_bucket_notes;
                            foreach ($bucketsLast->count_users_watched_notes as $userId => $item){
                                if(Arr::has($bucketPenultimate->count_users_watched_notes, $userId)){
                                    $data['count_users_watched_notes'][$userId]['Bucket Notes']['count'] +=  $item['Bucket Notes']['count'];
                                    $data['count_users_watched_notes'][$userId]['updated_at'] = Carbon::now()->toDateTimeString();
                                    $data['count_users_watched_notes'][$userId]['Bucket Notes']['updated_at'] =
                                        Carbon::parse($data['count_users_watched_notes'][$userId]['Bucket Notes']['updated_at'])->gte($item['Bucket Notes']['updated_at'] ) ?
                                            $data['count_users_watched_notes'][$userId]['Bucket Notes']['updated_at'] : $item['Bucket Notes']['updated_at'];
                                } else {
                                    $data['count_users_watched_notes'][$userId] = $item;
                                }
                            }
                        }
                        $bucketPenultimate->update($data);
                        $bucketsLast->delete();
                    } else {
                        $bucketPenultimate->update(['bucket_name_current' => array_reverse($bucketNames)[$key-1]]);
                    }
                });
            }
            elseif($key > 1){
                BucketDetail::where(['bucket_name_current' => $value])
                    ->whereNotIn('balance_id', $symphonyBalanceIds)
                    ->update(['bucket_name_current' => array_reverse($bucketNames)[$key-1]]);
            }
        }
    }
}
