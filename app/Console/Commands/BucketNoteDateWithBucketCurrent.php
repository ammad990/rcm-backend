<?php

namespace App\Console\Commands;


use App\Models\AttachFile;
use App\Models\Balance;
use App\Models\BucketDetail;
use App\Models\BucketNotes;
use App\Models\ColorLabelChangeLog;
use App\Models\Company;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use App\ARP\Company\Services\CompanyService;

class BucketNoteDateWithBucketCurrent extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:BucketNoteDateWithBucketCurrent {company_external_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Bucket note bucket_name_current reposition by the bucket_name and created_at date. it is also change the bucket color in the correct bucket';

    /**
     * @var
     */
    protected $company_external_id;

    protected $company;

    protected $last_bucket = 'bucket_360';
    protected $last_bucket_number = 360;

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
        $this->company_external_id = $this->argument('company_external_id');

        $this->company = Company::where('external_id', $this->company_external_id)->firstOrFail();
        $this->last_bucket = CompanyService::is24BucketCompany($this->company_external_id) ? 'bucket_690' : 'bucket_360';
        $this->last_bucket_number = CompanyService::is24BucketCompany($this->company_external_id) ? 690 : 360;

        $this->info("This command will update Bucket Note bucket_name_current column by bucket_name and created_at");

        if (!$this->confirm("The Bucket Note bucket_name_current will be updated for '{$this->company->name} {$this->company->external_id}'")) {
            return;
        }

       $this->info('started fixBucketColorLog');
       $this->fixBucketColorLog();
       $this->info('end fixBucketColorLog');

       $this->info('started fixBucketNote');
       $this->fixBucketNote();
       $this->info('end fixBucketNote');

       $this->info('started fixNoteCount');
       $this->fixNoteCount();
       $this->info('end fixNoteCount');

       $this->info('started fixBucketDetailsColor');
       $this->fixBucketDetailsColor();
       $this->info('end fixBucketDetailsColor');

