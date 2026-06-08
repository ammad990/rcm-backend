<?php

namespace App\Console\Commands;

use App\Jobs\Notifications\StatisticsJob;
use Illuminate\Console\Command;

class StatisticsNotificationCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send:statistics';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sending notifications with statistics data for users';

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
     * @return int
     */
    public function handle()
    {
        StatisticsJob::dispatch();
    }
}
