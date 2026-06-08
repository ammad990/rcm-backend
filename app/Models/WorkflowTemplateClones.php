<?php

namespace App\Models;

use App\Casts\Json;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkflowTemplateClones extends Model
{
    protected $table = 'workflow_template_clone_map';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'template_id',
        'clone_id',
        'created_at',
        'updated_at',
    ];
    /**
     * Get the Workflow Template that owns the workflow Clone.
     */
    public function workflowTemplate()
    {
        return $this->belongsTo(WorkflowTemplate::class, 'clone_id');
    }
}
