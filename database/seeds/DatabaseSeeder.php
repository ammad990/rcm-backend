<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
//         $this->call(UsersTableSeeder::class);
//         $this->call(RoleSeeder::class);
//         $this->call(PositionSeeder::class);
//         $this->call(CompanyRolePositionSeeder::class);
//         $this->call(SystemUserSeed::class);
//         $this->call(EmailTemplatesSeed::class);
//         $this->call(TasksStatusesSeed::class);
//         $this->call(WorkflowDevelopmentRulesSeed::class);
//         $this->call(CompanySeeder::class);
           $this->call(WorkflowReportsSeed::class);
           $this->call(UserPermissionsSeeder::class);
    }
}
