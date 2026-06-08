<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkflowLog extends Model
{
    const EVENT_CREATE = 'created';
    const EVENT_DELETED = 'deleted';

    const EVENT_DELETED_BY_TEMPLATE = 'deleted_by_template';
    const EVENT_ARCHIVED = 'archived';
    const EVENT_DONE = 'done';

    const UPDATED_AT = null;

    protected $table = 'workflow_logs';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['created_at',  'workflows_id', 'users_id', 'type', 'balance', 'additional'];

    public function User()
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    public function workflow()
    {
        return $this->belongsTo(Workflow::class, 'workflows_id');
    }
}
