<?php

namespace App\Console\Commands;

use App\Models\Note;

use Illuminate\Console\Command;

class DevSetValueToNotableTypeInNotesTable extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'set:value';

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
    public function handle()
    {
        Note::query()->update(['notable_type' => 'App\Task']);
    }
}
