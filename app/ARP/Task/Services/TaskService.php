<?php
namespace App\ARP\Task\Services;

use App\ARP\AttachFile\Services\AttachFileService;
use App\ARP\Workflow\Services\WorkflowLogService;
use App\ARP\Task\Services\TaskTriggerTemplateRuleService;

use App\Models\Facility;
use App\Models\Balance;
use App\Models\Resident;
use App\Models\Task;
use App\Models\TaskTemplate;
use App\Models\Company;
use App\Models\User;
use App\Models\Log;
use App\Models\TaskStatuses;
use App\Models\Setting;
use App\Models\TaskOwnerRule;
use App\Models\WorkflowTemplate;
use App\Models\UserPermission;
use App\ARP\Task\Repositories\TaskRepository;
use App\ARP\Facility\Services\FacilityUserService;
use App\ARP\Company\Services\CompanyService;
use App\ARP\User\Services\UserRoleService;
use App\ARP\User\Services\UserService;
use App\ARP\Balance\Repositories\BalanceRepository;
use App\ARP\Note\Repositories\NoteEMRRepository;
use App\ARP\Note\Repositories\NoteRepository;
use App\ARP\Setting\Services\SettingService;
use App\ARP\Note\Services\NoteService;
use App\ARP\Note\Services\MentionNoteService;
use App\ARP\Notification\Services\NotificationService;
use App\ARP\Position\Repositories\PositionRepository;
use App\Helpers\Util;
use App\Models\BucketNotes;
use App\Models\ColorLabel;
use App\Models\Note;
use App\Models\Payer;
use App\Models\WorkflowLog;
use App\Notifications\MentionTaskNotification;
use App\Traits\TableFilters;
use App\Traits\BadgeTrait;

use Auth;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Arr;
use DB;
use Exception;
use App\Notifications\TaskAssignedNotification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Redis;
use App\Models\TaskTriggerTemplateRule;
use App\Models\Workflow;
use App\Models\WorkflowBucket;
use App\ARP\Task\Services\TaskRecurringService;

class TaskService
{
    use TableFilters, BadgeTrait;

    /**
     * @var TaskRepository
     */
    protected $taskRepository;

    /**
     * @var FacilityUserService
     */
    protected $facilityUserService;

    /**
     * @var CompanyService
     */
    protected $companyService;

    /**
     * @var NoteRepository
     */
    protected $noteRepository;

    /**
     * @var NoteEMRRepository
     */
    protected $noteEMRRepository;


    /**
     * @var UserRoleService
     */
    /**
     * @var BalanceRepository
     */
    protected $balanceRepository;

    /**
     * @var TaskStatusesService
     */
    protected $taskStatusesService;

    /**
     * @var WorkflowLogService
     */
    protected $workflowLogService;
    /**
     * @var taskTriggerTemplateRuleService
     */
    protected $taskTriggerTemplateRuleService;
    /**
     * @var UserService
     */
    protected $userService;

    /**
     * @var SettingService
     */
    protected $settingService;

    /**
     * @var NoteService
     */
    private $noteService;

    private $taskData;

    private $taskOwnersData;

    private $taskName;

    private $noteDate;

    private $attachFileService;

    public $defaultTaskStatus;

    public $taskAdditionalData;
    private $positionRepository;
    public $task_owner_rule_id;
    public $systemUserId = null;
    protected $notificationService;
    protected $templateId;
    protected $workflowId;

    /**
     * TaskService constructor.
     * @param TaskRepository $taskRepository
     * @param FacilityUserService $facilityUserService
     * @param CompanyService $companyService
     * @param UserRoleService $userRoleService
     * @param BalanceRepository $balanceRepository
     * @param UserService $userService
     * @param TaskStatusesService $taskStatusesService
     * @param SettingService $settingService
     * @param NoteService $noteService
     * @param NoteRepository $noteRepository
     */
    public function __construct(TaskRepository $taskRepository,
                                FacilityUserService $facilityUserService,
                                CompanyService $companyService,
                                UserRoleService $userRoleService,
                                BalanceRepository $balanceRepository,
                                UserService $userService,
                                TaskStatusesService $taskStatusesService,
                                SettingService $settingService,
                                WorkflowLogService $workflowLogService,
                                NoteService $noteService,
                                AttachFileService $attachFileService,
                                PositionRepository $positionRepository,
                                NoteRepository $noteRepository,
                                TaskTriggerTemplateRuleService $taskTriggerTemplateRuleService,
                                NoteEMRRepository $noteEMRRepository,
                                )
    {
        $this->taskRepository = $taskRepository;
        $this->facilityUserService = $facilityUserService;
        $this->companyService = $companyService;
        $this->userRoleService = $userRoleService;
        $this->balanceRepository = $balanceRepository;
        $this->userService = $userService;
        $this->taskStatusesService = $taskStatusesService;
        $this->workflowLogService = $workflowLogService;
        $this->settingService = $settingService;
        $this->noteService = $noteService;
        $this->attachFileService = $attachFileService;
        $this->positionRepository = $positionRepository;
        $this->taskTriggerTemplateRuleService = $taskTriggerTemplateRuleService;
        $this->notificationService = app(NotificationService::class);
        $this->noteRepository = $noteRepository;
        $this->noteEMRRepository = $noteEMRRepository;
    }

    /**
     * @param array $filters
     * @return mixed
     */
    public function getTasks($filters = [])
    {
        $filters = $this->prepareFilters($filters);

        Arr::has($filters, 'statuses') ? :
            $filters['statuses'] = $this->taskStatusesService->getStatusCodesByCategory(TaskStatuses::STATUS_CATEGORY_NOT_DONE);
        $sortOrder = Arr::has($filters, 'sorting_id') ? Setting::find($filters['sorting_id'])->code :
            ($this->settingService->getTurnedSetting(Setting::CATEGORY_INBOX_SORTING) ?
                $this->settingService->getTurnedSetting(Setting::CATEGORY_INBOX_SORTING)->code : 1);
        switch ($sortOrder) {
            case 1:
                return $this->taskRepository->fetchAllForRole($filters);
            case 2:
                return $this->taskRepository->fetchAllForRoleGroupedOrder($filters);
            case 3:
                return $this->taskRepository->fetchAllForResidentLastNameThenWorkflow($filters);
            default:
                return $this->taskRepository->fetchAllForRole($filters);
        }

    }

