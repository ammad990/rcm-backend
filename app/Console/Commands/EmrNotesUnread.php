<?php

namespace App\Console\Commands;

use App\Models\NoteEmr;
use App\Models\Balance;
use App\Models\BalanceBadges;
use Illuminate\Console\Command;

class EmrNotesUnread extends Command
{
    const COMPANYID = 50;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:EmrNotesUnread';

    /**
     * The consoleBalanceBadge command description.
     *
     * @var string
     */
    protected $description = 'This command will unread all notes for legacy';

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
        $results = Balance::query()
            ->select('balance_badges.id as badge_id', 'balance_badges.count_users_watched_notes', 'balances.id', 'notes_emr.id', 'notes_emr.activity_id')
            ->join('notes_emr', 'balances.id', '=', 'notes_emr.balance_id')
            ->join('balance_badges', 'balance_badges.balance_id', '=', 'notes_emr.balance_id')
            ->where('balances.company_id', '=', self::COMPANYID)
            ->whereNotNull('notes_emr.activity_id')
            ->get();
        if($results){
            foreach($results as $result){
                $badge = BalanceBadges::where('id',$result->badge_id)->first();
                if($badge){
                    $badge->update(['count_users_watched_notes'=>null]);
                }
                
            }
            
        }    
    }
}
