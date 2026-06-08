<?php

namespace Database\Seeders;

use App\Models\TaskStatuses;

use Illuminate\Database\Seeder;

class TasksStatusesSeed extends Seeder
{
    private $statuses = [
        [
            'name' => 'Done',
            'code' => 3,
            'category' => 'done',
            'description' => '',
            'color' => '#00b906',
            'default' => false,
        ],
        [
            'name' => 'Working',
            'code' => 2,
            'category' => 'not done',
            'description' => '',
            'color' => '#ffaa00',
            'default' => true,
        ],
        [
            'name' => 'Stuck',
            'code' => 1,
            'category' => 'not done',
            'description' => '',
            'color' => '#ff3d71',
            'default' => false,
        ],
        [
            'name' => 'Not needed',
            'code' => 4,
            'category' => 'done',
            'description' => '',
            'color' => '#45e28c',
            'default' => false,
        ],
    ];
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        foreach ($this->statuses as $status){
            TaskStatuses::create($status);
        }
    }
}
