<?php

namespace App\ARP\User\Services;

use App\Models\User;
use App\Models\UserPermission;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Helpers\ARPCache;
use Illuminate\Support\Facades\Auth;

class UserPermissionService
{
    public function __construct()
    {
    }

    /**
     * Seed default website permissions for roles per company.
     *
     * Each permission entry includes:
     * - id: Unique numeric identifier for the permission record.
     * - Module Name: Modules (e.g., "Dashboard", "Users").
     * - Title (e.g., "Delete", "Edit").
     * - key: Unique string used to identify the permission in logic/routing (e.g., "Tasks.edit").
     * - Label: Display name for use in UI, such as checkboxes or dropdowns (e.g., "Edit all tasks").
     * - Tooltip: Short help text shown in the UI to describe the permission's purpose.
     * - Position: Placement group in the UI, typically used for layout (e.g., "left", "right").
     * - Group key: Logical grouping key to allow unique checkboxes checked
     */
    public function getDefaultPermissions() {
        return [
            [
                'id' => 1,
                'module' => 'Facilities',
                'title' => '',
                'key' => 'facility_to_all',
                'label' => 'Access to all',
                'tooltip' => $this->getTooltipHtml('facility_to_all'),
                'position' => 'left',
                'group_key' => 'facility_access',
                'allow' => 0
            ],
            [
                'id' => 2,
                'module' => 'Facilities',
                'title' => '',
                'key' => 'facility_to_user',
                'label' => 'Access only those assigned to the user',
                'tooltip' => $this->getTooltipHtml('facility_to_user'),
                'position' => 'right',
                'group_key' => 'facility_access',
                'allow' => 0
            ],
            [
                'id' => 3,
                'module' => 'AR Aging',
                'title' => '',
                'key' => 'edit_color_label',
                'label' => 'Edit color label palette',
                'tooltip' => $this->getTooltipHtml('edit_color_label'),
                'position' => 'left',
                'group_key' => '',
                'allow' => 0
            ],
            [
                'id' => 4,
                'module' => 'Tasks',
                'title' => '',
                'key' => 'edit_all_task',
                'label' => 'Edit all tasks',
                'tooltip' => $this->getTooltipHtml('edit_all_task'),
                'position' => 'left',
                'group_key' => 'task_edit_access',
                'allow' => 0
            ],
            [
                'id' => 5,
                'module' => 'Tasks',
                'title' => '',
                'key' => 'edit_assigned_created_task',
                'label' => 'Edit only tasks assigned or created by this user',
                'tooltip' => $this->getTooltipHtml('edit_assigned_created_task'),
                'position' => 'right',
                'group_key' => 'task_edit_access',
                'allow' => 0
            ],
            [
                'id' => 6,
                'module' => 'Tasks',
                'title' => 'Delete',
                'key' => 'delete_all_task',
                'label' => 'Delete all tasks',
                'tooltip' => $this->getTooltipHtml('delete_all_task'),
                'position' => 'left',
                'group_key' => 'task_delete_access',
                'allow' => 0
            ],
            [
                'id' => 7,
                'module' => 'Tasks',
                'title' => '',
                'key' => 'delete_assigned_created_task',
                'label' => 'Delete only tasks assigned or created by this user',
                'tooltip' => $this->getTooltipHtml('delete_assigned_created_task'),
                'position' => 'right',
                'group_key' => 'task_delete_access',
                'allow' => 0
            ],
            [
                'id' => 8,
                'module' => 'Workflows',
                'title' => '',
                'key' => 'trigger_workflow',
                'label' => 'Trigger workflows',
                'tooltip' => $this->getTooltipHtml('trigger_workflow'),
                'position' => 'left',
                'group_key' => '',
                'allow' => 0
            ],
            [
                'id' => 9,
                'module' => 'Workflows',
                'title' => 'Delete',
                'key' => 'delete_all_workflows',
                'label' => 'Delete all workflows',
                'tooltip' => $this->getTooltipHtml('delete_all_workflows'),
                'position' => 'left',
                'group_key' => 'workflow_delete_access',
                'allow' => 0
            ],
            [
                'id' => 10,
                'module' => 'Workflows',
                'title' => '',
                'key' => 'delete_assigned_created_workflows',
                'label' => 'Delete only workflows created by this user',
                'tooltip' => $this->getTooltipHtml('delete_assigned_created_workflows'),
                'position' => 'right',
                'group_key' => 'workflow_delete_access',
                'allow' => 0
            ],
            [
                'id' => 11,
                'module' => 'Workflow Templates',
                'title' => '',
                'key' => 'add_edit_delete_template',
                'label' => 'Add, edit, delete',
                'tooltip' => $this->getTooltipHtml('add_edit_delete_template'),
                'position' => 'left',
                'group_key' => '',
                'allow' => 0
            ],
            [
                'id' => 12,
                'module' => 'Workflow Templates',
                'title' => '',
                'key' => 'task_owner_unassigned_template',
                'label' => 'Task owner for unassigned Tasks',
                'tooltip' => $this->getTooltipHtml('task_owner_unassigned_template'),
                'position' => 'right',
                'group_key' => '',
                'allow' => 0
            ],
            [
                'id' => 13,
                'module' => 'Users',
                'title' => '',
                'key' => 'add_edit_delete_user',
                'label' => 'Add, edit, delete',
                'tooltip' => $this->getTooltipHtml('add_edit_delete_user'),
                'position' => 'left',
                'group_key' => 'user_manage_access',
                'allow' => 0
            ],
            [
                'id' => 14,
                'module' => '@ Mentions',
                'title' => '',
                'key' => 'access_all_mention',
                'label' => 'Can see all @ mentions between all users',
                'tooltip' => $this->getTooltipHtml('access_all_mention'),
                'position' => 'left',
                'group_key' => '',
                'allow' => 0
            ],
        ];
    }
    /**
     * Prepare Tooltips to show against each permission names
     *
     * @param key
     * @return HTML Tooltips
     */
    public function getTooltipHtml(string $key): string
    {
        $tooltips = [
            'facility_to_all' => <<<HTML
                <p><b>If this box is checked then</b></p>
                <ul>
                    <li><span>This user can access all Facilities.</span></li>
                </ul>
                HTML,

            'facility_to_user' => <<<HTML
                <p><b>If this box is checked then</b></p><ul><li><span>this user can only access Facilities for which they \n have a Company Position assigned below.</span></li></ul>
                HTML,

                'edit_color_label' => <<<HTML
                    <p><b>If this box is checked then</b></p>
                    <ul>
                        <li>
                          <span>This user will be able to edit the palette of color labels on the AR Aging page.</span>
                        </li>
                        <li>
                          <span>The palette of color labels are set for your whole company. So any changes will be company-wide.</span>
                        </li>
                    </ul>
                    <p><b>If this box is unchecked then</b></p>
                    <ul>
                        <li>
                          <span>They will not be able to edit the palette of color labels.</span>
                        </li>
                        <li>
                          <span>This user will still be able to see and apply color labels on the AR Aging page.</span>
                        </li>
                        <li>
                          <span>They will also be able to re-order the appearance of color labels in their selector (this is a personal setting).</span>
                        </li>
                    </ul>
                    HTML,

        'edit_all_task' => <<<HTML
            <p><b>If this box is checked then</b></p>
            <ul>
               <li>
                  <span>This user will be able to edit the Status, Assignee, Due Date and Task detail of all tasks, regardless of who created the task, or to whom it is currently assigned.</span>
               </li>
            </ul>
            <p><b>If this box is unchecked then</b></p>
            <ul>
               <li>
                  <span>This user will not be able to edit any tasks.</span>
               </li>
            </ul>
            HTML,

        'edit_assigned_created_task' => <<<HTML
            <p><b>If this box is checked then</b></p>
            <ul>
               <li>
                  <span>This user will be able to edit the Status, Assignee, Due Date and Task detail of tasks assigned to them or created by them.</span>
               </li>
            </ul>
            <p><b>If this box is unchecked then</b></p>
            <ul>
               <li>
                  <span>This user will not be able to edit any tasks.</span>
               </li>
            </ul>
            HTML,
        'delete_all_task' => <<<HTML
            <p><b>If this box is checked then</b></p>
            <ul>
               <li>
                  <span>This user can delete all Tasks regardless of who created them. The user can do this on the Inbox page, in the Bulk update column.</span>
               </li>
            </ul>
            <p><b>If this box is unchecked then</b></p>
            <ul>
               <li>
                  <span>This user will not be able to delete any tasks.</span>
               </li>
            </ul>
            HTML,
        'delete_assigned_created_task' => <<<HTML
            <p><b>If this box is checked then</b></p>
            <ul>
               <li>
                  <span>This user can delete Tasks that were created by them. The user can do this on the Inbox page, in the Bulk update column.</span>
               </li>
            </ul>
            <p><b>If this box is unchecked then</b></p>
            <ul>
               <li>
                  <span>This user will not be able to delete any tasks.</span>
               </li>
            </ul>
            HTML,
        'trigger_workflow' => <<<HTML
            <p><b>If this box is checked then</b></p>
            <ul>
               <li>
                  <span>This user will be able to trigger any Workflow anywhere on the site.</span>
               </li>
            </ul>
            <p><b>If this box is unchecked then</b></p>
            <ul>
               <li>
                  <span>This user will not be able to trigger any Workflow anywhere on the site.</span>
               </li>
            </ul>
            HTML,
        'delete_all_workflows' => <<<HTML
            <p><b>If this box is checked then</b></p>
            <ul>
               <li>
                  <span>This user will be able to delete any Workflow triggered on the site.</span>
               </li>
            </ul>
            <p><b>If this box is unchecked then</b></p>
            <ul>
               <li>
                  <span>This user will not be able to delete any Workflow triggered on the site.</span>
               </li>
            </ul>
            HTML,
        'delete_assigned_created_workflows' => <<<HTML
            <p><b>If this box is checked then</b></p>
            <ul>
               <li>
                  <span>This user will only be able to delete Workflows they triggered manually</span>
               </li>
            </ul>
            <p><b>If this box is unchecked then</b></p>
            <ul>
               <li>
                  <span>This user will not be able to delete any Workflow triggered on the site.</span>
               </li>
            </ul>
            HTML,
        'add_edit_delete_template' => <<<HTML
            <p><b>Workflow Template Editor</b></p>
            <ul>
               <li>
                  <span>Workflow Templates are pre-defined, customizable sets of Tasks. The Tasks are Triggered either automatically (via Trigger Rules) or manually, and assigned to Owners.</span>
               </li>
               <li>
                  <span>The ability to edit the Workflow Templates should be limited to those users who have an overview of all the AR-related business processes in your company. And they have a technical understanding of how Workflows work and are Triggered.</span>
               </li>
            </ul>
            HTML,
                  
        'task_owner_unassigned_template' => <<<HTML
            <p><b>Owner for any Tasks that are missing an assignee</b></p>
            <ul>
               <li>
                  <span>Workflow Templates have rules for the assignee of each Task.</span>
               </li>
               <li>
                  <span>For example, the rule could be "Assign the Task to the BOM of the Resident's Facility". If there's no User in your Company who is the BOM for that Resident's facility, then the Task will be  assigned to this user.</span>
               </li>
               <li>
                  <span>In other words, this user will be assigned to prevent Tasks from becoming "ownerless". The user should contact the Workflow Templates contact person so that the Assignee Rule can be fixed.</span>
               </li>
            </ul>
            HTML,
        'add_edit_delete_user' => <<<HTML
            <p><b>Owner for any Tasks that are missing an assignee</b></p>
            <ul>
               <li>
                  <span>This user will be able to Add new users, edit them, and also change all the User's website permissions. For both Admin and Staff users.</span>
               </li>
               
            </ul>
            <p><b>If this box is unchecked then</b></p>
            <ul>
               <li>
                  <span>This user will NOT be able to Add new users, edit them or change User's website permissions. For both Admin and Staff users.</span>
               </li>
            </ul>
            HTML,
        'access_all_mention' => <<<HTML
            <p><b>If this box is checked then</b></p>
            <ul>
               <li>
                  <span>This user can see @ mention between other users.</span>
               </li>

            </ul>
            <p><b>If this box is unchecked then</b></p>
            <ul>
               <li>
                  <span>This user can only see their own @ mention activity</span>
               </li>
            </ul>
            HTML,
        ];

        return $tooltips[$key] ?? '<p></p>';
    }
    /**
     * Prepare the JSON for permissions key values
     *
     * @param Permissions
     * @param RoleID
     * @return Updated Permissions
     */
    public function prepareDefaultPermissions(array $permissions, int $roleId): array
    {
        return collect($permissions)->map(function ($perm) use ($roleId) {
            $perm['allow'] = 0;
            if ($roleId === 2 && $perm['position'] === 'left') {
                $perm['allow'] = 1;
            }

            if (
                $roleId === 3 &&
                (strtolower($perm['key']) === 'facility_to_user' || strtolower($perm['key']) === 'edit_assigned_created_task')
            ) {
                $perm['allow'] = 1;
            }

            return $perm;
        })->toArray();
    }
    /**
     * Json to check if any existing user has missing permissions keys
     *
     * @param Existing Permissions
     * @param Default Permissions
     * @return Updated Permissions
     */
    public function mergePermissions(array $existing, array $defaults): array
    {
        $merged = [];
        $existingByKey = collect($existing)->keyBy('key');
        foreach ($defaults as $defaultPerm) {
            $key = $defaultPerm['key'];

            if ($existingByKey->has($key)) {
                $existingPerm = $existingByKey[$key];
                $merged[] = array_merge($defaultPerm, [
                    'allow' => $existingPerm['allow'] ?? 0,
                ]);
            } else {
                $merged[] = $defaultPerm;
            }
        }

        return $merged;
    }
    /**
     * Set default settings for users from users table
     *
     * @param existing permissions
     * @param User object
     * @return Updated Permissions
     */
    public function updateCurrentPermissions(array $existing, $user)
    {
        $roleMappings = [
            3 => [
                'trigger_workflow_balance' => 'trigger_workflow',
                'can_edit_color' => 'edit_color_label',
            ],
            2 => [
                'workflow_templates_editor' => 'add_edit_delete_template',
                'main_tasks_admin' => 'task_owner_unassigned_template',
                'inbox_bulk_delete' => 'delete_all_task',
            ],
        ];
        $mappings = $roleMappings[$user->role_id] ?? [];
        foreach ($existing as &$item) {
            if (!isset($item['key'])) {
                continue;
            }
            $permissionKey = $item['key'];
            $userKey = array_search($permissionKey, $mappings, true);
            if ($userKey && isset($user->$userKey)) {
                $item['allow'] = $user->$userKey;
            }
        }
        return $existing;
    }
    /**
     * Get the allowed permissions set by user from front-end
     *
     * @param existing permissions
     * @return Updated Permissions
     */
    public function prepareAllowedPermissions(array $permissions): array {
        $basePermissions = $this->getDefaultPermissions();
        return $this->getAllowedPermissions($basePermissions, $permissions);
    }
    /**
     * Get the allowed permissions set by user from front-end
     *
     * @param existing permissions
     * @param array with checked permission keys
     * @return Updated Permissions
     */
    public function getAllowedPermissions(array $permissions, array $allowedPermissions): array {
        foreach ($permissions as &$permission) {
            if (in_array($permission['key'], $allowedPermissions)) {
                $permission['allow'] = 1;
            } else {
                $permission['allow'] = 0;
            }
        }
        return $permissions;
    }
    /**
     * Get the user permissions
     *
     * @param userId
     * @return Permissions
     */
    public function getPermissions($userId)
    {
        $user = User::with(['permissions', 'roles'])->find($userId);
        $defaultRoleId = $user?->roles->first()->id ?? 2; // Default Admin role for new users
        if (!$user || !$user->permissions) {
            $defaultPermissions = $this->getDefaultPermissions();
            $websitePermissions = $this->prepareDefaultPermissions($defaultPermissions, $defaultRoleId);

            return [
                'user_id' => $userId,
                'role_id' => $defaultRoleId,
                'website_permissions' => $websitePermissions,
                'company_id' => null,
                'createdBy' => null
            ];
        }
        $roleId = $defaultRoleId;
        return [
            'user_id' => $userId,
            'role_id' => $roleId,
            'website_permissions' => $user->permissions->website_permissions ?? [],
            'company_id' => $user->permissions->company_id,
            'createdBy' => $user->permissions->updated_by
        ];
    }