    /**
     * @param $facilityId
     * @param $creatorId
     * @param $workflow
     * @param $taskTemplates
     */
    public function assignTasksToWorkflow($facilityId, $creatorId, $workflow, $taskTemplates)
    {
        $attachedTo = $workflow->template->attached_to;
        $facilityRelatedAttachments = [
            WorkflowTemplate::ATTACHED_TO_RESIDENT,
            WorkflowTemplate::ATTACHED_TO_BALANCE,
            WorkflowTemplate::ATTACHED_TO_BUCKET,
            WorkflowTemplate::ATTACHED_TO_FACILITY,
        ];

        $nonFacilityAttachments = [
            WorkflowTemplate::ATTACHED_TO_PAYER,
            WorkflowTemplate::ATTACHED_TO_PAYERTYPE,
            WorkflowTemplate::ATTACHED_TO_STAFF,
            WorkflowTemplate::ATTACHED_TO_COMPANY,
        ];
        if (in_array($attachedTo, $facilityRelatedAttachments)) {
            $this->taskData = [
                'facility' => Facility::find($facilityId),
                'balance' => Balance::find($workflow->balance_id),
            ];
        }
        $owners = $this->getOwnersByPositionInFacility($workflow->company_id, $facilityId);
        $taskTemplates->map(function ($taskTemplate) use($facilityId, $creatorId, $workflow, &$owners, $attachedTo, $nonFacilityAttachments) {
            $ownerId = $this->getOwnerByPosition($workflow, $facilityId, $taskTemplate, $owners);
            $association = $attachedTo;
            $association_label = $association;
            if ($association === WorkflowTemplate::ATTACHED_TO_BUCKET) {
                $association = WorkflowTemplate::ATTACHED_TO_BALANCE;
                $bucketName = $workflow->WorkflowBucket->bucket_name;
                if ($bucketName === 'current') {
                    $association_label = 'Bucket Current';
                } else {
                    $words = explode('_', $bucketName);
                    $capitalizedWords = array_map(function ($word) {
                        return ucfirst($word);
                    }, $words);
                    $association_label = implode(' ', $capitalizedWords);
                }
            } else if ($association === WorkflowTemplate::ATTACHED_TO_STAFF) {
                $association = 'Staff';
            }
            if (in_array($attachedTo, $nonFacilityAttachments)) {
                $facilityId = -1;
            }
            $taskData = [
                'name' => $taskTemplate->name,
                'description' => $taskTemplate->description,
                'status' => $this->getNotNeededStatus() ? $this->getNotNeededStatus() : $this->taskStatusesService->getDefaultStatus($workflow->company_id)->status->code,
                'due_date' => $this->calculateDueDate($workflow->created_at, $taskTemplate),
                'order' => $taskTemplate->order,
                'user_id' => Auth::user()->id,
                'owner_id' => $ownerId,
                'resident_id' => $workflow->resident->id,
                'balance_id' => $workflow->balance_id,
                'workflow_id' => $workflow->id,
                'task_template_id' => $taskTemplate->id,
                'facility_id' => $facilityId,
                'company_id' => $workflow->company_id ?? null,
                'payer_id' =>   $workflow->payer_id ?? null,
                'payer_type_id' =>   $workflow->payer_type_id ?? null,
                'staff_id' =>   $workflow->staff_id ?? null,
                'bucket_name' => $workflow->WorkflowBucket?->bucket_name,
                'bucket_name_current' => $workflow->WorkflowBucket?->bucket_name_current,
                'association' => 'App\\Models\\'.$association,
                'association_label' => $association_label
            ];
            /*
            * Apply task trigger rules and trigger tasks only based on conditions set from task templates
            */
            $trigger_rule_matched = $this->taskTriggerTemplateRuleService->taskTriggerRulesMatch($taskData, $workflow, $taskTemplate->trigger_rules);
            if($trigger_rule_matched['status']){
                $this->createTask($taskData, false);
            }else{
                $this->taskTriggerTemplateRuleService->updateTaskTriggerQueue(
                    $taskData,
                    $workflow->id,
                    $trigger_rule_matched['detail']
                );
                /*
                * Check Task rules against workflow ID for existing queue items
                */
                $trigger_rule_matched = $this->taskTriggerTemplateRuleService->taskTriggerByWorkflow($workflow->id);
            }
        });
    }
    /**
     * Calculate due date based on workflow created_at or current date.
     *
     * @param \DateTime $workflowCreatedAt
     * @param object $taskTemplate
     * @return string
     */
    public function calculateDueDate($workflowCreatedAt, $taskTemplate)
    {
        $dueDays = $taskTemplate->due_date ?? 0;

        $baseDate = ($taskTemplate->due_date_type === 'workflow')
            ? Carbon::parse($workflowCreatedAt)
            : Carbon::now();

        return $baseDate->startOfDay()
            ->addDays($dueDays)
            ->endOfDay()
            ->toDateTimeString();
    }

    /**
     * @param $data
     * @return mixed
     */
    public function createTask($data, $manual = true)
    {
        !$manual ? : $data['status'] = $this->taskStatusesService->getDefaultStatus()->status->code;
        !$manual ? : $data['user_id'] = Auth::user()->id;
        if ((!isset($data['company_id'])) || ($data['company_id'] === '-1')) {
            $data['company_id'] = Auth::user()->company_id;
        }
        $data['badge'] = Task::badgeDefaultValue();

        if (isset($data['association'])) {
            switch ($data['association'])
            {
                case 'resident':
                    $data['association'] = 'App\Models\Resident';
                    $data['association_label'] = 'Resident';
                    if (isset($data['resident_id'])) {
                        $data['facility_id'] = Resident::find($data['resident_id'])->facility_id;
                    }
                    break;
                case 'balance':
                    $data['association'] = 'App\Models\Balance';
                    $data['association_label'] = 'Balance';
                    if (isset($data['resident_id'])) {
                        $data['facility_id'] = Resident::find($data['resident_id'])->facility_id;
                    }
                    break;
                case 'bucket':
                    $data['association'] = 'App\Models\Balance';
                    if ($data['bucket_name']) {
                        if ($data['bucket_name'] === 'current') {
                            $data['association_label'] = 'Bucket Current';
                        } else {
                            $words = explode('_', $data['bucket_name']);
                            $capitalizedWords = array_map(function ($word) {
                                return ucfirst($word);
                            }, $words);
                            $data['association_label'] = implode(' ', $capitalizedWords);
                        }
                    }
                    $data['bucket_name_current'] = $data['bucket_name'];
                    if (isset($data['resident_id'])) {
                        $data['facility_id'] = Resident::find($data['resident_id'])->facility_id;
                    }
                    break;
                case 'facility':
                    $data['association'] = 'App\Models\Facility';
                    $data['association_label'] = 'Facility';
                    break;
                case 'payer':
                    $data['association'] = 'App\Models\Payer';
                    $data['association_label'] = 'Payer';
                    // this is the existing behavior to set facility as -1 with payer,payertype,company and employee
                    $data['facility_id'] = -1;
                    break;
                case 'payer_type':
                    $data['association'] = 'App\Models\PayerType';
                    $data['association_label'] = 'Payer Type';
                    $data['facility_id'] = -1;
                    break;
                case 'company':
                    $data['association'] = 'App\Models\Company';
                    $data['association_label'] = 'Company';
                    $data['facility_id'] = -1;
                    break;
                case 'employee':
                    $data['association'] = 'App\Models\Staff';
                    $data['association_label'] = 'Employee';
                    $data['facility_id'] = -1;
                    break;
            }
        }

        //Remove html tags from name
        if(isset($data['name'])){
            $data['name'] = Util::remove_tags(($data['name']));
        }
        if (isset($data['position'])) {
            $userId = $data['position']['user_id'];
            $data['owner_id'] = $userId;
        }
        if($data['association_label'] =='PayerType') {
            $data['association_label'] = 'Payer Type';
        }
        $task = $this->taskRepository->createNew($data);
        $this->taskRepository->save($task);
        $this->attachFileService->attachTempToTask($task);
        $this->writeLog(null, $task, null);
        if($task->description !== null && !empty($task->description)){
            $this->createNotification($task, $data['company_id']);
        }

        // Handle recurring task
        $taskRecurringService = app(TaskRecurringService::class);
        $taskRecurringService->createRecurringTaskMeta($task, $data);
        return $task;
    }

    /**
     * @param $task
     * @param $company_id
     * @return void
     */
    private function createNotification($task, $company_id){
        $dom = new \DOMDocument();
        $message = $task->description;
        if($message === null || empty($message)){
            return;
        }
        @$dom->loadHTML($message);
        $xpath = new \DomXpath($dom);
        $updated = false;
        foreach($xpath->query("//span[@class='mentionSpan']") as $row){
            $mentionedUser = substr($row->nodeValue, 1);
            $users = User::whereCompanyId($company_id)->get();
            foreach ($users as $user) {
                $name = $user['first_name'].' '.$user['last_name'];
                if ($mentionedUser === $name) {
                    if(!$updated){
                        $task->is_notifiable = true;
                        $task->save();
                        $updated = true;
                    }
                    $this->mention($user, $task);
                }
            }
        }
    }

    /**
     * @param $user
     * @param $task
     * @return void
     */
    public function mention($user, $task)
    {
        $this->notificationService->dispatchNotification($user);
        $user->notify(new MentionTaskNotification(auth()->user(), $task, 'task_id', config('app.client_url').'/pages/inbox'));
    }

