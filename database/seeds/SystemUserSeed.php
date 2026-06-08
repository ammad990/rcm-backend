<?php

namespace Database\Seeders;

use App\Models\User;

use Illuminate\Database\Seeder;

class SystemUserSeed extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create([
            'first_name' => 'System',
            'last_name' => '',
            'password' => '',
            'remember_token' => '',
        ]);
    }
}
