<?php

namespace App\Console\Commands;

use App\Models\AttachFile;
use App\Models\Balance;
use App\Models\BucketDetail;
use App\Models\BucketNotes;
use App\Models\ColorLabelChangeLog;
use App\Models\Task;
use App\Models\WorkflowBucket;

use App\Models\Company;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class BalanceBucketsOffsetCompany extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'offset:BalanceBucketsCompany {company_external_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Make offset for buckets data of balances by company id';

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

    protected $company;

    private $clinicient_ids = [3, 24]; // Clinicient Company External Ids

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
        $this->company = Company::where('external_id', $this->argument('company_external_id'))->with('balances')->first();
        if (!$this->company) {
            $this->info('Company Does not exist');
            return 0;
        }

        $this->reorderBucketNameForClinicientSoftware();
        $this->reorderBucketNameFor24Buckets();
        $this->info("Color Shift Started for {$this->company->name} ({$this->company->external_id})");
        DB::transaction(function () {
            $this->info('offsetBucketWorkflows start');
            $this->offsetBucketWorkflows();
            $this->info('offsetBucketWorkflows end');

            $this->info('offsetBucketNotes start');
            $this->offsetBucketNotes();
            $this->info('offsetBucketNotes end');

            $this->info('offsetBucketDetails start');
            $this->offsetBucketDetails();
            $this->info('offsetBucketDetails end');

            $this->info('offsetBucketColorLogs start');
            $this->offsetBucketColorLogs();
            $this->info('offsetBucketColorLogs end');

            $this->info('offsetBucketAttachment start');
            $this->offsetBucketAttachment();
            $this->info('offsetBucketAttachment end');

            $this->info('offsetBucketTask start');
            $this->offsetBucketTask();
            $this->info('offsetBucketTask end');
        });
        $this->info("Color Shift Completed for {$this->company->name} ({$this->company->external_id})");
    }

    /**
     * @return void
     */
    private function offsetBucketWorkflows()
    {

        foreach (array_reverse($this->bucketNames) as $key => $value) {
            if ($key > 0) {
                WorkflowBucket::where(['bucket_name_current' => $value])
                    ->whereHas('balance', function ($query) {
                        $query->where('company_id', $this->company->id);
                    })
                    ->where(function (Builder $query) {
                        $query->getModel()->timestamps = false;
                    })
                    ->update(['bucket_name_current' => array_reverse($this->bucketNames)[$key - 1]]);
            }
        }
    }

    /**
     * @return void
     */
    private function offsetBucketNotes()
    {
        foreach (array_reverse($this->bucketNames) as $key => $value) {
            if ($key > 0) {
                BucketNotes::withTrashed()->where(['bucket_name_current' => $value])
                    ->where(function (Builder $query) {
                        $query->getModel()->timestamps = false;
                    })->whereHas('balance', function ($query) {
                        $query->where('company_id', $this->company->id);
                    })
                    ->update([
                        'bucket_name_current' => array_reverse($this->bucketNames)[$key - 1],
                        'bucket_date' => $this->findDateFromBucketName(array_reverse($this->bucketNames)[$key - 1])
                    ]);
            }
        }
    }

    private function findDateFromBucketName($bucket_name)
    {
        $date = Carbon::now()->firstOfMonth();
        $subDays = preg_replace('/[^0-9]/', '', $bucket_name) ?: 1;

        return $date->subMonths($subDays / 30);
    }

    /**
     * @return void
     */
    private function offsetBucketDetails()
    {
        foreach (array_reverse($this->bucketNames) as $key => $value) {
            if ($key == 1) {
                $bucketsPenultimate = BucketDetail::where(['bucket_name_current' => $value])
                    ->whereHas('balance', function ($query) {
                        $query->where('company_id', $this->company->id);
                    })
                    ->get();
                $bucketsPenultimate->each(function ($bucketPenultimate) use ($key, $value) {
                    $bucketsLast = BucketDetail::firstWhere([
                        'balance_id' => $bucketPenultimate->balance_id,
                        'bucket_name_current' => array_reverse($this->bucketNames)[$key - 1],
                    ]);
                    if($bucketPenultimate && $bucketsLast){
                        $bucketPenultimate->color = $this->lastBucketOverwrite($value, $bucketPenultimate->color, $bucketsLast->color);
                    }
                    if ($bucketsLast) {
                        $data = [
                            'bucket_name_current' => array_reverse($this->bucketNames)[$key - 1],
                            'color' => $bucketPenultimate->color,
                        ];
                        if (!$bucketPenultimate->count_users_watched_notes && $bucketsLast->count_users_watched_notes) {
                            $data['count_users_watched_notes'] = $bucketsLast->count_users_watched_notes;
                            $data['count_bucket_notes'] = $bucketsLast->count_bucket_notes;
                        } elseif ($bucketPenultimate->count_users_watched_notes && $bucketsLast->count_users_watched_notes) {
                            $data['count_users_watched_notes'] = $bucketPenultimate->count_users_watched_notes;
                            $data['count_bucket_notes'] = $bucketPenultimate->count_bucket_notes += $bucketsLast->count_bucket_notes;
                            foreach ($bucketsLast->count_users_watched_notes as $userId => $item) {
                                if (Arr::has($bucketPenultimate->count_users_watched_notes, $userId)) {
                                    $data['count_users_watched_notes'][$userId]['Bucket Notes']['count'] += $item['Bucket Notes']['count'];
                                    $data['count_users_watched_notes'][$userId]['updated_at'] = Carbon::now()->toDateTimeString();
                                    $data['count_users_watched_notes'][$userId]['Bucket Notes']['updated_at'] =
                                        Carbon::parse($data['count_users_watched_notes'][$userId]['Bucket Notes']['updated_at'])->gte($item['Bucket Notes']['updated_at']) ?
                                            $data['count_users_watched_notes'][$userId]['Bucket Notes']['updated_at'] : $item['Bucket Notes']['updated_at'];
                                } else {
                                    $data['count_users_watched_notes'][$userId] = $item;
                                }
                            }
                        }
                        $bucketPenultimate->update($data);
                        $bucketsLast->delete();
                    } else {
                        $bucketPenultimate->update(['bucket_name_current' => array_reverse($this->bucketNames)[$key - 1]]);
                    }
                });
            } elseif ($key > 1) {
                BucketDetail::where(['bucket_name_current' => $value])
                    ->whereHas('balance', function ($query) {
                        $query->where('company_id', $this->company->id);
                    })
                    ->update(['bucket_name_current' => array_reverse($this->bucketNames)[$key - 1]]);
            }
        }
    }

    private function offsetBucketColorLogs()
    {
        foreach (array_reverse($this->bucketNames) as $key => $bucket_name) {
            if ($key > 0) {
                ColorLabelChangeLog::whereHasMorph('logType', ['App\Models\Balance'], function ($query) {
                    $query->where('company_id', $this->company->id);
                })
                    ->where("additional_data->bucket_name_current", $bucket_name)
                    ->update([
                        'additional_data->bucket_name_current' => array_reverse($this->bucketNames)[$key - 1],
                    ]);
            }
        }
    }

    /**
     * Reorder or RePopulate Bucket Keys for Clinicient Software
     *
     * @return void
     */
    private function reorderBucketNameForClinicientSoftware()
    {
        // If it's Clinicient Software
        if (in_array($this->company->external_id, $this->clinicient_ids)) {
            $this->bucketNames = [
                'current',
                'bucket_30',
                'bucket_60',
                'bucket_90',
                'bucket_120',
                'bucket_150',
                'bucket_360',
            ];
        }
    }

    /**
     * Reorder or RePopulate Bucket Keys for PCC AR Aging 24 Buckets
     *
     * @return void
     */
    private function reorderBucketNameFor24Buckets()
    {
        // If this company has 24 buckets
        if ($this->company->is_24_buckets) {
            $this->bucketNames = [
                'current',
                'bucket_30', # march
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
        }
    }

    private function offsetBucketAttachment()
    {
        foreach (array_reverse($this->bucketNames) as $key => $bucket_name) {
            if ($key > 0) {
                AttachFile::withTrashed()
                    ->where('notable_bucket_current', $bucket_name)
                    ->whereNotNull('notable_date')
                    ->whereNotNull('notable_bucket')
                    ->whereNotNull('notable_bucket_current')
                    ->whereHasMorph('notable', ['App\Models\Balance'],
                        function ($query) {
                            $query->where('company_id', $this->company->id);
                        }
                    )->update([
                        'notable_bucket_current' => array_reverse($this->bucketNames)[$key - 1]
                    ]);
            }
        }

    }

    private function offsetBucketTask()
    {
        foreach (array_reverse($this->bucketNames) as $key => $bucket_name) {
            if ($key > 0) {
                Task::withTrashed()
                    ->where('bucket_name_current', $bucket_name)
                    ->whereNotNull('bucket_name')
                    ->whereNotNull('bucket_name_current')
                    ->where('association', 'App\Models\Balance')
                    ->where('company_id', $this->company->id)
                    ->update([
                        'bucket_name_current' => array_reverse($this->bucketNames)[$key - 1],
                        'association_label' => $this->getTaskAssociation(array_reverse($this->bucketNames)[$key - 1])
                    ]);
            }
        }

    }

    private function lastBucketOverwrite($bucket_name, $noColor, $lastColor){
        if(($bucket_name == "bucket_330" ||  $bucket_name == "bucket_660" )
         && ($noColor === "#ffffff" || $noColor === null)) {
            $noColor = $lastColor;
        }
        return $noColor;
    }
    private function getTaskAssociation($bucket_name) {
        if ($bucket_name === 'current') {
            return 'Bucket Current';
        }
        return collect(explode('_', $bucket_name))
            ->map(fn($word) => ucfirst($word))
            ->implode(' ');
    }
}
