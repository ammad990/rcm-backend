<?php

namespace App\Console\Commands;

use App\Models\BucketDetail;
use App\Models\ColorLabel;
use App\Models\ColorLabelOrder;
use App\Models\Company;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SeedColorToCompany extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'seed:color';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed Colors For Color Label';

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
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('color_labels')->truncate();
        DB::table('color_label_orders')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        $data = collect();
        $buckets = BucketDetail::whereNotNull('color')->whereHas('balance')->get();

        $company_ids = collect();
        foreach ($buckets->groupBy('balance.company_id') as $item) {
            foreach ($item as $bucket) {
                $exist = $data->where('hex_color', $bucket->color)->where('company_id', $bucket->balance->company_id);
                if ($exist->count() == 0) {
                    if ($bucket->color != '#ffffff') {
                        $data->push(['hex_color' => $bucket->color, 'label' => null, 'company_id' => $bucket->balance->company_id]);
                        $this->info("Bucket {$bucket->id} | {$bucket->balance_id} | {$bucket->color} | Company ID: {$bucket->balance->company_id}");
                        $company_ids->push(['company_id' => $bucket->balance->company_id]);
                    }

                }
            }
        }

        $company = Company::all();
        foreach ($company as $com) {
            $base_colors = ['#e96d81', '#facc15', '#5ec159', '#6aa8e7'];
            foreach ($base_colors as $color){
                $exist = $data->where('hex_color', $color)->where('company_id', $com->id);
                if ($exist->count() == 0) {
                    $data->push(['hex_color' => $color, 'label' => null, 'company_id' => $com->id]);
                    $this->info("{$color} | Company ID: {$com->id}");
                }
            }
        }

        ColorLabel::insert($data->toArray());

        $this->info($data->count());
    }
}
