<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

class CreateAutomationUsersInUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(str_contains(env('CURRENT_HOST_ENV'), 'prod')){
            return;
        }

        $command = 'create:automation-user';
        $firstName = 'Automation';
        $lastName = 'User';
        $password = 'Test1234';

        Artisan::call($command, [
            '--company' => 58,
            '--first_name' => $firstName,
            '--last_name' => $lastName,
            '--email' => 'automation_goldwater@arproactive.com',
            '--password' => $password
        ]);

        Artisan::call($command, [
            '--company' => 59,
            '--first_name' => $firstName,
            '--last_name' => $lastName,
            '--email' => 'automation_arcadia@arproactive.com',
            '--password' => $password
        ]);

        Artisan::call($command, [
            '--company' => 36,
            '--first_name' => $firstName,
            '--last_name' => $lastName,
            '--email' => 'automation_legacy@arproactive.com',
            '--password' => $password
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
}
