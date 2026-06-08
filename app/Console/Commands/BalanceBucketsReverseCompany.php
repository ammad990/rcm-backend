<?php

namespace App\Console\Commands;


use App\Models\AttachFile;
use App\Models\BucketDetail;
use App\Models\BucketNotes;
use App\Models\ColorLabelChangeLog;
use App\Models\Company;
use App\Models\WorkflowBucket;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class BalanceBucketsReverseCompany extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'revert:BalanceBucketsReverseCompany {company_external_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command will shift the bucket note and bucket color to previous bucket. This command needs to be execute manually';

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
    private $buckets_24_ids = [36, 48]; // Companies that have 24 buckets in PCC AR Aging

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
     * @return void|int
     */
    public function handle()
    {
        $this->company = Company::where('external_id', $this->argument('company_external_id'))->with('balances')->first();
        if (!$this->company) {
            $this->info('Company Does not exist');
            return 0;
        }

        if ($this->company) {
            $this->info("This command will shift the bucket note and color to previous bucket to {$this->company->name} ({$this->company->external_id})");
            if (!$this->confirm('Do you want to continue ?')) {
                return 0;
            }
        }

        $this->reorderBucketNameForClinicientSoftware();
        $this->reorderBucketNameFor24Buckets();
        DB::transaction(function () {
            $this->revertBucketWorkflows();
            $this->revertBucketNotes();
            $this->revertBucketDetails();
            $this->revertBucketColorLogs();
            $this->revertBucketAttachment();
        });

    }

    private function revertBucketWorkflows()
    {
        foreach ($this->bucketNames as $key => $value) {
            if ($key > 0) {
                WorkflowBucket::where(['bucket_name_current' => $value])
                    ->whereHas('balance.company', function ($query) {
                        $query->where('company_id', $this->company->id);
                    })
                    ->where(function (Builder $query) {
                        $query->getModel()->timestamps = false;
                    })
                    ->update(['bucket_name_current' => $this->bucketNames[$key - 1]]);
            }
        }
    }

    private function revertBucketNotes()
    {
        foreach ($this->bucketNames as $key => $value) {
            if ($key > 0) {
                BucketNotes::withTrashed()->where(['bucket_name_current' => $value])
                    ->where(function (Builder $query) {
                        $query->getModel()->timestamps = false;
                    })
                    ->whereHas('balance.company', function ($query) {
                        $query->where('company_id', $this->company->id);
                    })
                    ->update([
                        'bucket_name_current' => $this->bucketNames[$key - 1],
                        'bucket_date' => $this->findDateFromBucketName($this->bucketNames[$key - 1])
                    ]);
            }
        }
    }

    private function revertBucketDetails()
    {
        foreach ($this->bucketNames as $key => $value) {
            if ($key > 0) {
                BucketDetail::where(['bucket_name_current' => $value])
                    ->where(function (Builder $query) {
                        $query->getModel()->timestamps = false;
                    })
                    ->whereHas('balance.company', function ($query) {
                        $query->where('company_id', $this->company->id);
                    })->update([
                        'bucket_name_current' => $this->bucketNames[$key - 1],
                    ]);
            }
        }
    }

    private function revertBucketColorLogs()
    {

        foreach ($this->bucketNames as $key => $bucket_name) {
            if ($key > 0) {
                ColorLabelChangeLog::whereHasMorph('logType', ['App\Models\Balance'], function ($query) {
                    $query->where('company_id', $this->company->id);
                })
                    ->where("additional_data->bucket_name_current", $bucket_name)
                    ->update([
                        'additional_data->bucket_name_current' => $this->bucketNames[$key - 1],
                    ]);
                ColorLabelChangeLog::whereHasMorph('logType', ['App\Models\Balance'], function ($query) {
                    $query->where('company_id', $this->company->id);
                })
                    ->where("additional_data->bucket_name_current", $bucket_name)
                    ->update([
                        'additional_data->bucket_date' => $this->findDateFromBucketName($this->bucketNames[$key - 1])->toDateString()
                    ]);
            }
        }
    }

    private function revertBucketAttachment()
    {
        $attachFiles = AttachFile::withTrashed()
            ->whereNotNull('notable_date')
            ->whereNotNull('notable_bucket')
            ->whereNotNull('notable_bucket_current')
            ->whereHasMorph('notable', ['App\Models\Balance'],
                function ($query) {
                    $query->where('company_id', $this->company->id);
                }
            )->get();
        foreach ($attachFiles as $attachFile) {
            // Get the current bucket name index
            $currentBucketIndex = array_search($attachFile->notable_bucket_current, $this->bucketNames);

            // Calculate the index of the next bucket
            if ($currentBucketIndex > 0) {
                $nextBucketIndex = ($currentBucketIndex - 1) % count($this->bucketNames);
                $attachFile->notable_bucket_current = $this->bucketNames[$nextBucketIndex];
                $attachFile->notable_date = $this->findDateFromBucketName($this->bucketNames[$nextBucketIndex]);
                $attachFile->save();
            }
        }
    }

    /**
     * @param $bucket_name
     * @return Carbon
     */
    private function findDateFromBucketName($bucket_name)
    {
        $date = Carbon::now()->firstOfMonth();
        $subDays = preg_replace('/[^0-9]/', '', $bucket_name) ?: 1;

        return $date->subMonths($subDays / 30);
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
    private
    function reorderBucketNameFor24Buckets()
    {
        // If this company has 24 buckets
        if (in_array($this->company->external_id, $this->buckets_24_ids)) {
            $this->bucketNames = [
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
        }
    }
}