    /**
     * @param $companyId
     * @param $facilityId
     * @return array
     */
    public function getOwnersByPositionInFacility($companyId, $facilityId, $owners = [], $positionName = false)
    {
        if(!$positionName){
            $mainAdmin = $this->userService->getMainAdmin($companyId);
            $owners['admin'] = $mainAdmin ? $mainAdmin->user_id : Company::find($companyId)->admins()->first()->user_id;
        } else {
            $positionId = null;
            $taskRules = TaskOwnerRule::where('id', $this->task_owner_rule_id)->where('owner_type', 'position')->first();
            if($taskRules){
                $positionId = $taskRules->owner_id;
            }
            $ownersList = $this->facilityUserService->getUsersByPositionForFacility($facilityId, $positionName, $positionId);
            if($ownersList->isNotEmpty() && $ownersList->count() == 1) {
                $owners[$positionName] = $ownersList->first()->user_id;
            } elseif ($ownersList->isNotEmpty() && $ownersList->count() > 1) {
                $ownersListWithMinCountNotDoneTasks = $this->taskRepository->findUserWithMinCountTasks($ownersList->pluck('id')->toArray(), $this->taskStatusesService->getStatusCodesByCategory(TaskStatuses::STATUS_CATEGORY_NOT_DONE, $companyId));
                $owners[$positionName] = $ownersListWithMinCountNotDoneTasks->count() ? $ownersListWithMinCountNotDoneTasks->sortBy('tasks_count')->first()->owner_id : $ownersList->random()->user_id;
            }
        }

        return $owners;
    }
    /**
     * @param $positionId
     * @param $companyId
     * @param $facilityId
     * @return array
     */
    public function getLeastTaskUser($positionId, $facilityId, $companyId) {
        $ownersList = $this->facilityUserService->getUsersByPositionForFacility($facilityId, null, $positionId);
        $ownersListWithMinCountNotDoneTasks = $this->taskRepository->findUserWithMinCountTasks($ownersList->pluck('id')->toArray(), $this->taskStatusesService->getStatusCodesByCategory(TaskStatuses::STATUS_CATEGORY_NOT_DONE, $companyId));
            $leastTaskCounts = $ownersListWithMinCountNotDoneTasks->count();
            $randomUser = $ownersList->random();
            $randomUser['task_count'] = 0;
        return  $leastTaskCounts ? $ownersListWithMinCountNotDoneTasks->sortBy('tasks_count')->first() : $randomUser;
    }

//    /**
//     * @param $companyId
//     * @param $facilityId
//     * @return array
//     */
//    public function getPotentialOwnersByFacility($companyId, $facilityId)
//    {
//        $owners = [];
//
//        $mainAdmin = $this->userService->getMainAdmin($companyId);
//        $owners['admin'] = $mainAdmin ? $mainAdmin->user_id : Company::find($companyId)->admins()->first()->user_id;
//
//        $ownersList = $this->facilityUserService->getUsersByPositionForFacility($facilityId, Position::POSITION_BOM);
//        !$ownersList->count() ? : $owners[Position::POSITION_BOM] = $ownersList->random()->user_id;
//
//        $ownersList = $this->facilityUserService->getUsersByPositionForFacility($facilityId, Position::POSITION_BILLER);
//        if($ownersList->count()){
//            $ownersListWithMinCountNotDoneTasks = $this->taskRepository->findUserWithMinCountTasks($ownersList->pluck('id')->toArray(), $this->taskStatusesService->getStatusCodesByCategory(TaskStatuses::STATUS_CATEGORY_NOT_DONE));
//            $owners[Position::POSITION_BILLER] = $ownersListWithMinCountNotDoneTasks->count() ? $ownersListWithMinCountNotDoneTasks->sortBy('tasks_count')->first()->owner_id : $ownersList->random()->user_id;
//        }
//
//        return $owners;
//
//    }

    /**
     * @param $taskRules
     */
    private function getTaskOwner($taskRules)
    {
        if(!Arr::has($taskRules, 'positions') && !Arr::has($taskRules, 'emails') && !Arr::has($taskRules, 'owner_id') && is_array($taskRules) && count($taskRules)){
            $taskRules = $this->checkSimpleRules($taskRules);
            $taskRules = $this->checkSimpleRules($taskRules);
            $taskRules = $this->checkSimpleRules($taskRules);
            $this->getTaskOwner($taskRules);
        } else {
            $this->taskOwnersData = $taskRules;
        }
    }

    /**
     * @param $rules
     * @return array|bool|mixed
     */
    private function checkSimpleRules($rules)
    {
        if(is_array($rules) && count($rules) > 0 && !Arr::has($rules, 'than')){
             if (!Arr::has($rules, 'if') &&  Arr::has( $rules,'conditions') && (count(array_filter($rules['conditions'], function ($item){ return is_bool($item);})) == count($rules['conditions']))){
                if(count($rules['conditions']) > 0 ) {
                    return $this->checkNestedRule($rules) ?  $rules['then'] : false;
                }
                elseif(count($rules['conditions']) == 0 ){
                    return $rules['then'];
                }
            }
            elseif(Arr::has($rules, 'column')){
                return $this->checkRule($rules);
            }
            elseif(Arr::has($rules, 'if') && Arr::has( $rules,'conditions') && count($rules['conditions']) > 0 && (count(array_filter($rules['conditions'], function ($item){ return is_bool($item);})) == count($rules['conditions'])) && !$this->checkNestedRule($rules)){
                 return false;
            }
            elseif (!Arr::has($rules, 'if') &&  !Arr::has( $rules,'conditions') && count($rules) > 1 && (count(array_filter($rules, function ($item){ return is_bool($item);})) == (count($rules)-1))) {
                $rules = array_filter($rules, function ($item){ return !is_bool($item);});
                $rules = array_shift($rules);
                return $rules;
            }
            elseif (Arr::has($rules, 'if') &&  is_array($rules['if']) && !$this->isAssoc($rules['if']) && (count(array_filter($rules['if'], function ($item){ return is_bool($item);})) == (count($rules['if'])))){
                 unset($rules['if']);
            }
            elseif (Arr::has($rules, 'if') &&  is_array($rules['if']) && $this->isAssoc($rules['if']) && count($rules['if']) == 1 && (Arr::has( $rules['if'],'emails') || Arr::has( $rules['if'],'positions'))) {
                 return $rules['if'];
            }
            elseif (is_array($rules) && count($rules) >= 1 && !$this->isAssoc($rules) && is_array($rules[0]) && $this->isAssoc($rules[0])  && (Arr::has( $rules[0],'emails') || Arr::has( $rules[0],'positions'))) {
                return $rules[0];
            }
            elseif (Arr::has($rules, 'if') &&  is_array($rules['if']) && $this->isAssoc($rules['if']) && count($rules['if']) == 1 && (Arr::has( $rules['if'],'owner_id') )) {
                if (!empty($rules['if']['owner_id'][0])) {
                    $functionName = $rules['if']['owner_id'][0];
                    $owner = call_user_func(
                        ['App\Managers\TemplateRuleManager', $functionName],
                        $this->templateId ?? null,
                        $this->workflowId ?? null,
                        $this->task_owner_rule_id ?? null,
                    );
                    $rules[0]['owner_id'] = [];
                    if ($owner) {
                        /* 'owner_id' and 'rule' and 'id' are replaced in App/Managers/TemplateRuleManager.php */
                        $rules[0]['owner_id'] = [
                            'type' => $owner['owner_type'] ?? null,
                            'owner_id' => $owner['owner_id'] ?? null,
                            'rule' => $owner['rule'] ?? null,
                            'id' => $owner['id'] ?? null,
                        ];
                    }
                    return $rules[0];
                }
                return null;
            }
            else {
                return array_map(array(&$this, 'checkSimpleRules'), $rules);
            }

        }
        return $rules;
    }

    /**
     * @param $array
     * @return bool
     */
    private function isAssoc($array)
    {
        if(!is_array($array)){
            return false;
        }
        $keys = array_keys($array);
        return $keys !== array_keys($keys);
    }

    /**
     * @param $rule
     * @return bool|mixed
     */
    private function checkNestedRule($rule)
    {
        $state = $rule['conditions'][0];
        foreach ($rule['conditions'] as $key => $item) {
            if($key > 0 && $rule['rule'] == "AND") {
                $state = $state && $item ? true : false;
            } elseif ($key > 0 && $rule['rule'] == "OR"){
                $state = $state || $item ? true : false;
            }
        }
        return $state;
    }

