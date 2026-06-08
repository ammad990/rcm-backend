<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TaskTemplate extends Model
{
    use SoftDeletes;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'description',
        'order',
        'due_date',
        'due_date_type',
        'rules',
        'workflow_template_id',
        'code',
        'owner_rule_id',
        'editor_id',
        'trigger_rules',
        'required',
    ];

    /**
     * Get the owner rule that belongs to the Task Template.
     */
    public function ownerRule()
    {
        return $this->belongsTo(TaskOwnerRule::class);
    }

    /**
     * Get the tasks for the blog Task Template.
     */
    public function tasks()
    {
        return $this->hasMany(Task::class)->where('state', Task::STATE_ACTIVE);
    }

    /**
     * Get all tasks associated with the TaskTemplate, regardless of their state.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function allTasks()
    {
        return $this->hasMany(Task::class)->orderBy('created_at', 'desc');
    }
    /**
     * Get the number of tasks instances for the Task Template.
     * */
    protected function getTasksInstancesAttribute(): int
    {
        return $this->allTasks->whereIn('state', [1, 2])->count();
    }

    /**
     * Get the change logs for the Task Template.
     */
    public function changeLogs()
    {
        return $this->morphMany(ChangeLog::class, 'eventable')->with('user');
    }
    /**
     * Get the tasks template for the task trigger rules.
     */
    public function getTaskTemplateTriggerRules()
    {
        return $this->hasMany(TaskTriggerTemplateRule::class, 'task_id');
    }
}
