<?php

namespace App\Models;

use App\Casts\Json;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkflowTemplate extends Model
{
    use SoftDeletes;

    const ATTACHED_TO_RESIDENT = 'Resident';
    const ATTACHED_TO_BALANCE = 'Balance';
    const ATTACHED_TO_BUCKET = 'Bucket';
    const ATTACHED_TO_FACILITY = 'Facility';
    const ATTACHED_TO_PAYER = 'Payer';
    const ATTACHED_TO_PAYERTYPE = 'PayerType';
    /*
    * Staff is the Employee
    * We are using this staff in tables and many areas of the code
    * Better to use alias instead of changing all variable, constants
    */
    const ATTACHED_TO_STAFF = 'Employee';
    const ATTACHED_TO_COMPANY = 'Company';
    const STATE_ACTIVE = 1;
    const STATE_NOT_ACTIVE = 0;

    const REQUIRED_WORKFLOW_TEMPLATE_WAITING_FOR_PAYMENT = 25;
    const REQUIRED_WORKFLOW_TEMPLATE_NEEDS_WORKFLOW_CODE = 26;

    const NAME_NEEDS_WORKFLOW = '-- Needs Workflow --';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'attached_to',
        'color',
        'order',
        'code',
        'business_rules',
        'development_rules',
        'creator_id',
        'required',
        'company_id',
        'state',
        'current_trigger',
        'awaiting_implementation',
        'report_id',
        'editor_id',
        'workflow_type',
        'workflow_selection_type',
        'counter'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'business_rules' => Json::class,
        'development_rule_ids' => Json::class,
        'awaiting_implementation' => Json::class,
        'development_rules' => Json::class,
    ];

    /**
     * Get the tasks template for the workflow template.
     */
    public function taskTemplates()
    {
        return $this->hasMany(TaskTemplate::class);
    }

    /**
     * Get the report that owns the Workflow Template.
     */
    public function report()
    {
        return $this->belongsTo(Report::class);
    }

    /**
     * Get the workflows for the blog Workflow Template.
     */
    public function workflows()
    {
        return $this->hasMany(Workflow::class);
    }

    /**
     * Get the change logs for the Workflow Template.
     */
    public function changeLogs()
    {
        return $this->morphMany(ChangeLog::class, 'eventable')->with('user');
    }
    /**
     * Get the workflow Settings for Workflow Template.
     */
    public function workflowSettings()
    {
        return $this->hasOne(WorkflowSettings::class, 'workflow_template_id');
    }
    /**
     * Workflow Template can have multiple clones.
     */
    public function workflowclones()
    {
        return $this->hasMany(WorkflowTemplateClones::class, 'clone_id');
    }
}