    /**
     * @param $rule
     * @return bool
     */
    private function checkRule($rule)
    {
        if(Arr::has($rule, 'column')){
            switch ($rule['column']){
                case 'facility_code':
                    $value = isset($this->taskData['facility']) && $this->taskData['facility']
                    ? $this->taskData['facility']->code
                    : null;
                    break;
                case 'payer_type':
                    $value = isset($this->taskData['balance']) && $this->taskData['balance'] && isset($this->taskData['balance']->payer) && isset($this->taskData['balance']->payer->type) ? $this->taskData['balance']->payer->type->name : null;
                    break;
                case 'payer_desc':
                    $value = isset($this->taskData['balance']) && $this->taskData['balance']
                    ? $this->taskData['balance']->payer->desc
                    : null;
                    break;
                default:
                    dump($rule);
                    break;
            }
            if($rule['rule'] == "OR" && $rule['equal'] == "=") {
                return in_array($value, $rule['values']);
            }
            elseif($rule['rule'] == "AND" && $rule['equal'] == "!=") {
                return !in_array($value, $rule['values']);
            }
            else {
                dump($rule);
            }
        }
    }

    /**
     * @param $taskOld
     * @param $task
     * @param $request
     */
    public function writeLog($taskOld, $task, $request = [])
    {
        $data = [];

        if($taskOld !== Null){
            foreach ($request as $key => $value){
                $item = [];
                switch ($key) {
                    case 'owner_id':
                        if( $taskOld->owner_id != $task->owner_id ){
                            $ownerOld = User::withTrashed()->firstWhere('id', $taskOld->owner_id);
                            $item = [
                                'event' => Log::EVENT_OWNER,
                                'detail' => $ownerOld->first_name . ' ' . $ownerOld->last_name . '  --> ' . $task->owner->first_name . ' ' . $task->owner->last_name,
                            ];
                        }
                        break;
                    case 'due_date' :
                        if( $taskOld->due_date !=  $task->due_date ){
                            $item = [
                                'event' => Log::EVENT_DUE_DATE,
                                'detail' => $taskOld->due_date.'-->'.$task->due_date,
                            ];
                        }
                        break;
                    case 'status' :
                        if( $taskOld->status != $task->status ){
                            $item = [
                                'event' => Log::EVENT_STATUS,
                                'detail' => $taskOld->status.'-->'.$task->status,
                            ];
                        }
                        break;
                    case 'delete' :
                        $item = [
                            'event' => Log::EVENT_DELETE,
                            'detail' => 'Task was deleted',
                        ];
                        break;
                }
                if(count($item)){
                    $item['user_id'] = Auth::user()->id;
                    array_push($data, $item);
                }
            }
        } else {

            $detail = Auth::user()->first_name === 'System' && Auth::user()->email == ''? 'Automatically triggered by the import of a file from your practice software.' : 'Created by '. Auth::user()->first_name.' '.Auth::user()->last_name;
            if($this->getNotNeededStatus()){
                $detail = "Task ".$task['name']." was created because it was added to the Workflow Template. The status of this Task was automatically set to [Not needed] because the creator of this Task decided that it should not be relevant to Workflows already in progress (like this one).";
            }
            $item = [
                'event' => Log::EVENT_CREATE,
                'detail' => $detail,
                'user_id' => $this->systemUserId ? $this->systemUserId : Auth::user()->id
            ];

            if($this->getAdditionalTaskData()){
                $item['additional'] = json_encode($this->getAdditionalTaskData());
            }
            array_push($data, $item);
        }
        count($data) ? $task->logs()->createMany($data) : null;
    }

    /**
     * @param array $filters
     * @return mixed
     */
    public function taskNotDoneBalanceTotal($filters = [])
    {

        $taskNotDoneBalanceTotal =  $this->taskRepository->tasksBalanceTotal($filters, $this->taskStatusesService->getStatusCodesByCategory(TaskStatuses::STATUS_CATEGORY_NOT_DONE));
        $totalSum = $taskNotDoneBalanceTotal->sum('total');
        data_set($taskNotDoneBalanceTotal, '*.totalSum',  $totalSum);
        return $taskNotDoneBalanceTotal;
    }

    /**
     * @param array $filters
     * @return mixed
     */
    public function taskNotDoneBalanceTotalDetailed($filters = [])
    {
        $taskNotDoneBalanceTotal =  $this->taskRepository->taskNotDoneBalanceTotalDetailed($filters, $this->taskStatusesService->getStatusCodesByCategory(TaskStatuses::STATUS_CATEGORY_NOT_DONE));
        return $taskNotDoneBalanceTotal;
    }

    /**
     * @param array $filters
     * @return mixed
     */
    public function taskIncompletePerStaffBalancesTotal($filters = [])
    {
        $taskIncompletePerStaffCount = collect();
        $countActiveTasksPerBalances = $this->taskRepository->countActiveTasksPerBalances($filters);
        $statusesNotDoneCodes = $this->taskStatusesService->getStatusCodesByCategory(TaskStatuses::STATUS_CATEGORY_NOT_DONE);

        $countTaskIncompleteOverduePerStaffBalances = $this->taskRepository->countTaskIncompletePerStaffBalances($filters, 'overdue', $statusesNotDoneCodes)->groupBy('owner_id');
        $countTaskIncompleteOverduePerStaffBalances->map(function ($user) use($countActiveTasksPerBalances, &$taskIncompletePerStaffCount) {
            $data = (object)[
                'owner_id' => $user->first()->owner_id,
                'first_name' =>  $user->first()->first_name,
                'last_name' => $user->first()->last_name,
                'count_overdue' => 0,
                'total_overdue' =>  0,
                'count_ontime' => 0,
                'total_ontime' =>  0,
                'total' =>  0
            ];

            $user->map(function ($userBalance) use($countActiveTasksPerBalances, &$data ) {
                $data->count_overdue = $data->count_overdue + $userBalance->tasks_count;
                $balance = $countActiveTasksPerBalances->firstWhere('balance_id',$userBalance->balance_id);
                $data->total_overdue = $data->total_overdue + ($balance->balance_total / $balance->tasks_count)*$userBalance->tasks_count;
                $data->total = $data->total_overdue;
            });
            $taskIncompletePerStaffCount->push($data);
        });


        $countTaskIncompleteOntimePerStaffBalances = $this->taskRepository->countTaskIncompletePerStaffBalances($filters, 'ontime', $statusesNotDoneCodes)->groupBy('owner_id');
        $countTaskIncompleteOntimePerStaffBalances->map(function ($user) use($countActiveTasksPerBalances, &$taskIncompletePerStaffCount) {
            $data = (object)[
                'owner_id' => $user->first()->owner_id,
                'first_name' =>  $user->first()->first_name,
                'last_name' => $user->first()->last_name,
                'count_overdue' => 0,
                'total_overdue' =>  0,
                'count_ontime' => 0,
                'total_ontime' =>  0,
                'total' =>  0
            ];

            $user->map(function ($userBalance) use($countActiveTasksPerBalances, &$data ) {
                $data->count_ontime = $data->count_ontime + $userBalance->tasks_count;
                $balance = $countActiveTasksPerBalances->firstWhere('balance_id',$userBalance->balance_id);
                $data->total_ontime = $data->total_ontime + ($balance->balance_total / $balance->tasks_count)*$userBalance->tasks_count;
                $data->total = $data->total_ontime;
            });

            if($taskIncompletePerStaffCount->where('owner_id',$data->owner_id)->count()){
                $taskIncompletePerStaffCount->where('owner_id',$data->owner_id)->first()->count_ontime = $data->count_ontime;
                $taskIncompletePerStaffCount->where('owner_id',$data->owner_id)->first()->total_ontime = $data->total_ontime;
                $taskIncompletePerStaffCount->where('owner_id',$data->owner_id)->first()->total += $data->total;
            }else{
                $taskIncompletePerStaffCount->push($data);
            }
        });
        $totalSum = $taskIncompletePerStaffCount->sum('total');
        data_set($taskIncompletePerStaffCount, '*.totalSum',  $totalSum);
        return $taskIncompletePerStaffCount->sortByDesc('total');
    }

    /**
     * @param array $filters
     * @return Collection
     */
    public function incompleteTasksPerStaff($filters = [])
    {
        $data = collect();

        $taskIncompletePerStaffBalancesTotal = $this->taskIncompletePerStaffBalancesTotal($filters);
        $taskIncompletePerStaffBalancesTotal->map(function ($item) use( &$data) {
            $item->count_ontime = 0;
            $item->count_overdue = 0;
            $data->push($item);
        });

        $taskIncompleteCountPerStaff = $this->taskIncompleteCountPerStaff($filters);
        $taskIncompleteCountPerStaff->map(function ($item) use( &$data) {
            if($data->where('owner_id', $item->owner_id)->count()){
                $data->where('owner_id', $item->owner_id)->first()->count_ontime = $item->count_ontime;
                $data->where('owner_id', $item->owner_id)->first()->count_overdue = $item->count_overdue;
            } else {
                $item->total_overdue = 0;
                $item->total_ontime = 0;
                $item->total = 0;
                $item->totalSum = 0;
                $data->push($item);
            }
        });
        return $data;
    }

