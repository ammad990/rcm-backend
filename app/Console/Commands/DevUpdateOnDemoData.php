<?php

namespace App\Console\Commands;

use App\Models\Resident;
use App\Models\User;
use App\Models\Facility;

use Illuminate\Console\Command;
use App\Http\Requests;
use Faker\Generator as Faker;

class DevUpdateOnDemoData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:DemoData';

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
     * @return mixed
     */
    public function handle(Faker $faker)
    {
        $this->updateResidents($faker);
        $this->updateUsers($faker);
        $this->updateFacility($faker);
    }

    /**
     * @param $faker
     */
    public function updateResidents($faker)
    {
        $residents = Resident::where('company_id', 1)->get();
        $residents->each(function($resident, $key) use ($faker){
            $resident->update([
                'first_name' => $faker->firstName,
                'last_name' => $faker->lastName,
                'middle_name' => $faker->firstNameMale,
            ]);
        });
    }

    /**
     * @param $faker
     */
    public function updateUsers($faker)
    {
        $users = User::where('company_id', 1)->get();
        $users->each(function($user, $key) use ($faker){
            $firstName = $faker->firstName;
            $lastName = $faker->lastName;
            $user->update([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'phone' => $faker->e164PhoneNumber,
                'email' => strtolower($firstName.'.'.$lastName.'@arproactive.com'),
            ]);
        });
    }

    public function updateFacility($faker)
    {
        $newFacilityNames = [];
        $newFacilityNames[27] = "Alpha Home";
        $newFacilityNames[11] = "Beta Home";
        $newFacilityNames[23] = "Concord Home";
        $newFacilityNames[12] = "Delta Home";
        $newFacilityNames[24] = "Epsilon Home";
        $newFacilityNames[15] = "Frank Home";
        $newFacilityNames[18] = "Grant Home";
        $newFacilityNames[16] = "Highland Home";
        $newFacilityNames[13] = "Igloo Home";
        $newFacilityNames[22] = "Jackson Home";
        $newFacilityNames[10] = "Karl Home";
        $newFacilityNames[3] =  "Light Home";
        $newFacilityNames[26] = "Manor Home";
        $newFacilityNames[25] = "North Home";
        $newFacilityNames[5] =  "Oppus Home";
        $newFacilityNames[19] = "Park Home";
        $newFacilityNames[21] = "Quest Home";
        $newFacilityNames[20] = "Regent Home";

        $facilities = Facility::all();
        $facilities->each(function($facility, $key) use ($newFacilityNames){
            if($newFacilityNames[$facility->code]){
                $facility->update([
                    'name' => $newFacilityNames[$facility->code],
                ]);
            }
        });
    }
}
