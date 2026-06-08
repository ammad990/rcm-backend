<?php

namespace App\Console\Commands\temp;

use App\Models\BucketDetail;
use App\Models\BucketNotes;
use App\Models\ColorLabelChangeLog;
use App\Models\Company;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class RevertBucketColorJan2025 extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'revert:RevertBucketColorJan2025 {company_external_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    protected $company;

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

        $this->company = Company::where('external_id', $this->argument('company_external_id'))->first();

        if ($this->company) {
            $confirm = $this->confirm("Are you sure you want to revert the color for {$this->company->name} ({$this->company->external_id})?");
            if (!$confirm) {
                $this->info("Aborting");
                return;
            }
        }

//        $this->revertRecentBucketColor();
//        $this->revertRecentBucketNote();

        $colorLogs = ColorLabelChangeLog::where('company_id', $this->company->id)
            ->whereBetween('created_at', ['2025-02-01', '2025-02-06'])
            ->where('user_id', 87)
            ->orderBy('created_at', 'desc')
            ->get();

        $colorUpdate = collect([]);

        $colorLogs->each(function ($log) use (&$colorUpdate) {
            $originalColor = $this->extractColors($log->description)->original_color;
            $additionalData = json_decode($log->additional_data);
            $bucketDetails = BucketDetail::where('balance_id', $log->log_type_id)->where('bucket_name_current', $additionalData->bucket_name_current)->first();
            if ($bucketDetails) {
                if ($bucketDetails->color == null) {
                    if ($bucketDetails->balance->{$additionalData->bucket_name_current} > 0) {
                        $this->info("balance {$bucketDetails->balance_id} ({$bucketDetails->bucket_balance}) | resident: {$bucketDetails->balance?->resident->resident_id} bucket: {$additionalData->bucket_name_current}");
                        $bucketDetails->update(['color' => $originalColor[1], 'balance' => $bucketDetails->balance->{$additionalData->bucket_name_current}]);
                        $log->delete();
                        $colorUpdate->push([
                            'balance_id' => $bucketDetails->balance_id,
                            'resident_id' => $bucketDetails->balance?->resident->resident_id,
                            'bucket_name' => $additionalData->bucket_name_current,
                            'color' => $originalColor[1],
                            'bucket_balance' => $bucketDetails->bucket_balance,
                        ]);
                    } else {
                        $this->warn("Balance {$bucketDetails->balance_id} is empty and color is null, skipping");
                    }

                } else {
                    $this->warn("Color is not empty, keeping the original color resident: {$bucketDetails->balance?->resident->resident_id} bucket: {$additionalData->bucket_name_current}");
                }
            } else {
                $this->warn("Bucket details not found, log id: {$log->id} | balance id: {$log->log_type_id} | bucket: {$additionalData->bucket_name_current}");
            }
        });

        $this->table(['balance_id', 'resident_id', 'bucket_name', 'color', 'bucket_balance'], $colorUpdate->toArray());
        $this->info("Total: {$colorUpdate->count()}");
        $this->info("Total color change log: {$colorLogs->count()}");


    }

    private function revertRecentBucketColor()
    {
        ColorLabelChangeLog::where('company_id', $this->company->id)
            ->whereBetween('created_at', ['2025-02-03', '2025-02-06'])
            ->where('user_id', '!=', 87)
            ->orderBy('created_at', 'desc')
            ->lazyById()
            ->each(function ($colorLog) {
                $additionalData = json_decode($colorLog->additional_data);
                if ($additionalData->bucket_name != $additionalData->bucket_name_current) {
                    $additionalData->bucket_name_current = $additionalData->bucket_name;
                    $colorLog->additional_data = json_encode($additionalData);
                    $colorLog->save();
                }
            });

        BucketDetail::whereHas('balance', function ($query) {
            $query->where('company_id', $this->company->id);
        })->whereBetween('created_at', ['2025-02-03', '2025-02-06'])->where('user_id', '!=', 87)->lazyById()->each(function ($detail) {
            if ($detail->bucket_name != $detail->bucket_name_current) {
                $detail->bucket_name_current = $detail->bucket_name;
                $detail->save();
            }
        });

    }

    private function revertRecentBucketNote()
    {
        BucketNotes::whereHas('balance', function ($query) {
            $query->where('company_id', $this->company->id);
        })->whereBetween('created_at', ['2025-02-03', '2025-02-06'])->where('user_id', '!=', 87)->lazyById()->each(function ($note) {
            if ($note->bucket_name != $note->bucket_name_current) {
                $note->bucket_name_current = $note->bucket_name;
                $note->save();
            }
        });
    }

    private function extractColors(string $bucket_log)
    {
        $pattern = '/\[.*?\]/';
        $colorArray = Str::of($bucket_log)->matchAll($pattern);
        $response = new \stdClass();
        foreach ($colorArray as $key => $item) {
            $jsonItem = json_decode(Str::replace("'", "\"", $item), true);
            if ($key == 0) {
                $response->original_color = $jsonItem;
            } else {
                $response->change_color = $jsonItem;
            }
        }
        return $response;
    }
}
