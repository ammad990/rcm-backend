<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class UpdateParentsRelationshipCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:parents-relationship';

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
     * @return int
     */
    public function handle()
    {
        $parentUsers = User::whereNull('company_id')
            ->has('facilities')
            ->get();

        $parentUsers->each(function ($parentUser) {
            $childUsers = $parentUser->child_users()->has('facilities')->get();

            if ($childUsers->count() > 0) {
                $parentUser->facilities()->detach();
            }
        });

    }
}
