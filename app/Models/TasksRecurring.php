<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TasksRecurring extends Model
{
    use HasFactory;
    protected $table = 'tasks_recurring';

    protected $fillable = [
        'task_id',
        'recur_every',
        'expected_due_date',
        'is_recurring',
        'updated_by',
    ];

    protected $casts = [
        'recur_every' => 'array', // JSON cast to array
        'expected_due_date' => 'date',
    ];

    public function task()
    {
        return $this->belongsTo(Task::class, 'task_id');
    }

    // A recurring entry was last updated by a user
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
