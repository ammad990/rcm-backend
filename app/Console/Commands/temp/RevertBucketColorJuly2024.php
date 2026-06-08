<?php

namespace App\Console\Commands\temp;

use App\Models\Balance;
use App\Models\BucketDetail;
use App\Models\ColorLabelChangeLog;
use App\Models\Company;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RevertBucketColorJuly2024 extends Command
{

    private $company_external_ids = [
        36, 46
    ];

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'revert:RevertBucketColorJuly2024 {--all}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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
        $lostColors = DB::table('color_label_change_logs_temp')->get();
        foreach ($lostColors as $lostColor) {
            if ($lostColor->log_type_type == 'App\Models\Balance') {
                $this->info('Finding balance : ' . $lostColor->log_type_id);
                $balance = Balance::find($lostColor->log_type_id);
                if ($balance) {
                    $this->info('found balance \n finding bucket details');
                    $additionalData = json_decode($lostColor->additional_data);
                    $colors = $this->getColorsFromDescription($lostColor->description);
                    $bucketDetails = BucketDetail::where('balance_id', $balance->id)->where('bucket_name', $additionalData->bucket_name)->first();
                    $oldColor = $colors->original_color[1];
                    $newColor = $colors->change_color[1];
                    if ($bucketDetails) {
                        $this->info('found bucket details');
                        $this->info('checking color');
                        if ($newColor != $bucketDetails->color) {
                            $this->info('color not matched creating new color');
                            $bucketDetails->update(['color' => $newColor]);
                            $this->info('making color log');
                            $this->createColorLog($lostColor);
                        } else {
                            $this->error('bucket details color' . $bucketDetails->color);
                            $this->error("Not matched bucket color");
                        }
                    } else {
                        $this->error('bucket details not found, creating a bucket details');
                        $bucketDetails = new BucketDetail();
                        $bucketDetails->balance_id = $balance->id;
                        $bucketDetails->user_id = $lostColor->user_id;
                        $bucketDetails->bucket_name = $additionalData->bucket_name;
                        $bucketDetails->bucket_name_current = $additionalData->bucket_name_current;
                        $bucketDetails->color = $newColor;
                        $bucketDetails->created_at = $lostColor->created_at;
                        $bucketDetails->updated_at = $lostColor->updated_at;
                        $bucketDetails->save();
                        $this->createColorLog($lostColor);
                    }
                }
            } else {
                $this->warn('other log : ');
                print_r($lostColor);
            }
        }


    }

    private function createColorLog($lostColor)
    {
        $colorLog = new ColorLabelChangeLog();
        $colorLog->company_id = $lostColor->company_id;
        $colorLog->log_type_type = $lostColor->log_type_type;
        $colorLog->log_type_id = $lostColor->log_type_id;
        $colorLog->description = $lostColor->description;
        $colorLog->additional_data = $lostColor->additional_data;
        $colorLog->user_id = $lostColor->user_id;
        $colorLog->created_at = $lostColor->created_at;
        $colorLog->updated_at = $lostColor->updated_at;
        $colorLog->save();
    }

    private function getColorsFromDescription(string $description): \stdClass
    {
        $pattern = '/\[.*?\]/';
        $colorArray = Str::of($description)->matchAll($pattern);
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

