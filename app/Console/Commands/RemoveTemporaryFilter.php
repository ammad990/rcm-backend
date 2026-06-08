<?php

namespace App\Console\Commands;

use App\Models\Filter;
use Carbon\Carbon;
use Illuminate\Console\Command;

class RemoveTemporaryFilter extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'remove:temporary-filter';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'It will remove temporary filter if the temporary filter is older then a year';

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
        $currentDate = Carbon::now();
        $oneYearAgo = $currentDate->subYear();
        Filter::where('availability', 'temporary')
            ->where('created_at', '<', $oneYearAgo)
            ->delete();
    }
}
