<?php
namespace App\Console\Commands;

use App\Models\Company;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Redis;

class ClearUserSession extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cache:ClearUserSession {company_external_id}
                            {--runSync=false : Whether the job should be queued}';

    protected $company_external_id;

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear Redis Cache, This will clear all cache from Redis.';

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
        $this->company_external_id = $this->argument('company_external_id');
        $this->clearUserCache();
    }

    public function clearUserCache()
    {
        $company = Company::where('external_id', $this->company_external_id)->first();

        if (! $company) {
            $this->error('Company not found.');
            return;
        }

        $companyUsers = User::where('company_id', $company->id)->pluck('id')->toArray();

        if (empty($companyUsers)) {
            $this->info('No users found for the specified company.');
            return;
        }

        foreach ($companyUsers as $userId) {
            $redisKey = 'user_token:' . $userId;

            if (Redis::exists($redisKey)) {
                $value = Redis::get($redisKey);

                if ($value) {
                    $tokenKey = 'token:' . $value;
                    Redis::del($tokenKey);
                }

                Redis::del($redisKey);
            }

            Redis::del('CACHED_USER_' . $userId);
        }


        Redis::del(
            "BALANCE_FILTERS_PAYERS_$company->id",
            "BALANCE_FILTERS_FACILITIES_$company->id",
            "BALANCE_FILTERS_INSURANCE_$company->id",
            "BALANCE_CACHE_AGGREGATED_$company->id",
            "BALANCE_FILTERS_PAYER_TYPES_$company->id",
            "BALANCE_CACHE_PAGINATED_$company->id",
            "COLOR_LABELS_FOR_COMPANY_$company->id",
            "FACILITIES_FOR_COMPANY_$company->id"
        );

        $this->info('User cache cleared successfully.');
    }
}