    /**
     * @param array $filters
     * @return mixed
     */
    public function taskIncompleteCountPerStaff($filters = [])
    {
        $taskIncompletePerStaffCount = collect();
        $statusesNotDoneCodes = $this->taskStatusesService->getStatusCodesByCategory(TaskStatuses::STATUS_CATEGORY_NOT_DONE);

        $countTaskIncompleteOverduePerStaff = $this->taskRepository->countTaskPerStaff($filters, 'overdue', $statusesNotDoneCodes);
        $countTaskIncompleteOverduePerStaff->map(function ($item) use( &$taskIncompletePerStaffCount) {
            $item->count_ontime = 0;
            $taskIncompletePerStaffCount->push($item);
        });


        $countTaskIncompleteOntimePerStaff = $this->taskRepository->countTaskPerStaff($filters, 'ontime', $statusesNotDoneCodes);
        $countTaskIncompleteOntimePerStaff->map(function ($item) use( &$taskIncompletePerStaffCount) {
            if($taskIncompletePerStaffCount->where('owner_id',$item->owner_id)->count()){
                $taskIncompletePerStaffCount->where('owner_id',$item->owner_id)->first()->count_ontime = $item->count_ontime;
            }else{
                $item->count_overdue = 0;
                $taskIncompletePerStaffCount->push($item);
            }
        });

        return $taskIncompletePerStaffCount->sortByDesc('count_ontime');
    }

    /**
     * @param $task
     * @return mixed
     */
    public function taskWatched($task)
    {
        $badge = $this->updateBadgeUserField($task->badge, 'Task Notes');
        $task->update(['badge' => $badge]);
        return Task::find($task->id);
    }

    /**
     * @param $task
     * @param $data
     * @return JsonResponse
     */
    public function taskUpdate($task, $data)
    {

        try {
            $taskOld = $task->replicate();
            $user = auth()->user();
            DB::transaction(function () use($data, $task, $taskOld, $user) {
                // Update snooze time to prevent Status update modal
                $redisKey = "snooze-{$user->id}-{$user->company_id}";
                if(isset($data['snooze'])) {
                    $snooze = $data['snooze'];
                    Redis::set($redisKey, $snooze);
                }
                $task->update($data);
                $task = Task::find($task->id);
                $this->writeLog($taskOld, $task, $data);
                $userTimezone = request()->header('timezone');
                Arr::has( $data,'note_date') ? ($this->noteDate = Carbon::parse($data['note_date']."  $userTimezone")->timezone(config('app.timezone'))) : Null;
                !Arr::has( $data,'note') ? : $this->createTaskNote($task, $data['note']);
                /*
                *Call Task Trigger Rul so when any status changed for any workflow
                *It should check task trigger rules
                */
                $this->getTemplateTasks($task->workflow_id);
                try {
                    $this->taskTriggerTemplateRuleService->taskTriggerByWorkflow($task->workflow_id);
                }
                catch(Exception $e){dd($e);}
            });
            if($taskOld->owner_id != $task->owner_id) {
                (new TaskAssignedNotification())->toMail($task);
            }

            $countTasksWorkingAndStuck = $task->workflow ? $task->workflow->tasks()->whereIn('status',[1,2])
                ->where('state', '=', Task::STATE_ACTIVE)
                ->count() : 0;
            // If all Tasks were marked ‘Done’ or ‘Not needed’ create a new log register
            if (
                $task->workflow &&
                $countTasksWorkingAndStuck == 0 &&
                isset($data['status']) &&
                ($data['status'] == 3 || $data['status'] == 4)
            ) {
                $this->workflowLogService->createNewWorkflowLog(
                    $task->workflow->id,
                    WorkflowLog::EVENT_DONE
                );                
            }

            // call recurring task service only when status is 3 or 4
            if (isset($data['status']) && ($data['status'] == 3 || $data['status'] == 4)) {
                $taskRecurringService = app(TaskRecurringService::class);
                $taskRecurringService->createTaskRecurring($task);
            }
            \Illuminate\Support\Facades\Log::info("Task - update for task id {$task->id} at {$user->company?->name} ({$user->company?->external_id}) by {$user->email}");
            return response()->json(['message' => __('success.task_updated')],200);
        } catch (Exception $e) {
            \Illuminate\Support\Facades\Log::error("Task - update - Error - ".$e->getMessage(), ['task_id' => $task->id]);
            return preg_match('/parameter is not a valid address. please check documentation\b/', json_encode($e->getMessage())) ?
                response()->json(['message' => __('success.task_updated').' '.trans_choice('warning.send_email', 1)],200) :
                response()->json(['message' => $e->getMessage()], $e->getCode());
        }
    }

    private function getTemplateTasks($workflowId)
    {
        $tasks = $this->getWorkflowTaskTriggerTemplateRule($workflowId);

        foreach ($tasks as $triggerTask) {
            $workflow = Workflow::find($triggerTask->workflow_id);
            if (!$workflow) continue;
            $triggerRuleMatched = $this->taskTriggerTemplateRuleService
                ->taskTriggerRulesMatch(null, $workflow, $triggerTask->trigger_rules);

            if ($triggerRuleMatched['status']) {
                $this->checkTaskDeletedStatus($workflow->id, $triggerTask->id);
            }
        }
    }

    private function getWorkflowTaskTriggerTemplateRule($workflowId)
    {
        return TaskTriggerTemplateRule::withTrashed()
            ->select(
                'task_trigger_template_rule.task_id',
                'task_trigger_template_rule.workflow_id',
                'task_trigger_template_rule.task_details',
                'task_template.*'
            )
            ->from('task_trigger_template_rule')
            ->join('task_templates as task_template', 'task_trigger_template_rule.task_id', '=', 'task_template.id')
            ->join('workflows', 'task_trigger_template_rule.workflow_id', '=', 'workflows.id')
            ->whereNull('workflows.deleted_at')
            ->whereNull('task_template.deleted_at')
            ->where('task_trigger_template_rule.workflow_id', $workflowId)
            ->get();
    }

    public function getSystemUser()
    {
        return User::where('first_name', 'System')
            ->whereNull('email')
            ->whereNull('phone')
            ->first();
    }

    private function checkTaskDeletedStatus($workflowId, $taskTemplateId)
    {
        $existingTask = Task::withTrashed()
            ->where('workflow_id', $workflowId)
            ->where('task_template_id', $taskTemplateId)
            ->get();

        $activeTask = $existingTask->firstWhere('deleted_at', null);
        if ($activeTask) {
            return; // do not allow a Task to be retriggered if it’s not deleted AW-4583
        }

        $trashedRule = TaskTriggerTemplateRule::onlyTrashed()
            ->where('workflow_id', $workflowId)
            ->where('task_id', $taskTemplateId)
            ->first();

        if ($trashedRule) {
            $trashedRule->update(['deleted_at' => null]);
        }
    }

    private function getTaskAssociation($bucket_name) {
        if(!$bucket_name) {
            return null;
        }
        if ($bucket_name === 'current') {
            return 'Bucket Current';
        }
        return collect(explode('_', $bucket_name))
            ->map(fn($word) => ucfirst($word))
            ->implode(' ');
    }

