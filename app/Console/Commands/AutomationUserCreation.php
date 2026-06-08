<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Company;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\Console\Output\ConsoleOutput;

class AutomationUserCreation extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create:automation-user {--company=} {--first_name=} {--last_name=} {--email=} {--password=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create user for automation testing with admin role';

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $companyExternalId = $this->option('company');
        $firstName = $this->option('first_name');
        $lastName = $this->option('last_name');
        $email = $this->option('email');
        $password = $this->option('password');
        if($companyExternalId && $firstName && $lastName && $email && $password){
            $company = Company::firstWhere(['external_id' => $companyExternalId]);
            if (!$company) {
                $this->output->writeln('Company not found!!!!');
                return;
            }
            $this->createUser($company->id, $firstName, $lastName, $email, $password);
            return;
        }

        $consoleOutput = new ConsoleOutput();
        $companies = Company::orderBy('external_id', 'ASC')->get(['external_id', 'name', 'id']);
        foreach ($companies as $company) {
            $consoleOutput->writeln($company->name . ': ' . $company->external_id);
        }

        $consoleOutput->writeln(' ');
        $consoleOutput->writeln('Please, enter company external id:');
        $companyExternalId = readline();

        $company = Company::firstWhere(['external_id' => $companyExternalId]);
        if (!$company) {
            $consoleOutput->writeln('Company not found!!!!');
            return;
        }

        $consoleOutput->writeln('Please, enter user first name (default: Automation):');
        $firstName = readline() ?: 'Automation';

        $consoleOutput->writeln('Please, enter user last name (default: User):');
        $lastName = readline() ?: 'User';

        $consoleOutput->writeln('Please, enter user email:');
        $email = readline();
        if($email == null || empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)){
            $consoleOutput->writeln('Valid Email is required!!!!');
            return;
        }

        $consoleOutput->writeln('Please, enter user password:');
        $password = readline();
        if($password == null || empty($email)){
            $consoleOutput->writeln('Password is required!!!!');
            return;
        }

        $this->createUser($company->id, $firstName, $lastName, $email, $password);
    }

    private function createUser($companyId, $firstName, $lastName, $userEmail, $userPassword)
    {
        $consoleOutput = $this->output;
        $parentUser = User::firstWhere('email', "workflowsadmin@arproactive.com");
        if(!$parentUser) {
            $consoleOutput->writeln('Parent user not found!!!!');
            return;
        }

        $user = User::withTrashed()->firstWhere('email', $userEmail);
        if($user) {
            if($user->trashed()){
                $user->forceDelete();
                $consoleOutput->writeln('This user was soft deleted but now we have force deleted it and now re adding it!!!!');
            }else{
                $consoleOutput->writeln('This user already exists!!!!');
                return;
            }
        }
        $user = User::create([
            'company_id' => $companyId,
            'first_name' => $firstName,
            'last_name'  => $lastName,
            'email'      => $userEmail,
            'password'   => Hash::make($userPassword),
            'main_tasks_admin' => true,
            'workflow_templates_editor' => true,
            'inbox_bulk_delete' => true,
            'phone'     => null
        ]);
        $adminRole = Role::where('name', 'admin')->get()->first();
        $user->roles()->save($adminRole);
        $parentUser->child_users()->attach($user->id);
        $consoleOutput->writeln('User created successfully!!!!');
    }
}
