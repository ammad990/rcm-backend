<?php

namespace Database\Seeders;

use App\Models\ColorLabel;
use App\Models\Company;
use Illuminate\Database\Seeder;

class ColorLabelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(Company $company)
    {
        if($company){
            $base_colors = ['#e96d81', '#facc15', '#5ec159', '#6aa8e7'];
            $data = collect();
            foreach ($base_colors as $color) {
                $data->push(['hex_color' => $color, 'label' => null, 'company_id' => $company->id]);
            }
            ColorLabel::insert($data->toArray());
        }else{
            error_log('Could not able to seed color label');
        }

    }
}