    public function getAssociation($taskDetails, $bucketNameCurrent) {
        return $bucketNameCurrent
            ? $this->getTaskAssociation($bucketNameCurrent)
            : ($taskDetails->association_label ?? null);
    }
    public function getOwnerId($workflow, $facilityId, $taskId)
    {
        $taskTemplate = TaskTemplate::find($taskId);
        if (!$taskTemplate) {
            return null;
        }
        $owners = $this->getOwnersByPositionInFacility($workflow->company_id, $facilityId);
        if (empty($owners)) {
            return null;
        }
        return $this->getOwnerByPosition($workflow, $facilityId, $taskTemplate, $owners);
    }
    public function getBucketName($taskDetails, $bucket) {
        return $bucket ? ($bucket->bucket_name_current ?? null) : null;
    }
    /**
     * @param $task
     * @param $noteStr
     */
    public function createTaskNote($task, $noteStr ,$taskId = null)
    {
        if($this->noteDate){
            $this->noteService->setNoteDate($this->noteDate);
        }
        $note = $this->noteService->createNote($task, $noteStr,$taskId);
        $user = auth()->user();
        \Illuminate\Support\Facades\Log::info("Task - Note - Create a note for task id {$task->id} at {$user->company?->name} ({$user->company?->external_id}) by {$user->email}");
        if($note){
            $badge = $this->updateBadgeField($task->badge, 'Task Notes', $note, $task->id);
            $task->update(['badge' => $badge]);
            if($task->balance){
                $badge = $this->updateBalanceBadgeField($task->balance, $task->balance->badges,'Task Notes', $note);
                $task->balance->badges->update($badge->toArray());
            }
        }
        $mentionService = new MentionNoteService($note, true);
    }

    /**
     * @param $filters
     * @return Collection
     */
    public function countTasksByUsers($filters = [])
    {
        Arr::has($filters, 'statuses') ? : $filters['statuses'] = $this->taskStatusesService->getStatusCodesByCategory(TaskStatuses::STATUS_CATEGORY_DONE);
//        !Arr::has($filters, 'roles') ? $filters['roles'] = [Role::ROLE_STAFF] : null;
        !Arr::has($filters, 'period') ? $filters['period'] = 'week' : null;
        $filters = $this->prepareFilters($filters);
        $max_count = 0;
        $users = $this->userService->getUsers($filters);
        $periods = collect();

        switch ($filters['period']){
            case 'week':
                for ($i = 0; $i < 12; $i++){
                    $i==0 ? $filters['period'] = [Carbon::now()->startOfWeek()->toDateString(), Carbon::now()->endOfWeek()->toDateString()] :
                        $filters['period'] = [Carbon::now()->startOfWeek()->subWeek($i)->toDateString(), Carbon::now()->endOfWeek()->subWeek($i)->toDateString()];
                    $periods->push($this->taskRepository->countTasksByUsers($filters));
                }
                break;

            case 'month':
                for ($i = 0; $i < 12; $i++){
                    $i==0 ? $filters['period'] = [Carbon::now()->startOfMonth()->toDateString(), Carbon::now()->endOfMonth()->toDateString()] :
                        $filters['period'] = [Carbon::now()->startOfMonth()->subMonth($i)->toDateString(), Carbon::now()->endOfMonth()->subMonth($i)->toDateString()];
                    $periods->push($this->taskRepository->countTasksByUsers($filters));
                }
                break;
        }

        $periods->each(function($period, $key) use($users, &$max_count){
            $users->each(function ($user) use($period, $key, &$max_count){
                $record = false;
                $period->search(function ($item) use($user, &$record){$item->owner_id != $user->id ? : $record = $item;});
                $user->count_tasks ? : $user->count_tasks = (object)['total' => 0];
                if($record){
                    $user->count_tasks->{'period_'.$key} = $record->count;
                    $user->count_tasks->total += $record->count;
                    $max_count = $record->count > $max_count ? $record->count : $max_count;
                } else {
                    $user->count_tasks->{'period_'.$key} = 0;
                }
            });
        });
//        $users = $users->filter(function ($user){return $user->count_tasks->total > 0;});

        data_set($users, '*.count_tasks.max_count', $max_count);
        return $users->sortByDesc('count_tasks.total');
    }
    /**
     * @param array $filters
     * @return mixed
     */
    public function completedTasksByStaff($filters = [])
    {
        $filters['states'] = [Task::STATE_ARCHIVE];
        $filters['statuses'] = $this->taskStatusesService->getStatusCodesByCategory(TaskStatuses::STATUS_CATEGORY_DONE);

        return $this->taskRepository->completedTasksByStaff($filters);
    }
    public function getTasksWithAdditionalData($filters, $balanceService)
    {
        $tasks = $this->getTasks($filters);

        if(is_a($tasks['data'], 'Illuminate\Pagination\LengthAwarePaginator') || is_a($tasks['data'], 'Illuminate\Support\Collection')){
            $tasks['data'] = $tasks['data']->toArray();
        }

        if ($tasks['total'] > 0) {
            $balances = Balance::find(array_unique(array_column($tasks['data'], 'balance_id')));
            if ($balances) {
                foreach ($tasks['data'] as $task) {
                    $taskCurrent = $balances->find($task->balance_id);
                    if ($taskCurrent) {
                        $notes = $balanceService->getBalanceInfo($taskCurrent, ['categories' => ['EMR Notes', 'Balance Notes', 'Resident Notes', 'Bucket Notes']]);
                        $task->notes = $notes->take(3);
                        $task->bucket_details = $taskCurrent->bucketDetails ?? null;
                    } else {
                        $task->notes = null;
                        $task->bucket_details = null;
                    }
                };
            }
        }
        return $tasks;
    }

    /**
     * @param TaskStatus
     * @return status
     */
    public function setNotNeededStatus($status)
    {
        if($status){
            $this->defaultTaskStatus = $status;
        }
    }
    /**
     * @param TaskStatus
     * @return status
     */
    public function getNotNeededStatus()
    {
        return $this->defaultTaskStatus;
    }
    /**
     * @param AdditionalData
     */
    public function setAdditionalTaskData($data)
    {
        $this->taskAdditionalData = $data;
    }
    /**
     * @param AdditionalData
     */
    public function prepareAdditionalTaskData($attach, $type, $period = null)
    {

        switch($attach){
            case WorkflowTemplate::ATTACHED_TO_BUCKET:
                $data = ['details' => 'associated with the Bucket'];
                if($period){
                    $data['period'] = $period;
                }
                $this->setAdditionalTaskData($data);
                break;
            case WorkflowTemplate::ATTACHED_TO_BALANCE:
                $this->setAdditionalTaskData(['details' => 'associated with the Balance']);
                break;
            case WorkflowTemplate::ATTACHED_TO_RESIDENT:
                $this->setAdditionalTaskData(['details' => 'associated with the Patient']);
                break;
            case WorkflowTemplate::ATTACHED_TO_FACILITY:
                $this->setAdditionalTaskData(['details' => 'associated with the Facility']);
                break;
            case WorkflowTemplate::ATTACHED_TO_PAYER:
                $this->setAdditionalTaskData(['details' => 'associated with the Payer']);
                break;
            case WorkflowTemplate::ATTACHED_TO_PAYERTYPE:
                $this->setAdditionalTaskData(['details' => 'associated with the Payer Type']);
                break;
            case WorkflowTemplate::ATTACHED_TO_STAFF:
                $this->setAdditionalTaskData(['details' => 'associated with the Employee']);
                break;
            case WorkflowTemplate::ATTACHED_TO_COMPANY:
                $this->setAdditionalTaskData(['details' => 'associated with the Company']);
                break;

        }
    }
    /**
     * @return AdditionalData
     */
    public function getAdditionalTaskData()
    {
        return $this->taskAdditionalData;
    }

