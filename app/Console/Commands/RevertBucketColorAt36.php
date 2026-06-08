<?php

namespace App\Console\Commands;

use App\Models\Balance;
use App\Models\BucketDetail;
use App\Models\ColorLabelChangeLog;
use App\Models\Company;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;

class RevertBucketColorAt36 extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'revert:BucketColorAt36';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Revert bucket color what was removed by the system for Company 36 only';

    protected $company_external_id = 36;

    protected $company;
    protected $systemUser;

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
        $this->company = Company::where('external_id', $this->company_external_id)->firstOrFail();

        $this->info('This command will revert the bucket color if the bucket amount is getter then zero and color was removed by the system');

        if ($this->confirm("Are you sure, you want to apply this in {$this->company->name}")) {
            $this->systemUser = User::where('first_name', 'System')->firstOrFail();

            $colorLabelLogs = ColorLabelChangeLog::where('user_id', $this->systemUser->id)
                ->where('company_id', $this->company->id)->get();

            $colorRevert = 0;

            $this->withProgressBar($colorLabelLogs, function (ColorLabelChangeLog $changeLog) use ($colorRevert) {
                $additional_data = json_decode($changeLog->additional_data);

                $balances = Balance::withTrashed()->where('id', $additional_data->balance_id)->first();

                $balanceDetails = BucketDetail::where('bucket_name_current', $additional_data->bucket_name_current)
                    ->where('balance_id', $additional_data->balance_id)->first();


                if ($balanceDetails) {
                    if (in_array($balanceDetails->color, [null, '#ffffff', '#fff'])) {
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
                        $colorRevert += 1;
                    }
                }

            });

            $this->newLine();
            $this->info("Total System Log " . $colorLabelLogs->count());
            $this->info("Reverted " . $colorRevert);
        }
    }

    private function extractColors(string $bucket_log)
    {
        $str = $bucket_log;
        $response = new \stdClass();
        preg_match_all("/\[.*?\]/s", $str, $matches);
        foreach ($matches[0] as $key => $match) {
            $arr = explode(",", trim($match, "[]"));
            $arr = array_map('trim', $arr);
            if ($key == 0) {
                $response->original_color = $arr;
            }
            if ($key == 1) {
                $response->change_color = $arr;
            }
        }
        return $response;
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
