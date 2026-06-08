<?php

namespace App\Console\Commands;

use App\ARP\Bucket\Services\BucketService;
use App\Models\Balance;
use App\Models\BucketDetail;
use App\Models\BucketNotes;
use App\Models\Company;
use Illuminate\Console\Command;

class CreateBucketDetailsIfAbsentForBucketNote extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:CreateBucketDetailsIfAbsentForBucketNote {company_external_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command will generate BucketDetails if Bucket Details is Absent for Bucket Note';

    /**
     * Company external id pass from console
     *
     * @var
     */
    protected $company_external_id;

    /**
     * Company
     *
     * @var
     */
    protected $company;

    protected $total = 0;

    protected $bucketService;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(BucketService $bucketService)
    {
        parent::__construct();
        $this->bucketService = $bucketService;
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

        $this->info("This command will Create Bucket details if not found for bucket note");

        if (!$this->confirm("This will prform for {$this->company->name} ({$this->company->external_id}) ! Are you sure ?")) {
            return;
        }

        $bucketNotes = BucketNotes::whereHas('balance', function ($query) {
            return $query->where('company_id', $this->company->id);
        })->get();


        $this->withProgressBar($bucketNotes, function (BucketNotes $bucketNote) {
            $bucketDetails = BucketDetail::where('bucket_name_current', $bucketNote->bucket_name_current)
                ->where('balance_id', $bucketNote->balance_id)->first();
            if (!$bucketDetails) {
                $this->info("Bucket details not found for ");
                $this->info($bucketNote);
                $this->total += 1;
                $balance = Balance::find($bucketNote->balance_id);
                $balance->bucketDetails()->create([
                    'balance_id' => $bucketNote->balance_id,
                    'user_id' => $bucketNote->user_id,
                    'bucket_name' => $bucketNote->bucket_name,
                    'bucket_name_current' => $bucketNote->bucket_name_current,
                    'bucket_balance' => $bucketNote->bucket_balance,
                    'color' => NULL,
                ]);
            }
        });
        $this->newLine();
        $this->info("Total Bucket Details Created: $this->total");
    }
}
