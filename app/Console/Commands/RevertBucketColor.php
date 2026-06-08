<?php

namespace App\Console\Commands;

use App\ARP\ColorLabelLog\ColorLabelLogService;
use App\Models\Balance;
use App\Models\BucketDetail;
use App\Models\ColorLabelChangeLog;
use App\Models\Company;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class RevertBucketColor extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'revert:BucketColor {company_external_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Revert bucket color what was removed by the system but the bucket balance is not zero or less then zero';

    /**
     * @var
     */
    protected $company_external_id;

    /**
     * @var
     */
    protected $company;

    /**
     * @var
     */
    protected $systemUser;

    protected $colorLabelLogService;

    private $colorRevert = 0;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(ColorLabelLogService $colorLabelLogService)
    {
        parent::__construct();
        $this->colorLabelLogService = $colorLabelLogService;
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

        $this->info('This command will revert the bucket color if the bucket amount is getter then zero and color was removed by the system');
        if ($this->confirm("Are you sure, you want to apply this in {$this->company->name}")) {
            $this->systemUser = User::where('first_name', 'System')->firstOrFail();

            // Retrieve color label logs what was change by the system user
            $colorLabelLogs = ColorLabelChangeLog::where('user_id', $this->systemUser->id)
                ->where('company_id', $this->company->id)->get();


            $this->withProgressBar($colorLabelLogs, function (ColorLabelChangeLog $changeLog) {
                $additional_data = json_decode($changeLog->additional_data);
                $balances = Balance::withTrashed()->where('id', $additional_data->balance_id)->first();

                // If balance is getter then zero we need to check if the color was change
                if ($balances->{$additional_data->bucket_name_current} > 0) {
                    $balanceDetails = BucketDetail::where('bucket_name_current', $additional_data->bucket_name_current)
                        ->where('balance_id', $additional_data->balance_id)->first();

                    // if it has balance details, we will update the color only
                    if ($balanceDetails) {
                        if (in_array($balanceDetails->color, [null, '#ffffff', '#fff']) && $additional_data->bucket_balance > 0) {
                            $originalColor = $this->extractColors($changeLog->description)->original_color;
                            $balanceDetails->color = trim($originalColor[1], "'");
                            $this->info("Color : {$originalColor[1]}");
                            $balanceDetails->save();
                            $balances->colorLogs()->create([
                                'company_id' => $balances->company_id,
                                'description' => "Bucket color changed from ['No Color','#ffffff'] to [{$originalColor[0]}, {$originalColor[1]}]",
                                'additional_data' => json_encode($this->getAdditionalData($balanceDetails)),
                                'user_id' => $this->systemUser->id
                            ]);
                            $this->colorRevert += 1;
                        }
                    } else { // If it dot not have bucket details we will create bucket details and then create a color log
                        // Create a balance Details
                        // Create Color Log
                        $this->info("Balance Details is absent for {$balances->id} | {$balances->deleted_at} | {$balances->bucket_name_current} | {$balances->bucket_amount}");
                    }
                }

//                $this->info($balances);
            });
            $this->newLine();
            $this->info("Total System Log " . $colorLabelLogs->count());
            $this->info("Reverted " . $this->colorRevert);
        }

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

    private function getPreviousColor(string $bucket_log)
    {
        return substr($bucket_log, strpos($bucket_log, "#"), 7);
    }

    private function getAdditionalData(BucketDetail $bucketDetail)
    {
        $date = Carbon::now()->firstOfMonth();
        $subDays = preg_replace('/[^0-9]/', '', $bucketDetail->bucket_name_current) ?: 1;
        $data = [
            'bucket_date' => $date->subMonths($subDays / 30)
        ];
        return array_merge($data, $bucketDetail->only(['bucket_balance', 'bucket_name', 'bucket_name_current', 'balance_id', 'color']));
    }
}