        $this->info('started fixBucketAttachment');
        $this->fixBucketAttachment();
        $this->info('end fixBucketAttachment');

    }

    private function fixBucketNote()
    {
        $currentDateTime = Carbon::now()->firstOfMonth();
        $notes = BucketNotes::withTrashed()->whereNotNull('bucket_date')->whereHas('balance', function ($query) {
            return $query->where('company_id', $this->company->id);
        })->get();
        $fixNotes = collect();
        foreach ($notes as $note) {
            $bucketName = str_replace('bucket_', '', $note->bucket_name);
            $createdAt = new Carbon($note->created_at);
            $interval = $createdAt->firstOfMonth()->diffInMonths($currentDateTime);

            if ($bucketName == 'current') {
                $bucketName = 0;
            }

            if ($bucketName < $this->last_bucket_number) {
                $expected_bucket = ($bucketName + ($interval * 30));
                $expected_name_current = $expected_bucket > $this->last_bucket_number ? $this->last_bucket : 'bucket_' . $expected_bucket;
//                $this->info("last : {$this->last_bucket}");
//                $this->info("expected : {$expected_name_current}");
//                $this->info("{$note->id} |{$note->bucket_name} | {$note->bucket_name_current} | {$expected_name_current}");

                if ($expected_bucket <= $this->last_bucket_number && $note->bucket_name_current != $expected_name_current) {
                    if (str_replace('bucket_', '', $expected_name_current) > str_replace('bucket_', '', $note->bucket_name_current)) {
                        $fixNotes->push([$note->id, $note->bucket_name, $note->created_at, $note->bucket_name_current, $expected_name_current, $note->deleted_at, $note->balance->resident->resident_id]);
                        $note->timestamps = false;
                        $bucket_date = $this->findDateFromBucketName($expected_name_current);
                        $note->update([
                            'bucket_name_current' => $expected_name_current,
                            'bucket_date' => $bucket_date
                        ]);
                    }

                } else {
                    if (str_replace('bucket_', '', $expected_name_current) > str_replace('bucket_', '', $note->bucket_name_current)) {
                        $fixNotes->push([$note->id, $note->bucket_name, $note->created_at, $note->bucket_name_current, $expected_name_current, $note->deleted_at, $note->balance->resident->resident_id]);
                        $note->timestamps = false;
                        $bucket_date = $this->findDateFromBucketName('bucket_' . $expected_bucket);
                        $note->update([
                            'bucket_name_current' => $expected_name_current,
                            'bucket_date' => $bucket_date
                        ]);
                    }
                }
            }
        }
        $this->table(['id', 'bucket_name', 'bucket_created_at', 'bucket_name_current', 'expected_bucket_name', 'deleted_at', 'resident_id'], $fixNotes->toArray());
        $this->info("Total : {$fixNotes->count()}");
    }

    private function fixBucketColorLog()
    {
        $color_logs = ColorLabelChangeLog::where('company_id', $this->company->id)->get();
        $currentDateTime = Carbon::now()->firstOfMonth();
        $fixedLog = collect();
        foreach ($color_logs as $color_log) {
            $additionalData = json_decode($color_log->additional_data);
            $bucketDate = new Carbon($additionalData->bucket_date);
            if ($additionalData->bucket_name_current != $this->last_bucket) {
                $expectedBucketCurrent = $currentDateTime->diffInMonths($bucketDate) * 30;
                $expectedBucketCurrent = min($expectedBucketCurrent, $this->last_bucket_number);
                if ($additionalData->bucket_name_current == 'current') {
                    $additionalData->bucket_name_current = 'bucket_0';
                }
                if ('bucket_' . $expectedBucketCurrent != $additionalData->bucket_name_current) {
                    $fixedLog->push([$color_log->id, $bucketDate, $color_log->created_at, $additionalData->bucket_name, $additionalData->bucket_name_current, $expectedBucketCurrent]);

                    $additionalData->bucket_name_current = 'bucket_' . $expectedBucketCurrent;
                    $color_log->timestamps = false;
                    $color_log->additional_data = json_encode($additionalData);
                    $color_log->save();
                }
            }

        }
        $this->table(['color_log_id', 'bucket_date', 'created_at', 'bucket_name', 'bucket_name_current', 'expected_bucket_date'], $fixedLog->toArray());
        $this->info("Total: {$fixedLog->count()}");
    }

    private function findDateFromBucketName($bucket_name)
    {
        $date = Carbon::now()->firstOfMonth();
        $subDays = preg_replace('/[^0-9]/', '', $bucket_name) ?: 1;

        return $date->subMonths($subDays / 30);
    }

    private function fixNoteCount()
    {
        BucketNotes::withTrashed()->whereNotNull('bucket_date')->whereHas('balance', function ($query) {
            return $query->where('company_id', $this->company->id);
        })->chunk(1000, function ($items) {
            foreach ($items as $item) {
                $bucketDetails = BucketDetail::where('balance_id', $item->balance_id)->where('bucket_name_current', $item->bucket_name_current)->first();
                if (!$bucketDetails) {
                    BucketDetail::create([
                        'balance_id' => $item->balance_id,
                        'bucket_name' => $item->bucket_name,
                        'bucket_name_current' => $item->bucket_name_current,
                        'bucket_balance' => $item->bucket_balance,
                        'user_id' => 87
                    ]);
                }
            }
        });

        $bucketDetails = BucketDetail::whereHas('balance', function ($query) {
            return $query->where('company_id', $this->company->id);
        })->get();
        foreach ($bucketDetails as $bucketDetail) {
            $note_count = BucketNotes::where([
                ['balance_id', '=', $bucketDetail->balance_id],
                ['bucket_name_current', '=', $bucketDetail->bucket_name_current],
                ['deleted_at', '=', null],
            ])->count();
            $bucketDetail->count_bucket_notes = $note_count;
            $bucketDetail->timestamps = false;
            $bucketDetail->save();
        }

    }

    private function fixBucketDetailsColor()
    {
        $total = 0;
        $systemUser = User::where('first_name', 'System')->first();
        BucketDetail::where(function ($query) {
            $query->whereNull('color')->orWhere('color', '#ffffff');
        })->whereHas('balance', function ($query) {
            return $query->where('company_id', $this->company->id);
        })->chunk(1000, function ($items) use (&$total, $systemUser) {
            $total += count($items);
            $this->info('chnk');
            foreach ($items as $item) {

                $colorLog = ColorLabelChangeLog::where('log_type_id', $item->balance_id)
                    ->whereJsonContains('additional_data->bucket_name_current', $item->bucket_name_current)
                    ->orderByDesc('created_at')->first();

                if ($colorLog && count($colorLog->color_array) == 2) {
                    $colorIndex = $colorLog->user_id === $systemUser->id ? 0 : 1;
                    $this->table(['color', 'bucket_details_id', 'balance_id'], [
                        [$colorLog->color_array[$colorIndex]['color'], $item->id, $item->balance_id]
                    ]);
                    $item->timestamps = false;
                    $item->color = $colorLog->color_array[$colorIndex]['color'];
                    $item->save();
                    if ($colorLog->user_id === $systemUser->id) {
                        $colorLog->delete();
                    }
                }
            }

        });

        $this->info("Total : {$total}");
    }

    private function fixBucketAttachment()
    {
        $fixAttachment = collect();
        $currentDateTime = Carbon::now()->firstOfMonth();
        AttachFile::withTrashed()
            ->whereNotNull('notable_date')
            ->whereNotNull('notable_bucket')
            ->whereHasMorph('notable', ['App\Models\Balance'],
                function ($query) {
                    $query->withTrashed()->where('company_id', $this->company->id);
                }
            )
            ->chunk(500, function ($attachFiles) use (&$fixAttachment, $currentDateTime) {
                foreach ($attachFiles as $attachFile) {
                    $bucketDate = Carbon::parse($attachFile->notable_date);
                    $expectedBucket = $currentDateTime->diffInMonths($bucketDate) * 30;
                    $expectedBucket = min($expectedBucket, $this->last_bucket_number);
                    $notableBucketCurrent = $attachFile->notable_bucket_current;

                    $this->info("$expectedBucket");

                    if ($notableBucketCurrent == 'current') {
                        $notableBucketCurrent = 'bucket_0';
                    }

                    if ($expectedBucket < $this->last_bucket_number && $notableBucketCurrent != 'bucket_' . $expectedBucket) {
                        $fixAttachment->push([$currentDateTime->format('M y'), $bucketDate->format('M y'), $attachFile->notable_bucket, $notableBucketCurrent, $expectedBucket]);
                        $attachFile->timestamps = false;
                        $attachFile->notable_date = $this->findDateFromBucketName('bucket_' . $expectedBucket);
                        $attachFile->notable_bucket_current = 'bucket_' . $expectedBucket;
                        $attachFile->save();
                    } else {
                        $attachFile->timestamps = false;
                        $attachFile->notable_date = $this->findDateFromBucketName('bucket_' . $expectedBucket);
                        $attachFile->notable_bucket_current = $this->last_bucket;
                        $attachFile->save();
                    }
                }
            });

        $this->info("Total : {$fixAttachment->count()}");
    }
}
