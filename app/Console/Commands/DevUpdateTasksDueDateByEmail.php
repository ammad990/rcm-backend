<?php

namespace App\Console\Commands;

use App\Models\User;

use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DevUpdateTasksDueDateByEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:TasksDueDate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Increase Due Date for tasks by tasks owners email';

    /**
     * @var array
     */
    protected $data = [
//        [
//            'email' => 'amanda.kleinschmit@arproactive.com',
//            'days' => 6,
//        ],
//        [
//            'email' => 'audrey.cabrera@arproactive.com',
//            'days' => 6,
//        ],
//        [
//            'email' => 'carol.nichols@arproactive.com',
//            'days' => 6,
//        ],
//        [
//            'email' => 'cheryl.depetro@arproactive.com',
//            'days' => 6,
//        ],
//        [
//            'email' => 'elizabeth.miller@arproactive.com',
//            'days' => 6,
//        ],
//        [
//            'email' => 'emily.schweitzer@arproactive.com',
//            'days' => 6,
//        ],
//        [
//            'email' => 'kaitlyn.blanchette@arproactive.com',
//            'days' => 6,
//        ],
//        [
//            'email' => 'lisa.sorenson@arproactive.com',
//            'days' => 6,
//        ],
//        [
//            'email' => 'lisa.whitburn@arproactive.com',
//            'days' => 6,
//        ],
//        [
//            'email' => 'sara.kettlewell@arproactive.com',
//            'days' => 6,
//        ],
//        [
//            'email' => 'teresa.bierman@arproactive.com',
//            'days' => 6,
//        ],
    ];

    /**
     * Create a new command instance.
     *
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
        DB::transaction(function () {
            foreach ($this->data as $value) {
                $user = User::firstWhere('email', $value['email']);
                if ($user) {
                    $user->ownerTasks->map(function ($task) use ($value) {
                        $oldDueDate = new Carbon($task->due_date);
                        $task->update(['due_date' => $oldDueDate->addDays($value['days'])->toDateString()]);
                    });
                }
            }
        });
    }
}
