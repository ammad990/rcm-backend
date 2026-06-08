<?php

namespace App\Console\Commands;

use App\Models\Balance;
use App\Models\Company;
use App\Models\NoteEMR;
use Illuminate\Console\Command;

class RemoveEMRNote extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'delete:emr-note {--force}';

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
     * @return void
     */
    public function handle()
    {
        $company = Company::where('external_id', 36)->first();
        if ($company) {
            $this->warn("It's about to remove all EMR note for the {$company->name} ({$company->external_id}).Once you perform this action, you will loss the data permanently and cannot be recover");
            if (!$this->option('force')) {
                if (!$this->confirm("Delete all EMR note for {$company->name} ({$company->external_id})?")) {
                    $this->info('Your data is save');
                    return;
                }
            }

            $balances = Balance::where('company_id', $company->id)->get();

            $progress = $this->output->createProgressBar($balances->count());
            $progress->setFormat("%message%\n %current%/%max% [%bar%] %percent:3s%%");
            $progress->setMessage('Starting...');
            $progress->setProgress(0);
            $total = 0;

            foreach ($balances as $balance) {
                $balanceId = $balance->id;
                $progress->setMessage("Removing EMR note for balance id : {$balanceId}");
                $note = NoteEMR::query();
                $note->where('resident_id', $balance->resident_id)
                    ->where(function ($notes) use ($balanceId) {
                        !$balanceId ?:
                            $notes->whereNull('balance_id')
                                ->orWhere('balance_id', $balanceId);
                    });
                $balance->update(['count_emr_notes' => 0]);
                $total += $note->count();
                $progress->setMessage("Removing EMR note for balance id : {$balanceId} | Total Delete : {$note->count()}");
                $note->delete();
                $progress->advance();
            }

            $progress->finish();
            $this->newLine();
            $this->info("Progress complete ! {$total} EMR note has been removed.");

        } else {
            $this->info('We could not able to find the company.');
        }


    }
}
