<?php

namespace App\Console\Commands;

use App\Models\BucketDetail;
use App\Models\BucketNotes;
use App\Models\Company;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Auth;
use App\ARP\Company\Services\CompanyService;

class UpdateBucketDetailsCurrentBucketName extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:UpdateBucketDetailsCurrentBucketName {company_external_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update bucket details bucket_name_current by bucket_name and created_at';

    /**
     * @var
     */
    protected $company_external_id;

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

    public function getCompanyId()
    {
        $company = Company::where('id', Auth::user()->company_id)->first();
        $companyId = $company->external_id;

        return $companyId;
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

        $this->info("This command will BucketDetail -> bucket_name_current column by created_at and bucket_name");
        if ($this->confirm("The bucket details will be updated for '{$this->company->name} {$this->company->external_id}'")) {
            $currentDateTime = Carbon::now()->firstOfMonth();
            $bucketDetails = BucketDetail::whereHas('balance', function ($query) {
                return $query->where('company_id', $this->company->id);
            })->get();

            $this->withProgressBar($bucketDetails, function (BucketDetail $bucketDetail) use ($currentDateTime) {
                $bucketName = str_replace('bucket_', '', $bucketDetail->bucket_name);
                $createdAt = new Carbon($bucketDetail->created_at);
                $interval = $createdAt->firstOfMonth()->diffInMonths($currentDateTime);

                if ($bucketName == 'current') {
                    $bucketName = 0;
                }
                if (CompanyService::is24BucketCompany($this->company_external_id)) {
                    if ($bucketName < 690) {
                        $expected_bucket = ($bucketName + ($interval * 30));
                        $expected_name_current = $expected_bucket > 690 ? 'bucket_690' : 'bucket_' . $expected_bucket;
                        $this->info("Bucket Name : " . $bucketDetail->bucket_name);
                        $this->info("Bucket Created At : " . $bucketDetail->created_at);
                        $this->info("Bucket Name Current : " . $bucketDetail->bucket_name_current);
                        $this->info("Expected Bucket Name : " . $expected_name_current);

                        if ($bucketDetail->bucket_name_current != $expected_name_current) {
                            $bucketDetail->timestamps = false;
                            $bucketDetail->update([
                                'bucket_name_current' => $expected_name_current,
                            ]);
                        }
                    }
                } else {
                    if ($bucketName < 360) {
                        $expected_bucket = ($bucketName + ($interval * 30));
                        $expected_name_current = $expected_bucket > 360 ? 'bucket_360' : 'bucket_' . $expected_bucket;
                        $this->info("Bucket Name : " . $bucketDetail->bucket_name);
                        $this->info("Bucket Created At : " . $bucketDetail->created_at);
                        $this->info("Bucket Name Current : " . $bucketDetail->bucket_name_current);
                        $this->info("Expected Bucket Name : " . $expected_name_current);

                        if ($bucketDetail->bucket_name_current != $expected_name_current) {
                            $bucketDetail->timestamps = false;
                            $bucketDetail->update([
                                'bucket_name_current' => $expected_name_current,
                            ]);
                        }
                    }
                }
            });
        }
    }
}
