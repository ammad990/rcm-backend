<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Auth;
use Illuminate\Database\Eloquent\SoftDeletes;

class TaskTriggerTemplateRule extends Model
{
    use SoftDeletes;
    const TRIGGER_COLOR = '#ffaa00';
    const TRIGGER_STATUS_NAME = 'Working';
    const TRIGGER_DAYS = 1;
    const TRIGGER_TASK_ITEM = 1;
    const TRIGGER_DEFAULT_TYPE = 'default';
    const TRIGGER_DAYS_TYPE = 'days';
    const TRIGGER_STATUS_TYPE = 'status';
    const TRIGGER_TYPE_SELECTED = 1;
    const TRIGGER_STATUS = 2;
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'task_trigger_template_rule';
    protected $dates = ['deleted_at'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [ 'task_id', 'workflow_id', 'date_trigger', 'detail', 'task_details', 'trigger_rules', 'created_at', 'updated_at', 'deleted_at'];

    /**
     * Get the task template relationed.
     */
    public function tasksTemplate()
    {
        return $this->belongsTo(TaskTemplate::class, 'task_id');
    }
    /**
     * Get the task template relationed.
     */
    public function workflows()
    {
        return $this->belongsTo(Workflow::class, 'workflow_id');
    }
}