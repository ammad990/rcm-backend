<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\Console\Output\ConsoleOutput;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::transaction(function ($consoleOutput) {
            $consoleOutput = new ConsoleOutput;

            //company
            $consoleOutput->writeln('Please, enter company external id:
                Eden Senior Care - external id: 1
                Demo Nursing Home - external id: 12345
                Legacy Healthcare OLD ver 1 - external id: 2
                Doctors of Physical Therapy - external id: 3
                Accolade Healthcare - external id: 4
                Provident Healthcare Management - external id: 5
                Legacy Healthcare OLD ver 2 - external id: 6
                Oasis - external id: 8
                LINK Home Therapy - external id: 9
                Pearl Healthcare (PCC) - external id: 10
                Pearl Healthcare (Klein) - external id: 11
                Hudson Wide Healthcare - external id: 12
                CommuniCare (Sandbox) - external id: 13
                Bedrock Healthcare - external id: 14
                The Springs - external id: 15
                Embassy Manor id: 16
                Paramount Care Centers (PCC): 17
                Paramount Care Centers (Klein): 18
                Axis Healthcare: 19
                Premier (Robert Kolman): 20
                Oasis Nursing Homes (PCC): 21
                Above and Beyond Therapy: 22
                Premier (Host Alliance) (PCC): 23
                Midwest Orthopedic Specialty Hospital PT (MOSH): 24
                Premier (Pen7): 25
                Symphony Network: 26
                Symphony Network (Current): 27
                Independence Healthcare Group: 28
                Ambassador Healthcare: 29
                Azure Healthcare Management (PCC): 30
                Best Care Services: 31
                Azure Healthcare Management (Klein): 32
                Pavilion Healthcare Group: 33
                Liberty Healthcare: 34
                Suncoast: 35
                Legacy Healthcare: 36
                Excelsior Care Group: 37
                Orlando 3: 38
                Tampa 3: 39
                Spring Creek Rehabilitation: 40
                EOM Healthcare Group: 41
                Widows Home of Dayton: 42
                Symphony RCM (Legacy, Momentum): 43
                Symphony RCM (Tower Hill): 44
                Palm Beach Health Partners: 45
            ');
            $companyExternalId = readline();
            $company = Company::query()->firstWhere('external_id', $companyExternalId);
            $countCompany = 0;
            while (!$company && $countCompany < 4) {
                $consoleOutput->writeln('The company with external id `' . $companyExternalId . '` its not a valid company! Try again!');
                $consoleOutput->writeln('Please, enter company external id:');
                $companyExternalId = readline();
                $countCompany++;
                $company = Company::query()->firstWhere('external_id', $companyExternalId);
            }
            if ($countCompany > 3) {
                return;
            }
            //email
            $consoleOutput->writeln('Please, enter user email:');
            $userEmail  = readline();
            $parentUser = User::query()->firstWhere('email', '=', $userEmail);
            //phone
            $consoleOutput->writeln('Please, enter user phone:');
            $userPhone  = readline();
            //password
            $consoleOutput->writeln('Please, enter user password:');
            $userPassword = readline();
            if (!$parentUser) {
                //first name
                $consoleOutput->writeln('Please, enter first name:');
                $firstName = readline();
                //last name
                $consoleOutput->writeln('Please, enter last name:');
                $lastName = readline();
                $parentUser = User::create([
                    'company_id' => null,
                    'first_name' => $firstName,
                    'last_name'  => $lastName,
                    'email'      => $userEmail,
                    'password'   => Hash::make($userPassword),
                    'main_tasks_admin' => true,
                    'workflow_templates_editor' => true,
                    'inbox_bulk_delete' => true,
                    'phone'     => $userPhone ?? null
                ]);
            }
            $newEmail = str_replace('@', '+'.$companyExternalId.'@', $userEmail);
            $user = User::query()->firstWhere('email', $newEmail);
            if($user) {
                $consoleOutput->writeln('This user already exists!!!!');
                return;
            }
            $user = User::create([
                'company_id' => $company->id,
                'first_name' => $parentUser->first_name,
                'last_name'  => $parentUser->last_name,
                'email'      => $newEmail,
                'password'   => Hash::make($userPassword),
                'main_tasks_admin' => true,
                'workflow_templates_editor' => true,
                'inbox_bulk_delete' => true,
                'phone'     => $userPhone ?? null
            ]);
            $adminRole = Role::where('name', 'admin')->get()->first();
            $user->roles()->save($adminRole);
            $this->setUserPermissions($user, $adminRole, $company->id, $user->id);
            $parentUser->child_users()->attach($user->id);
            $consoleOutput->writeln("Your user it's successfully created!");
        });
    }
    public function setUserPermissions($user, $adminRole, $companyId, $updatedBy) {
        $userPermissionService = app('App\ARP\User\Services\UserPermissionService');
        $defaultPermissions = $userPermissionService->getDefaultPermissions();
        $websitePermissions = $userPermissionService->prepareDefaultPermissions($defaultPermissions, $adminRole->id);
        $userPermissionService->createNewUserPermissions($user, $websitePermissions, $companyId, $updatedBy);
    }
}
