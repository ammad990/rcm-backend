<?php

namespace App\Console\Commands;

use App\Models\Company;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FixResidentAdmitDateDB extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:resident-admit-date-db';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command will fix resident\'s admit date in DB';

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $this->printMsg('Fixing Admit Date AM/PM issue in admit date');
        $this->fixAmPmIssue();
        $this->printMsg(null, 'Admit Date AM/PM issue fixed successfully.');

        return Command::SUCCESS;
    }

    private function fixAmPmIssue()
    {
        $data = DB::table('residents')
                ->where('admit', 'like', '%AM%')
                ->orWhere('admit', 'like', '%PM%')
                ->get();

        if($data->isEmpty() ) {
            $this->warn('No records found with AM/PM in admit date.');
            return;
        }

        $updatedCount = 0;
        foreach ($data as $resident) {
            try {
                $parsedDate = Carbon::parse($resident->admit)->format('Y-m-d H:i:s');
                DB::table('residents')
                    ->where('id', $resident->id)
                    ->update(['admit' => $parsedDate]);

                $updatedCount++;
            } catch (\Exception $e) {
                $this->error('Error updating resident ID ' . $resident->id . ' ('.$resident->admit.'): ' . $e->getMessage());
                continue;
            }
        }
        $this->warn("Total records updated: {$updatedCount}");
    }

    private function printMsg($start = null, $end = null){
        if($start) {
            $this->line('----------------------------------------');
            $this->info($start);
        }

        if($end) {
            $this->info($end);
            $this->line('----------------------------------------');
        }
    }
}
