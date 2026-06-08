<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPermission extends Model
{
    const FACILITY_TO_ALL = 'facility_to_all';
    const FACILITY_TO_USER = 'facility_to_user';
    const EDIT_COLOR_LABEL = 'edit_color_label';
    const EDIT_ALL_TASKS = 'edit_all_task';
    const EDIT_CREATED_USER_TASKS = 'edit_assigned_created_task';
    const DELETE_ALL_TASKS = 'delete_all_task';
    const DELETE_CREATED_USER_TASKS = 'delete_assigned_created_task';
    const TRIGGER_WORKFLOW = 'trigger_workflow';
    const DELETE_ALL_WORKFLOWS = 'delete_all_workflows';
    const DELETE_CREATED_USER_WORKFLOWS = 'delete_assigned_created_workflows';
    const MAIN_TASK_OWNER = 'task_owner_unassigned_template';
    const WORKFLOW_TEMPLATE_EDITOR = 'add_edit_delete_template';
    const ADD_EDIT_CREATED_USER = 'add_edit_delete_user';

    protected $table = 'user_permissions';
    protected $fillable = [
        'user_id',
        'company_id',
        'website_permissions',
        'created_at',
        'updated_at',
        'updated_by',
    ];

    protected $casts = [
        'website_permissions' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public static function getFacilityKeys() {
        return [self::FACILITY_TO_ALL, self::FACILITY_TO_USER];
    }

    public static function getColorLabelKeys() {
        return [self::EDIT_COLOR_LABEL];
    }

    public static function getEditTaskLabelKeys() {
        return [self::EDIT_ALL_TASKS, self::EDIT_CREATED_USER_TASKS];
    }

    public static function getDeleteTaskLabelKeys() {
        return [self::DELETE_ALL_TASKS, self::DELETE_CREATED_USER_TASKS];
    }

    public static function getWorkflowTriggerLabelKeys() {
        return [self::TRIGGER_WORKFLOW];
    }

    public static function getWorkflowDeleteLabelKeys() {
        return [self::DELETE_ALL_WORKFLOWS, self:: DELETE_CREATED_USER_WORKFLOWS];
    }

    public static function getWorkflowTemplateEditorKeys() {
        return [self::WORKFLOW_TEMPLATE_EDITOR];
    }

    public static function getUserEditorKeys() {
        return [self::ADD_EDIT_CREATED_USER];
    }
}
