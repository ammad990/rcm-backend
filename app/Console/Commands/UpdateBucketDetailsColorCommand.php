<?php

namespace App\Console\Commands;

use App\Models\BucketDetail;
use Illuminate\Console\Command;

class UpdateBucketDetailsColorCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:bucket-details-color';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Set color to null where bucket_balance is less than 0';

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
        $bucketDetails = BucketDetail::has('balance')->whereNotNull('color')->get();

        $bucketDetails->each(function ($bucketDetail) {
            $balance = $bucketDetail->balance;

            if ($balance->{$bucketDetail->bucket_name_current} <= 0) {
                $bucketDetail->update(['color' => null]);
            }
        });
    }
}