    /**
     * Save the user permissions
     *
     * @param User object
     * @param Permissions
     */
    public function addUserPermissions($user, $permissions){
        if(count($permissions) >0 ) {
            $permissions = $this->prepareAllowedPermissions($permissions);
            UserPermission::create([
            'user_id' => $user->id,
            'website_permissions' => $permissions,
            'company_id' => auth()->user()->company_id,
            'updated_by' => auth()->user()->id,
            ]);
        }
    }
    /**
     * Create new  user permissions
     *
     * @param User object
     * @param User object
     * @param $updatedBy
     * @param Permissions
     */
    public function createNewUserPermissions($user, $permissions, $companyId, $updatedBy){
            UserPermission::create([
            'user_id' => $user->id,
            'website_permissions' => json_encode($permissions),
            'company_id' => $companyId,
            'updated_by' => $updatedBy,
            ]);
    }
    /**
     * Update the user permissions
     *
     * @param User object
     * @param Permissions
     */
    public function updateUserPermissions($user, $permissions){

        if(count($permissions) > 0 ) {
            $permissions = $this->prepareAllowedPermissions($permissions);
            $userPermission = UserPermission::where('user_id', $user->id)->first();
            if($userPermission) {
                $userPermission->website_permissions = $permissions;
                $userPermission->updated_by = auth()->user()->id;
                $userPermission->update();
            }
        }
    }
    public function getAllowedPermissionKey(array $keys, int $userId,  $permissions = null): ?string
    {
        $record = $permissions;
        if(!$record) {
            $record = UserPermission::where('user_id', $userId)->first();
        }
        if (!$record || empty($record->website_permissions)) {
            return null;
        }

        $permissions = $record->website_permissions;

        foreach ($keys as $targetKey) {
            foreach ($permissions as $permission) {
                if (
                    !empty($permission['key']) &&
                    $permission['key'] === $targetKey &&
                    isset($permission['allow']) &&
                    $permission['allow'] == 1
                ) {
                    return $targetKey;
                }
            }
        }

        return null;
    }
}