    public function getTaskInfo($task, $filters = [])
    {
        $balance = null;
        $company = Company::where('id', auth()->user()->company_id)->first();
        $taskInfo = collect();
        $categories = !empty($filters) && Arr::has($filters, 'categories') ? $filters['categories'] : [];

        if (in_array('Task Notes', $categories) && !in_array('WorkflowTaskNotes', $categories)) {
            $task->notes()->each(function ($item) use ($taskInfo, $filters) {
                $passFilter = true;
                if (Arr::has($filters, 'search')) {
                    if (!str_contains($item->message, $filters['search'])) {
                        $passFilter = false;
                    }
                }
                if ($passFilter) {
                    $item->category = 'Task Notes';
                    $taskInfo->push($item);
                    if(!is_null($item->task_id)) {
                        // task notes with due date: task_id will only be their if
                        // there is due date added or edited don't change it to notable_id
                        $taskLogs = Log::where('task_id', $item->task_id)->get();
                        if($taskLogs->isNotEmpty()) {
                            foreach($taskLogs as $log) {
                                $log->category = 'Task Logs';
                                $taskInfo->push($log);
                            }
                        }
                    }
                }
            });
        }

        if($task->workflow && $task->workflow->id && in_array('WorkflowTaskNotes', $categories)) {
            $taskNotes = Note::select('notes.*')
            ->join('tasks', 'notes.notable_id', '=', 'tasks.id')
            ->where('tasks.workflow_id', $task->workflow->id)
            ->whereNull('tasks.deleted_at')
            ->where('notes.notable_type', 'App\Models\Task');

            if (Arr::has($filters, 'search')) {
                $chars = array("&", ",", "~", "!", "$", "'");
                $string_string = str_replace($chars, "", $filters['search']);
                $taskNotes
                    ->select('users.id', 'users.first_name', 'users.last_name', 'notes.*')
                    ->join('users', 'users.id', '=', 'notes.user_id')
                    ->where(function ($notes) use ($string_string) {
                        $notes->where('message', 'like', '%' . $string_string . '%')
                            ->orWhere('users.first_name', 'like', '%' . $string_string . '%')
                            ->orWhere('users.last_name', 'like', '%' . $string_string . '%');
                    })
                    ->distinct()->get();
            } else {
                $taskNotes = $taskNotes->get();
            }
            $taskNotes->each(function ($item) use ($taskInfo) {
                $item->category = 'Task Notes';
                $item->created_by = $item->user_id ? $item->user->first_name . ' ' . $item->user->last_name : null;
                $taskInfo->push($item);
            });
        }

        if ($task->balance_id && in_array('Balance Notes', $categories)) {
            $balancesNotes = $this->noteRepository->notesByBalances([$task->balance_id], Arr::has($filters, 'search') ? $filters['search'] : null);
            $balancesNotes->each(function ($item) use ($taskInfo) {
                $item->category = 'Balance Notes';
                $item->created_by = $item->user_id ? $item->first_name . ' ' . $item->last_name : null;
                $taskInfo->push($item);
            });
        }

        if ($task->balance_id && in_array('Bucket Notes', $categories)) {
            $balanceBucketNotes = BucketNotes::where('balance_id', $task->balance_id)->with('user');
            if (Arr::has($filters, 'search')) {
                $chars = array("&", ",", "~", "!", "$", "'");
                $string_string = str_replace($chars, "", $filters['search']);
                $balanceBucketNotes
                    ->select('users.id', 'users.first_name', 'users.last_name', 'bucket_notes.*')
                    ->join('users', 'users.id', '=', 'bucket_notes.user_id')
                    ->where(function ($notes) use ($string_string) {
                        $notes->where('note', 'like', '%' . $string_string . '%')
                            ->orWhere('bucket_balance', 'like', '%' . $string_string . '%')
                            ->orWhere('users.first_name', 'like', '%' . $string_string . '%')
                            ->orWhere('users.last_name', 'like', '%' . $string_string . '%')
                            ->orWhere('bucket_name_current', 'like', '%' . $string_string . '%')
                            ->orWhereRaw("CONCAT(DATE_FORMAT(bucket_notes.bucket_date, '%b'), ' ', DATE_FORMAT(bucket_notes.bucket_date, '%y')) LIKE ?", ['%' . $string_string . '%']);
                    })
                    ->distinct()->get();
            } else {
                $balanceBucketNotes = $balanceBucketNotes->get();
            }
            $balanceBucketNotes->each(function ($item) use ($taskInfo) {
                $item->category = 'Bucket Notes';
                $item->created_by = $item->user_id ? $item->user->first_name . ' ' . $item->user->last_name : null;
                $taskInfo->push($item);
            });
        }

        if(in_array('Bucket attachments', $categories) || in_array('Balance attachments', $categories) || in_array('Bucket logs', $categories)){
            $balance = Balance::find($task->balance_id);
        }

        if ($balance && in_array('Bucket attachments', $categories)) {
            AttachFileService::getBucketNotes($taskInfo, $balance, $filters, Arr::has($filters, 'search') ? $filters['search'] : '');
        }

        if ($balance && in_array('Balance attachments', $categories)) {
            AttachFileService::getBalanceNotes($taskInfo, $balance, $filters, Arr::has($filters, 'search') ? $filters['search'] : '');
        }

        if ($balance && in_array('Bucket logs', $categories)) {
            $colorLogs = $balance->colorLogs();
            if (Arr::has($filters, 'search')) {
                $chars = array("&", ",", "~", "!", "$", "'");
                $string_string = str_replace($chars, "", $filters['search']);
                $colorLogs->where(function ($colorLog) use ($string_string) {
                    $colorLog->where('description', 'like', "%{$string_string}%")
                        ->orWhereRaw("additional_data->>'$.bucket_balance' LIKE ?", [$string_string . '%'])
                        ->orWhereRaw("CONCAT(DATE_FORMAT(additional_data->>'$.bucket_date', '%b'), ' ', DATE_FORMAT(additional_data->>'$.bucket_date', '%y')) LIKE ?", ['%' . $string_string . '%']);
                })->get();
            } else {
                $colorLogs->get();
            }
            $colorLogs->each(function ($item) use ($taskInfo, $company) {
                $item->category = 'Bucket logs';
                $item->additional_data = $this->getBucketDate($item, $company);
                $item->created_by = $item->user_id ? $item->user->first_name . ' ' . $item->user->last_name : null;
                $taskInfo->push($item);
            });
        }

        if ($task->resident_id && in_array('Resident Notes', $categories)) {
            $residentNotes = $this->noteRepository->notesByResidents([$task->resident_id], Arr::has($filters, 'search') ? $filters['search'] : null);
            $residentNotes->each(function ($item) use ($taskInfo) {
                $item->category = 'Resident Notes';
                $item->created_by = $item->user_id !== null ? $item->first_name . ' ' . $item->last_name : NULL;
                $item->note_type = $item->note_type ? $item->note_type." (from the EMR) " : 'Patient Notes';
                $taskInfo->push($item);
            });
        }

        if ($task->balance_id && in_array('EMR Notes', $categories)) {
            $notes = $this->noteEMRRepository->searchBy($task->resident_id, $task->balance_id, Arr::get($filters, 'search'));
            $notes->each(function ($item) use ($taskInfo) {
                $item->category = 'EMR Notes';
                $item->created_at = $item->date;
                $item->isDeleted ??= null;
                $taskInfo->push($item);
            });
        }

        if ($task->workflow && $task->workflow->id && in_array('Workflow logs', $categories)) {
            $search = Arr::get($filters, 'search');
            $workflow_template_id = $task->workflow->workflow_template_id;
            $workflow_template = WorkflowTemplate::find($workflow_template_id);
            $workflowLogs = null;
            $logType = '';
            if($workflow_template){
                switch($workflow_template->attached_to){
                    case WorkflowTemplate::ATTACHED_TO_BALANCE:
                        $logType = 'Balance';
                        $workflowLogs = $this->workflowLogService->getBalanceLogs($task->resident_id, $task->balance_id);
                        break;
                    case WorkflowTemplate::ATTACHED_TO_RESIDENT:
                        $logType = 'Resident';
                        $workflowLogs = $this->workflowLogService->getByResidentId($task->resident_id, $task->workflow->id);
                        break;
                    case WorkflowTemplate::ATTACHED_TO_BUCKET:
                        $logType = 'Bucket';
                        $workflowLogs = $this->workflowLogService->getBucketLogs($task->resident_id, $task->bucket_name_current, $task->balance_id);
                        break;
                }
                if($workflowLogs){
                    $searchLower = strtolower($search);
                    $workflowLogs->each(function ($item) use ($taskInfo, $searchLower, $logType) {
                        $typeDetailsLower = strtolower($item->type_details);
                        $nameLower = strtolower($item->name);
                        if (strpos($typeDetailsLower, $searchLower) !== false || strpos($nameLower, $searchLower) !== false) {
                            $item->category = 'Workflow logs';
                            $item->id = null;
                            $item->bucket_id = null;
                            $item->log_type = $logType;
                            $item->balance_id = $item->balance_id ?? null;
                            $item->workflow_id = $item->workflows_id;
                            $item->balance = $item->total_balance ?? $item->bucket_balance ?? null;
                            $item->created_by = $item->first_name . ' ' . $item->last_name;
                            $taskInfo->push($item);
                        }
                    });
                }
            }
        }

        if (in_array('Task Logs', $categories)) {
            $task->logs()->each(function ($item) use ($taskInfo, $filters) {
                $passFilter = true;
                if (Arr::has($filters, 'search')) {
                    if (!str_contains($item->detail, $filters['search'])) {
                        $passFilter = false;
                    }
                }
                if ($passFilter) {
                    $item->category = 'Task Logs';
                    $taskInfo->push($item);
                }
            });
        }

        if (in_array('Task Attachments', $categories) && !in_array('WorkflowTaskAttachments', $categories)) {
            AttachFileService::getTaskNotes($taskInfo, $task, $filters, Arr::has($filters, 'search') ? $filters['search'] : '');
        }

        if($task->workflow && $task->workflow->id && in_array('WorkflowTaskAttachments', $categories)) {
            AttachFileService::getTaskNotes($taskInfo, $task, $filters, Arr::has($filters, 'search') ? $filters['search'] : '', $task->workflow->id);
        }
        $task->logs_list = $taskInfo->sortByDesc(function($item){
            return strtotime($item->created_at);
        });
        return $task;
    }

