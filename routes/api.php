<?php

use App\Http\Controllers\API\Auth\ForgotPasswordController;
use App\Http\Controllers\API\Auth\LoginController;
use App\Http\Controllers\API\Auth\LoginSubCompanyController;
use App\Http\Controllers\API\Auth\ResetPasswordController;

use App\Http\Controllers\API\ColorLabelController;
use App\Http\Controllers\API\CompanyController;
use App\Http\Controllers\API\Facility\FacilityController;

use App\Http\Controllers\API\FilterController;
use App\Http\Controllers\API\Filters\BalanceFilterController;
use App\Http\Controllers\API\Filters\InboxFilterController;
use App\Http\Controllers\API\Filters\WorkflowFilterController;
use App\Http\Controllers\API\InsuranceController;
use App\Http\Controllers\API\Resident\ResidentController;
use App\Http\Controllers\API\Resident\ResidentInfoController;

use App\Http\Controllers\API\AttachFileController;
use App\Http\Controllers\API\BalanceController;
use App\Http\Controllers\API\BucketController;
use App\Http\Controllers\API\BucketNotesController;
use App\Http\Controllers\API\DashboardController;
use App\Http\Controllers\API\ExternalReportController;
use App\Http\Controllers\API\Filters\InboxTaskAmountController;
use App\Http\Controllers\API\ImportController;
use App\Http\Controllers\API\NoteController;
use App\Http\Controllers\API\NotificationController;
use App\Http\Controllers\API\PayerController;
use App\Http\Controllers\API\PositionController;
use App\Http\Controllers\API\ReportController;
use App\Http\Controllers\API\RoleController;
use App\Http\Controllers\API\SettingController;
use App\Http\Controllers\API\StaffController;
use App\Http\Controllers\API\SupportController;
use App\Http\Controllers\API\TaskController;
use App\Http\Controllers\API\TaskInboxUtilsController;
use App\Http\Controllers\API\TaskOwnerRuleController;
use App\Http\Controllers\API\TaskStatusesController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\WorkflowController;
use App\Http\Controllers\API\WorkflowTemplateController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::group(['middleware' => ['json.response']], function () {
    Route::post('/login', [LoginController::class, 'login'])->name('login.api');
    Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');
    Route::get('/company-24-buckets', [CompanyController::class, 'get24BucketCompanies']);

    Route::group(['middleware' => ['redis.auth']], function () {

        Route::post('balance-filters/{filter_type}', BalanceFilterController::class);

        Route::post('get-balances', [BalanceController::class, 'index']);

        Route::get('get-balances/{id?}', [BalanceController::class, 'getBalanceDetailsById']);

        Route::post('get-tasks', [TaskController::class, 'index']);

        Route::delete('/logout', [LoginController::class, 'logout'])->name('logout.api');
        Route::post('/login/sub-company', [LoginSubCompanyController::class, 'loginToSubCompany'])->name('login.sub.company.api');
        Route::post('/login/companyCode', [LoginSubCompanyController::class, 'companyCode'])->name('login.company.code.api');

        Route::apiResources([
            'companies' => CompanyController::class,
            'facilities' => FacilityController::class,

            'users' => UserController::class,
            'roles' => RoleController::class,
            'positions' => PositionController::class,

            'residents' => ResidentController::class,

            'balances' => BalanceController::class,
            'bucket-notes' => BucketNotesController::class,
            'payers' => PayerController::class,

            'workflows' => WorkflowController::class,
            'workflow-templates' => WorkflowTemplateController::class,

            'tasks' => TaskController::class,
            'task-statuses' => TaskStatusesController::class,
            'task-owner-rules' => TaskOwnerRuleController::class,

            'notes' => NoteController::class,

            'imports' => ImportController::class,
            'reports' => ReportController::class,

            'support' => SupportController::class,
            'settings' => SettingController::class,

            'color-label' => ColorLabelController::class,

            'filters' => FilterController::class,

            'staffs' => StaffController::class,
        ]);

        Route::put('users/staff/{user}', [UserController::class, 'updateStaff']);

        Route::post('/task-note/{task}', [TaskController::class, 'saveTaskNote']);
        // workflow date column filter
        Route::post('workflow-filters/{filter_type}', WorkflowFilterController::class);

        // Task inbox column filter
        Route::get('/task-inbox-utils/{utilType}', TaskInboxUtilsController::class);
        Route::post('inbox-filters/{filter_type}', InboxFilterController::class);
        // Update multiple setting
        Route::post('/settings/multiple-setting', [SettingController::class, 'updateMultiple']);

        // Color Label
        Route::post('color-reorder', [ColorLabelController::class, 'changeColorLabelOrder']);
        // Insurance
        Route::get('/insurance', InsuranceController::class);
        //Company
        Route::get('/company', [CompanyController::class, 'current']);
        //Facility
        Route::put('facilities-update-all', [FacilityController::class, 'updateAll']);
        //User
        Route::get('/user/main-tasks-admin', [UserController::class, 'getMainTasksAdmin']);
        Route::post('/user/soft-delete', [UserController::class, 'softDelete']);
        Route::get('/user/invite-email/{user}', [UserController::class, 'sendInviteEmail']);
        Route::patch('/user/statistics-subscription', [UserController::class, 'updateStatisticsSubscription']);
        Route::get('/user-permissions/{user_id}', [UserController::class, 'getUserPermissions']);
        //Route::post('/user/force-delete', [UserController::class, 'forceDelete']);
        //Position
        Route::post('positions_tasks', [PositionController::class, 'positionTasks']);
        Route::post('positions/attach-users', [PositionController::class, 'attachUsers']);
        //Resident
        Route::get('/residents-task', [ResidentController::class, 'residentsOnly']);
        Route::get('/residents-with-balances', [ResidentController::class, 'residentsTaskBalances']);
        Route::get('/residents-with-buckets', [ResidentController::class, 'residentsTaskBuckets']);
        Route::get('/residents-balance/{resident}', [ResidentController::class, 'residentsBalance']);
        Route::get('/residents-bucket/{resident}', [ResidentController::class, 'residentsBucket']);
        Route::get('/residents-balances', [ResidentController::class, 'residentsWithBalances']);
        Route::get('/resident-info/{resident}', [ResidentController::class, 'residentNotes']);
        Route::post('/resident-info/{resident}', [ResidentInfoController::class, 'store']);
        Route::put('/resident-info/{resident}', [ResidentInfoController::class, 'update']);
        Route::get('/residents/id/{id}', [ResidentController::class, 'getResidentById']);
        //Balance
        Route::get('/balance-info/{balance}', [BalanceController::class, 'balanceInfo']);
        Route::get('/max-balance-buckets', [BalanceController::class, 'maxBalanceAndBuckets']);
        Route::put('/balance-watched/{balance}', [BalanceController::class, 'balanceWatched']);
        Route::post('/balance-color/{balance}', [BalanceController::class, 'balanceColor']);
        //Bucket
        Route::get('/balance-bucket/{balance}', [BucketController::class, 'show']);
        Route::put('/balance-bucket/{balance}', [BucketController::class, 'update']);
        //Bucket Note
        Route::post('/bucket-notes/{balance}', [BucketNotesController::class, 'store']);
        Route::put('/bucket-notes/{bucket_note}', [BucketNotesController::class, 'update']);
        Route::delete('/bucket-notes/{bucket_note}', [BucketNotesController::class, 'destroy']);
        Route::put('/balance-bucket-watched/{balance}', [BucketNotesController::class, 'watched']);
        //Payer
        Route::get('/payers-type', [PayerController::class, 'payersType']);
        Route::get('/payers-total-balance', [PayerController::class, 'payersTotal']);
        Route::get('/powerbi-payer-types', [PayerController::class, 'powerbiPayerTypes']);
        Route::get('/powerbi-payer-names', [PayerController::class, 'powerbiPayerNames']);
        //Workflow
        Route::get('/workflows-name', [WorkflowController::class, 'workflowsName']);
        Route::post('/workflow-for-resident', [WorkflowController::class, 'workflowForResident']);
        Route::post('/workflow-for-balance', [WorkflowController::class, 'workflowForBalance']);
        Route::post('/workflow-for-facility', [WorkflowController::class, 'workflowForFacility']);
        Route::post('/workflow-for-company', [WorkflowController::class, 'workflowForCompany']);
        Route::post('/workflow-for-payer', [WorkflowController::class, 'workflowForPayer']);
        Route::post('/workflow-for-payer-type', [WorkflowController::class, 'workflowForPayerType']);
        Route::post('/workflow-for-staff', [WorkflowController::class, 'workflowForStaff']);
        Route::delete('/workflow-bulk-delete', [WorkflowController::class, 'deleteWorkflowBulk']);
        Route::post('/workflows/duplicate', [WorkflowController::class, 'checkDuplicate']);
        //Workflow Template
        Route::get('/workflow-template/attached-to', [WorkflowTemplateController::class, 'attachedToIndex']);
        Route::get('/workflow-template/development-rules', [WorkflowTemplateController::class, 'developmentRulesIndex']);
        Route::post('/workflow-templates/reorder-delete', [WorkflowTemplateController::class, 'updateWorkflowTemplates']);
        Route::delete('/workflow-templates/{id}', [WorkflowTemplateController::class, 'destroy']);
        Route::post('/workflow-templates/update-state', [WorkflowTemplateController::class, 'updateState']);
        Route::patch('/workflow-templates/{workflowTemplate}/update-rules', [WorkflowTemplateController::class, 'updateWorkflowTemplateRules']);
        Route::put('/template-clone/{id}', [WorkflowTemplateController::class, 'templateClone']);
        Route::put('/workflow-builder-rules/{id}', [WorkflowTemplateController::class, 'workflowBuilderRules']);
        Route::post('/workflow-by-balance', [WorkflowController::class, 'workflowsByBalance']);
        Route::post('/workflow-by-patient', [WorkflowController::class, 'workflowsByPatient']);
        Route::delete('/workflow/{id}', [WorkflowController::class, 'workflowDestroyById']);
        Route::post('/workflow-reports', [WorkflowTemplateController::class, 'workflowReports']);
        Route::get('/workflow-attachments', [WorkflowTemplateController::class, 'workflowAttachments']);
        Route::get('/workflow-types', [WorkflowTemplateController::class, 'workflowTypes']);
        Route::post('/workflow-settings', [WorkflowTemplateController::class, 'workflowSettings']);
        Route::get('/test-workflow-reports/{reportId}', [WorkflowTemplateController::class, 'testWorkflowReports']);
        Route::post('/test-workflow-rules', [WorkflowTemplateController::class, 'testWorkflowRules']);
        //Task
        Route::get('/task-amount', InboxTaskAmountController::class);
        Route::patch('/tasks-update', [TaskController::class, 'updateBulk']);
        Route::delete('/tasks-delete', [TaskController::class, 'deleteBulk']);
        Route::patch('/tasks-update-by-workflows', [TaskController::class, 'updateByWorkflowsBulk']);
        Route::get('/tasks-count-by-users', [TaskController::class, 'countTasksByUsers']);
        Route::put('/task-watched/{task}', [TaskController::class, 'taskWatched']);
        Route::get('/task-association/{task}', [TaskController::class, 'getTaskAssociation']);
        Route::post('/tasks/status', [TaskController::class, 'changeTaskStatus']);
        Route::post('/task-recurring-update', [TaskController::class, 'taskRecurringUpdate']);

        //Attach File
        Route::post('/attach-file-workflow', [AttachFileController::class, 'WorkflowimportFile']);
        Route::post('/attach-file-bucket/{balance}', [AttachFileController::class, 'attachFileBucket']);
        Route::post('/attach-file-balance/{balance}', [AttachFileController::class, 'attachFileBalance']);
        Route::post('/attach-file-task/{task}', [AttachFileController::class, 'attachFileTask']);
        Route::post('/attach-file-temp', [AttachFileController::class, 'attachFileTemp']);
        Route::delete('/attach-file-delete/{attachFile}', [AttachFileController::class, 'attachFileBucketDelete']);
        Route::get('/download-attach-file', [AttachFileController::class, 'downloadAttachFile']);
        Route::get('/attach-file-get-task', [AttachFileController::class, 'getTask']);
        Route::get('/clean-attach-file-task', [AttachFileController::class, 'cleanTask']);

        //Notifications
        Route::get('/notifications', [NotificationController::class, 'getNotifications']);
        Route::get('/count-notifications', [NotificationController::class, 'countNotifications']);
        Route::get('/update-notifications', [NotificationController::class, 'updateNotifications']);
        Route::get('/read-notifications', [NotificationController::class, 'readNotifications']);
        Route::get('/read-note/{notification}', [NotificationController::class, 'readNote']);
        Route::get('/read-bucket-note/{notification}', [NotificationController::class, 'readBucketNote']);
        Route::get('/unread-note/{notification}', [NotificationController::class, 'unreadNote']);
        Route::get('/unread-bucket-note/{notification}', [NotificationController::class, 'unreadBucketNote']);
        Route::get('/read-task-mention/{notification}', [NotificationController::class, 'readTaskMention']);
        Route::get('/unread-task-mention/{notification}', [NotificationController::class, 'unreadTaskMention']);

        //External Reports
        Route::get('/external-reports', [ExternalReportController::class, 'getExternalReports']);
        Route::get('/report-token/{groupId}/{reportId}', [ExternalReportController::class, 'getReportToken']);
        Route::post('/manage-gl-codes', [ExternalReportController::class, 'manageGlCodes']);
        //Dashboard
        Route::get('/ar-total-sum', [DashboardController::class, 'getARTotalSum']);
        Route::get('/ar-per-incomplete-workflow', [DashboardController::class, 'getARPerIncompleteWorkflow']);
        Route::get('/ar-buckets-per-incomplete-workflow', [DashboardController::class, 'getARBucketsPerIncompleteWorkflow']);
        Route::get('/ar-incomplete-workflow-per-facility', [DashboardController::class, 'getARIncompleteWorkflowPerFacility']);
        Route::get('/ar-per-facility', [DashboardController::class, 'getARPerFacility']);
//            Route::get('/ar-incomplete-tasks-per-staff', [DashboardController::class, 'getARIncompleteTasksPerStaff']);
//            Route::get('/incomplete-tasks-count-per-staff', [DashboardController::class, 'taskIncompleteCountPerStaff']);
        Route::get('/incomplete-tasks-per-staff', [DashboardController::class, 'incompleteTasksPerStaff']);
        Route::get('/ar-per-incomplete-task', [DashboardController::class, 'getARPerIncompleteTask']);
        Route::get('/ar-per-payer', [DashboardController::class, 'getARPerPayer']);
        //Report
        Route::post('/report/ar-aging', [ReportController::class, 'getARAging']);
        Route::get('/report/tasks-count-by-users', [ReportController::class, 'countTasksByUsers']);
        Route::get('/report/ar-per-incomplete-task', [ReportController::class, 'getARPerIncompleteTask']);
        Route::get('/report/ar-per-incomplete-workflow', [ReportController::class, 'getARPerIncompleteWorkflow']);
        Route::get('/report/ar-incomplete-workflow-per-facility', [ReportController::class, 'getARIncompleteWorkflowPerFacility']);
        Route::get('/report/ar-buckets-per-incomplete-workflow', [ReportController::class, 'getARBucketsPerIncompleteWorkflow']);
        Route::get('/report/ar-incomplete-tasks-per-staff', [ReportController::class, 'getARIncompleteTasksPerStaff']);
        Route::get('/report/ar-per-facility', [ReportController::class, 'getARPerFacility']);
        Route::get('/report/ar-per-payer', [ReportController::class, 'getARPerPayer']);
        Route::get('/report/company-positions', [ReportController::class, 'getCompanyPositions']);
        Route::get('/report/workflows', [ReportController::class, 'getWorkflows']);
        Route::get('/report/task-inbox', [ReportController::class, 'getTaskInbox']);
        Route::get('/report/workflows-templates', [ReportController::class, 'getWorkflowsTemplates']);
        Route::get('/report/completed-tasks-by-staff', [ReportController::class, 'getCompletedTasksByStaff']);

        Route::get('/report/detailed/ar-per-incomplete-task', [ReportController::class, 'getDetailedARPerIncompleteTask']);
        Route::get('/report/detailed/ar-per-incomplete-workflow', [ReportController::class, 'getDetailedARPerIncompleteWorkflow']);
        Route::get('/report/detailed/ar-incomplete-workflow-per-facility', [ReportController::class, 'getDetailedARIncompleteWorkflowPerFacility']);
        Route::get('/report/detailed/ar-buckets-per-incomplete-workflow', [ReportController::class, 'getDetailedARBucketsPerIncompleteWorkflow']);
        Route::get('/report/detailed/ar-incomplete-tasks-per-staff', [ReportController::class, 'getDetailedARIncompleteTasksPerStaff']);
        Route::get('/report/detailed/ar-per-facility', [ReportController::class, 'getDetailedARPerFacility']);
        Route::get('/report/detailed/ar-per-payer', [ReportController::class, 'getDetailedARPerPayer']);
        Route::get('/report/workflow-reports', [ReportController::class, 'workflowReports']);
        //Notes
        Route::put('/update-notes-status/{balance}', [NoteController::class, 'updateNotesStatus']);
    });
//    Route::group(['namespace' => 'API', 'prefix' => ''], function () {
    //$this->get('password/reset', 'Auth\ForgotPasswordController@showLinkRequestForm')->name('password.request');
    //$this->post('password/email', 'Auth\ForgotPasswordController@sendResetLinkEmail')->name('password.email');
    //$this->get('password/reset/{token}', 'Auth\ResetPasswordController@showResetForm')->name('password.reset');
    //$this->post('password/reset', 'Auth\ResetPasswordController@reset')->name('password.update');
//    });
});
