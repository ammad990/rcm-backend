<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Workflow extends Model
{
    use SoftDeletes;

    const WORKFLOW_BUCKET = 'Bucket';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'description', 'color', 'email_sent', 'workflow_template_id', 'resident_id', 'balance_id', 'company_id', 'bucket_id', 'facility_id', 'payer_id', 'payer_type_id', 'staff_id'
    ];

    /**
     * Get the resident that owns the workflow.
     */
    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }

    /**
     * Get the balance that owns the workflow.
     */
    public function balance()
    {
        return $this->belongsTo(Balance::class);
    }

    /**
     * Get the tasks for the workflow.
     */
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function workflow_logs()
    {
        return $this->hasMany(WorkflowLog::class, 'workflows_id');
    }

    /**
     * Get the balance that owns the workflow.
     */
    public function WorkflowBucket()
    {
        return $this->belongsTo(WorkflowBucket::class, 'bucket_id');
    }

    /**
     * Get the Facility that owns the workflow.
     */
    public function facility()
    {
        return $this->belongsTo(Facility::class);
    }

    /**
     * Get the Payer that owns the workflow.
     */
    public function payer()
    {
        return $this->belongsTo(Payer::class);
    }

    /**
     * Get the Payer Type that owns the workflow.
     */
    public function payerType()
    {
        return $this->belongsTo(PayerType::class);
    }

    /**
     * Get the Staff that owns the workflow.
     */
    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    /**
     * Get the tasks template for the task trigger rules.
     */
    public function getTaskTemplateTriggerRules()
    {
        return $this->hasMany(TaskTriggerTemplateRule::class, 'workflow_id');
    }

    public function template()
    {
        return $this->belongsTo(WorkflowTemplate::class, 'workflow_template_id');
    }

    public static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (auth()->check()) {
                $model->user_id = auth()->id();
            }
        });
    }
}
