<?php

namespace App\Console\Commands;
use App\Models\Company;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CompanySettings extends Command
{
    protected $signature = 'update:NewCompanySettings {create_user?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update old company name in companies for Accolade Healthcare';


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
     * @return void
     */
    public function handle()
    {
        $newUser = $this->argument('create_user');
        $company  = Company::query()->where('external_id', '=', 4)->first();
        if (!$company) {
            return;
        }
        $company->name = $company->name . ' Old';
        $company->save();
        if($newUser) {
            $latestUser = DB::table('users')->orderBy('id', 'desc')->first();
            DB::table('user_user')->insert([
            'child_user_id' => $latestUser->id,
            'parent_user_id' => 1891,
            'created_at' => now(),
            'updated_at' => now(),
            ]);
        }
    }
}