    public function getBucketDate($item, $company) {
        // Static variable to cache bucket dates
        static $bucketDateCache = [];
        // Initialize bucket service
        $bucketService = APP('App\ARP\Bucket\Services\BucketService');
        $bucketService->setShiftDate(null);
        $bucketBalance = json_decode($item->additional_data, true);
        $bucketNameCurrent = $bucketBalance['bucket_name_current'];
        if (isset($bucketDateCache[$bucketNameCurrent])) {
            $date = $bucketDateCache[$bucketNameCurrent];
        } else {
            //Apply only buckets not balances
            if($bucketNameCurrent !=='total') {
                $date = $bucketService->getBucktDate($bucketNameCurrent, $company->id, $company->external_id);
                $bucketDateCache[$bucketNameCurrent] = $date;
                $bucketBalance['bucket_date'] = $date;
            }
        }
        return json_encode($bucketBalance);
    }

    public function getColorLabels(){
        $company = Company::where('id', Auth::user()->company_id)->first();
        return ColorLabel::whereCompanyId($company->id)->get();
    }
    /*
    * Set this setter to set SystemId
    */
    public function setSystemAsUser($userId){
        $this->systemUserId = $userId;
    }
    public function getNoFacility() {
        return -1;
    }
    /**
     * @param workflow
     * @param facilityId
     * @param taskTemplate
     * @return ownerId
     */
    public function getOwnerByPosition($workflow, $facilityId, $taskTemplate, $owners) {
        $this->task_owner_rule_id = $taskTemplate->owner_rule_id;
        $this->taskOwnersData = false;
        $this->taskName = $taskTemplate->name;
        $this->templateId = $taskTemplate->workflow_template_id;
        $this->workflowId = $workflow->id;
        $taskOwnerRule = TaskOwnerRule::find($taskTemplate->owner_rule_id);
        if($taskOwnerRule && $taskOwnerRule->rule) {
            $this->getTaskOwner($taskOwnerRule->rule);
        }
        $ownerId = null;
        if ($this->taskOwnersData && Arr::has($this->taskOwnersData, 'emails')) {
            foreach ($this->taskOwnersData['emails'] as $email) {
                if (is_null($ownerId)) {
                    $owner = User::where('email', $email)->first();
                    $ownerId = $owner ? $owner->id : null;
                }
            }
        }elseif ($this->taskOwnersData && Arr::has($this->taskOwnersData, 'owner_id')) {
           if (!empty($this->taskOwnersData['owner_id'])) {
                $ownerData = $this->taskOwnersData['owner_id'];
                $ownerType = $ownerData['type'] ?? null;
                $ownerTypeId = $ownerData['owner_id'] ?? null;
                $this->task_owner_rule_id = $ownerData['id'];
                $rules = $ownerData['rule'] ?? [];
                if ($ownerType === 'user') {
                    $ownerId = $ownerTypeId;
                } else {
                    $rules = json_decode($rules, true);
                    $positions = $rules['if'][0]['then']['positions'] ?? [];
                    foreach ($positions as $positionName) {
                        if (empty($ownerId)) {
                            $ownerId = $this->getOwnerByPositionName($owners, $positionName, $workflow, $facilityId);
                        }
                    }
                }
            }
        } elseif ($this->taskOwnersData && Arr::has($this->taskOwnersData, 'positions')) {
            try {
                foreach ($this->taskOwnersData['positions'] as $positionName) {
                    if (is_null($ownerId)) {
                        $ownerId = $this->getOwnerByPositionName($owners, $positionName, $workflow, $facilityId);
                    }
                }
            } catch(Exception $e) {
                if($taskOwnerRule && $taskOwnerRule->owner_type === 'position'){
                    $position = $this->positionRepository->getById($taskOwnerRule->owner_id);
                    $positionName = $position->name;
                }
                $ownerId = $this->getOwnerByPositionName($owners, $positionName, $workflow, $facilityId);
            }
        }
        if (is_null($ownerId) && Arr::has($owners, 'admin')) {
            $ownerId = $owners['admin'];
        }
        return $ownerId;
    }
    private function getOwnerByPositionName($owners, $positionName, $workflow, $facilityId)
    {
        if (Arr::has($owners, $positionName)) {
            return $owners[$positionName];
        }
        $owners = $this->getOwnersByPositionInFacility($workflow->company_id, $facilityId, $owners, $positionName);
        return Arr::get($owners, $positionName, null);
    }
    public function getResidentBalanceDetails($residentId,$payerTypeIds,$payerIds)
    {
        return $this->taskRepository->getResidentBalanceDetails($residentId,$payerTypeIds,$payerIds);
    }
   /**
     * Get dependent tasks for a given task when snooze time increases.
     *
     * @param  TaskId  $filters
     * @param CurrentTime $filters
     */
    public function getDependentTasks(array $filters): array
    {
        $user       = Auth::user();
        $userId     = (int) $user->id;
        $companyId  = (int) $user->company_id;
        $taskId       = (int) Arr::get($filters, 'id', 0);
        $status       = (int) Arr::get($filters, 'status', null);
        $snoozeTime   = (int) Arr::get($filters, 'snooze', 0);
        $redisKey     = "snooze-{$userId}-{$companyId}";
        // Default response
        $response = ['alert' => false, 'data' => []];
        if ($taskId <= 0 || $snoozeTime <= 0) {
            return $response;
        }
        $existingSnooze = (Redis::get($redisKey) ?? 0);

        if ($existingSnooze && ($snoozeTime <= $existingSnooze)) {
            return $response;
        }
        $task = Task::where('id', $taskId)->first();
        if (!$task || !$task->taskTemplate) {
            return $response;
        }
        $order          = $task->taskTemplate->order;
        $wfTemplateId   = $task->taskTemplate->workflow_template_id;
        $rows = $this->taskRepository->getDependentTasksByTriggerRules($order, $status, $wfTemplateId);
        $response['data'] = $rows;
        $response['alert'] = count($rows) > 0 ? true : false;
        return $response;
    }
    /**
     * @param $validator
     * @param $ownerId
     * @return void
     */
    public function userCanEditTask($validator, $ownerId, $onlyCheckKeys = false) {
        $user = Auth::user();
        $userPermissionService = app('App\ARP\User\Services\UserPermissionService');
        $allowed = $userPermissionService->getAllowedPermissionKey(UserPermission::getEditTaskLabelKeys(), $user->id, $user->permissions);
        if($onlyCheckKeys) {
            return $allowed;
        }
        if($allowed != UserPermission::EDIT_ALL_TASKS && ($allowed != UserPermission::EDIT_CREATED_USER_TASKS || $ownerId != $user->id)) {
            $validator->after(function ($validator) {
                $validator->errors()->add('permissions error', __('validation.do_not_have_permissions'));
            });
        }
    }
    /**
     * @return void
     */
    public function userCanDeleteTask() {
        $user = Auth::user();
        $userPermissionService = app('App\ARP\User\Services\UserPermissionService');
        $allowed = $userPermissionService->getAllowedPermissionKey(UserPermission::getDeleteTaskLabelKeys(), $user->id, $user->permissions);
        return $allowed;
    }
}
