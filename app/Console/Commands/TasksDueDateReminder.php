<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\Notifications\TasksDueDateJob;

class TasksDueDateReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'remind:TasksDueDate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reminder about Tasks due date';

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
    public function handle()
    {
        TasksDueDateJob::dispatch();
    }
}
