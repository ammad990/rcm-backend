<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class StagingPostDeployHookCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'staging:post-deploy-hook';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command runs after deployment to staging server for testing purposes.';

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        // Check if the current environment is staging
        // If its not, do not run the command
        // This is to prevent running this command in production or any other environment
        // as it is only meant for staging for testing purposes

        $currentEnv = env('CURRENT_HOST_ENV');

        // Checking in case of env is empty or set to for e.g. 'prod'
        if (!$currentEnv || str_contains($currentEnv, 'prod')) {
            $this->error('This command is not allowed to run in the production environment.');
            return Command::FAILURE;
        }

        if ($currentEnv === 'staging') {
            // Create automation users for testing purposes
            $this->createAutomationUsers();

            //!Here you can add any other commands you want to run after staging deployment
            $this->info('Staging post-deploy hook completed successfully.');
            return Command::SUCCESS;
        }

        $this->info('Function ended without running any command.');
        return Command::SUCCESS;
    }

    /**
     * Write the start of command.
     *
     * @return array
     */
    private function writeStartingCommand($string)
    {
        $this->info($string);
        $this->info('------------------------------');
        $this->info('');
    }

    /**
     * Create automation users for testing purposes.
     *
     * @return void
     */
    private function createAutomationUsers()
    {
        $this->writeStartingCommand('Creating automation users...');

        $command = 'create:automation-user';
        $firstName = 'Automation';
        $lastName = 'User';
        $password = 'Test1234';

        $this->info('Creating automation user for Legacy 36...');
        Artisan::call($command, [
            '--company' => 36,
            '--first_name' => $firstName,
            '--last_name' => $lastName,
            '--email' => 'automation_legacy@arproactive.com',
            '--password' => $password
        ]);
        $this->comment(Artisan::output());

        $this->info('Creating automation user for Goldwater 58...');
        Artisan::call($command, [
            '--company' => 58,
            '--first_name' => $firstName,
            '--last_name' => $lastName,
            '--email' => 'automation_goldwater@arproactive.com',
            '--password' => $password
        ]);
        $this->comment(Artisan::output());

        $this->info('Creating automation user for Arcadia 59...');
        Artisan::call($command, [
            '--company' => 59,
            '--first_name' => $firstName,
            '--last_name' => $lastName,
            '--email' => 'automation_arcadia@arproactive.com',
            '--password' => $password
        ]);
        $this->comment(Artisan::output());
    }
}
