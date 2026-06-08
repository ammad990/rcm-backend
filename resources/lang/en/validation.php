<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted' => 'The :attribute must be accepted.',
    'active_url' => 'The :attribute is not a valid URL.',
    'after' => 'The :attribute must be a date after :date.',
    'after_or_equal' => 'The :attribute must be a date after or equal to :date.',
    'alpha' => 'The :attribute may only contain letters.',
    'alpha_dash' => 'The :attribute may only contain letters, numbers, dashes and underscores.',
    'alpha_num' => 'The :attribute may only contain letters and numbers.',
    'array' => 'The :attribute must be an array.',
    'before' => 'The :attribute must be a date before :date.',
    'before_or_equal' => 'The :attribute must be a date before or equal to :date.',
    'between' => [
        'numeric' => 'The :attribute must be between :min and :max.',
        'file' => 'The :attribute must be between :min and :max kilobytes.',
        'string' => 'The :attribute must be between :min and :max characters.',
        'array' => 'The :attribute must have between :min and :max items.',
    ],
    'boolean' => 'The :attribute field must be true or false.',
    'confirmed' => 'The :attribute confirmation does not match.',
    'date' => 'The :attribute is not a valid date.',
    'date_equals' => 'The :attribute must be a date equal to :date.',
    'date_format' => 'The :attribute does not match the format :format.',
    'different' => 'The :attribute and :other must be different.',
    'digits' => 'The :attribute must be :digits digits.',
    'digits_between' => 'The :attribute must be between :min and :max digits.',
    'dimensions' => 'The :attribute has invalid image dimensions.',
    'distinct' => 'The :attribute field has a duplicate value.',
    'email' => 'The :attribute must be a valid email address.',
    'ends_with' => 'The :attribute must end with one of the following: :values.',
    'exists' => 'The selected :attribute is invalid.',
    'file' => 'The :attribute must be a file.',
    'filled' => 'The :attribute field must have a value.',
    'gt' => [
        'numeric' => 'The :attribute must be greater than :value.',
        'file' => 'The :attribute must be greater than :value kilobytes.',
        'string' => 'The :attribute must be greater than :value characters.',
        'array' => 'The :attribute must have more than :value items.',
    ],
    'gte' => [
        'numeric' => 'The :attribute must be greater than or equal :value.',
        'file' => 'The :attribute must be greater than or equal :value kilobytes.',
        'string' => 'The :attribute must be greater than or equal :value characters.',
        'array' => 'The :attribute must have :value items or more.',
    ],
    'image' => 'The :attribute must be an image.',
    'in' => 'The selected :attribute is invalid.',
    'in_array' => 'The :attribute field does not exist in :other.',
    'integer' => 'The :attribute must be an integer.',
    'ip' => 'The :attribute must be a valid IP address.',
    'ipv4' => 'The :attribute must be a valid IPv4 address.',
    'ipv6' => 'The :attribute must be a valid IPv6 address.',
    'json' => 'The :attribute must be a valid JSON string.',
    'lt' => [
        'numeric' => 'The :attribute must be less than :value.',
        'file' => 'The :attribute must be less than :value kilobytes.',
        'string' => 'The :attribute must be less than :value characters.',
        'array' => 'The :attribute must have less than :value items.',
    ],
    'lte' => [
        'numeric' => 'The :attribute must be less than or equal :value.',
        'file' => 'The :attribute must be less than or equal :value kilobytes.',
        'string' => 'The :attribute must be less than or equal :value characters.',
        'array' => 'The :attribute must not have more than :value items.',
    ],
    'max' => [
        'numeric' => 'The :attribute may not be greater than :max.',
        'file' => 'The :attribute may not be greater than :max kilobytes.',
        'string' => 'The :attribute may not be greater than :max characters.',
        'array' => 'The :attribute may not have more than :max items.',
    ],
    'mimes' => 'The :attribute must be a file of type: :values.',
    'mimetypes' => 'The :attribute must be a file of type: :values.',
    'min' => [
        'numeric' => 'The :attribute must be at least :min.',
        'file' => 'The :attribute must be at least :min kilobytes.',
        'string' => 'The :attribute must be at least :min characters.',
        'array' => 'The :attribute must have at least :min items.',
    ],
    'not_in' => 'The selected :attribute is invalid.',
    'not_regex' => 'The :attribute format is invalid.',
    'numeric' => 'The :attribute must be a number.',
    'password' => 'The password is incorrect.',
    'present' => 'The :attribute field must be present.',
    'regex' => 'The :attribute format is invalid.',
    'required' => 'The :attribute field is required.',
    'required_if' => 'The :attribute field is required when :other is :value.',
    'required_unless' => 'The :attribute field is required unless :other is in :values.',
    'required_with' => 'The :attribute field is required when :values is present.',
    'required_with_all' => 'The :attribute field is required when :values are present.',
    'required_without' => 'The :attribute field is required when :values is not present.',
    'required_without_all' => 'The :attribute field is required when none of :values are present.',
    'same' => 'The :attribute and :other must match.',
    'size' => [
        'numeric' => 'The :attribute must be :size.',
        'file' => 'The :attribute must be :size kilobytes.',
        'string' => 'The :attribute must be :size characters.',
        'array' => 'The :attribute must contain :size items.',
    ],
    'starts_with' => 'The :attribute must start with one of the following: :values.',
    'string' => 'The :attribute must be a string.',
    'timezone' => 'The :attribute must be a valid zone.',
    'unique' => 'The :attribute has already been taken.',
    'uploaded' => 'The :attribute failed to upload.',
    'url' => 'The :attribute format is invalid.',
    'uuid' => 'The :attribute must be a valid UUID.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [],

    'user_cant_create_user_with_role' => 'You don`t have permissions for creating user with this role',
    'user_cant_attach_user_to_facility' => 'You don`t have permissions to associate user with this facility',
    'do_not_have_permissions' => 'You do not have permissions for this action',
    'do_not_have_permissions_to_company' => 'You do not have permissions to this company login',
    'facility_already_has_position' => 'Facility :facility already has user :user with position :position_name',
    'position_must_be_associated_with_facility' => 'At last one position must be assigned to facility',
    'facility_have_BOM' => 'Facility :facility already has user :user with position BOM',
    'resident_belong_other_facility' => 'You can\'t assign task with resident from other facility',
    'task_and_owner_belong_different_facility' => 'You can\'t edit task because task and owner belong to different facilities',
    'task_and_user_belong_different_facility' => 'You can\'t edit task because task don\'t belong to your facility',
    'balance_belong_other_resident' => 'Balance belong to other resident',
    'owner_belong_other_company' => 'You can\'t assign task to user from other company',
    'owner_belong_other_facility' => 'You can\'t assign task to user from other facility',
    'notes_not_allow' => 'The facility disallowed to make note to tasks',
    'cant_get_of_other' => 'You can\'t get :get from other :from',
    'cant_edit_task' => 'You cannot edit a completed task',
    'cant_edit_due_date' => 'You don\'t have permissions for edit the due date',
    'cant_delete_main_tasks_admin_user' => 'You can\'t delete main tasks admin user',
    'cant_delete_main_tasks_creator_user' => 'You can\'t delete main tasks creator user',
    'category_and_setting_not_related' => 'This setting not related with given category of settings or company',
    'cant_change_report_of_task_owner_rule' => 'You can\'t change report for this owner rule. This owner rule is use of workflow where trigger rule uses this report. Selected owner rule report should match with workflow’s trigger rules report.',
    'task_template_name_exists' => 'A task template in this workflow template with same name: \':name\' already exists',
    'task_template_owner_rule_not_related' => 'Can\'t save task template \':tt_name\' with selected owner rule because it attached to :tt and workflow template attached to :wt',
    'possible_conflict_of_rules' => 'Can\'t save task template \':tt_name\' because selected task owner rule can be conflict with workflow template rule',
    'task_template_owner_rule_not_active' => 'Can\'t save task template \':tt_name\' with selected owner rule because this owner rule isn\'t activated',
    'workflow_template_rule_not_related' => 'Can\'t save workflow template with selected report because it attached to :wt_attached_to and report attached to :report_attached_to',
    'conflict_attached_to' => 'Conflict rules. Workflow template attached to :wt_attached_to. Trigger attached to :dev_rule_attached_to',
    'cant_change_attached_to_for_active_template' => 'Can\'t change \'Attached to\' for active Workflow Template',
    'cant_import_report_type' => 'This type of report don\'t allowed for import in your company',
    'record_exists' => 'The record already exists, please try update one',
    'record_not_exists' => 'You try modify has not been created record, please try create one',
    'user_exist_in_other_company' => 'The user with this email :email already exist in other company not related to yours.',
    'user_email_exist' => 'The user with this email :email already exist choose other email.',
    'user_exist_in_company' => 'User with this account already exist for this company.',
    'user_company_not_found' => 'User\'s company is not found.',
    'user_has_parent' => 'The user email already has been related with user email :email .',
    'user_has_user_in_company' => 'User with this email already has access to this company',
    'comments_not_allow' => 'Adding comment to tasks is disabled by the facility',
    'many_params' => '{1} The database lookup must contain only :count parameter|[2,*] The database lookup must contain only :count parameters',
    'model_belong_to_other_company' => 'You dont\'t have permissions to work with :name from other company',
    'resident_belong_to_other_facility' => 'You dont\'t have permissions to work with resident from other facility',
    'task_resident_and_owner_belong_different_facility' => 'You can\'t create this task because the resident and the owner belong to different facilities',
    'status_not_exist_enabled' => 'The selected status is invalid or disabled.',
    'cant_delete_workflow_template' => 'Can\'t delete required Workflow Template: :name',
    'report_not_related_with_company' => 'This report is absent  your company report list. Please write to support',
    'waiting_for_the_current_report_import_to_finish' => 'WAITING FOR THE CURRENT REPORT IMPORT TO FINISH',
    'cannot_edit_default_templates' => 'This is a system template that should not be edited. Please create another template to implement the rules you need.',
    'no_external_reports_found' => 'No external reports found for your company.',
];
