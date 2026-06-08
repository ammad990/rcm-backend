<?php

namespace App\Models;

use App\Casts\Json;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class WorkflowSettings extends Model
{
    const AUTO_TRIGGER = 'automatic-trigger';
    const SCHEDULED_TRIGGER = 'scheduled-trigger';
    const MANUAL_TRIGGER = 'manual-trigger';
    const AR_PROACTIVE_TRIGGER = 'activity-ar-proactive';
    const AR_EMR_TRIGGER = 'activity-emr-software';
    const WORKFLOW_TYPE_MANUAL_STATE = 0;
    const WORKFLOW_TYPE_AUTO__OLD_STATE = 1;
    const WORKFLOW_TYPE_AUTO_STATE = 2;
    const WORKFLOW_TYPE_SCHEDULED_STATE = 3;
    const EST_TIMEZONE = 'America/New_York';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id', 'workflow_type', 'trigger_type', 'attached_to', 'bucket', 'settings', 'rules', 'details', 'report_code', 'workflow_template_id', 'created_at', 'updated_at'
    ];
    /*
    * @params $workflowType
    * @return $workflowState
    */
    public static function getWorkflowTypeStates($type)
    {
        $workflowTypes = [
            self::AUTO_TRIGGER => self::WORKFLOW_TYPE_AUTO_STATE,
            self::SCHEDULED_TRIGGER => self::WORKFLOW_TYPE_SCHEDULED_STATE,
            self::MANUAL_TRIGGER => self::WORKFLOW_TYPE_MANUAL_STATE,
        ];
        if (!array_key_exists($type, $workflowTypes)) {
            return null;
        }
        return $workflowTypes[$type] ?? null;
    }
    /*
    * @params $workflowType
    * @return $workflowState
    */
    public static function getWorkflowTypeDescription($type)
    {
        $workflowTypes = [
            self::AUTO_TRIGGER => 'Automatic Trigger',
            self::SCHEDULED_TRIGGER => 'Schedule Trigger'
        ];
        if (!array_key_exists($type, $workflowTypes)) {
            return null;
        }
        return $workflowTypes[$type] ?? null;
    }
    /**
     * Get the Workflow Template that owns the workflow Setting.
     */
    public function workflowTemplate()
    {
        return $this->belongsTo(WorkflowTemplate::class);
    }
}
