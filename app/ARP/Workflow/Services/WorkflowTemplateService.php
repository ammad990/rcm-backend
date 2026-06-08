<?php

namespace App\ARP\Workflow\Services;

use App\Models\Resident;
use App\Models\User;
use App\Models\Workflow;
use App\Models\WorkflowLog;
use App\Models\WorkflowTemplate;
use App\Models\WorkflowDevelopmentRule;
use App\Models\Task;
use App\Models\TaskStatuses;
use App\Models\TaskTemplate;
use App\Models\WorkflowBucket;
use App\Models\WorkflowAttachments;
use App\Models\WorkflowTypes;
use App\Models\WorkflowTriggers;
use App\Models\Report;
use App\Models\Company;
use App\Models\UserPermission;
use App\Models\WorkflowSettings;
use App\Models\WorkflowTemplateClones;
use App\ARP\Company\Services\CompanyService;
use App\ARP\Workflow\Repositories\WorkflowTemplateRepository;
use App\ARP\Task\Services\TaskService;
use App\ARP\ChangeLog\Services\ChangeLogService;

use App\Traits\TableFilters;
use App\Traits\DateTrait;

use Auth;
use Illuminate\Support\Arr;
use DB;
use App\Events\UpdatedWorkflowTemplateRulesEvent;
use Exception;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class WorkflowTemplateService
{
    use TableFilters, DateTrait;

    /**
     * @var WorkflowTemplateRepository
     */
    protected $workflowTemplateRepository;

    /**
     * @var WorkflowService
     */
    protected $workflowService;

    /**
     * @var TaskService
     */
    protected $taskService;

    /**
     * @var ChangeLogService
     */
    private $changeLogService;
    /**
     * @var WorkflowLogService
     */
    private $workflowLogService;
    /**
     * @var TaskTriggerTemplateRuleService
     */
    private $taskTriggerTemplateRuleService;

    /**
     * WorkflowTemplateService constructor.
     * @param WorkflowTemplateRepository $workflowTemplateRepository
     * @param WorkflowService $workflowService
     * @param TaskService $taskService
     * @param ChangeLogService $changeLogService
     */
    public function __construct(
        WorkflowTemplateRepository $workflowTemplateRepository,
        WorkflowService            $workflowService,
        TaskService                $taskService,
        ChangeLogService           $changeLogService,
        WorkflowLogService         $workflowLogService
    )
    {
        $this->workflowTemplateRepository = $workflowTemplateRepository;
        $this->workflowService = $workflowService;
        $this->taskService = $taskService;
        $this->changeLogService = $changeLogService;
        $this->workflowLogService = $workflowLogService;
    }

    /**
     * @return mixed
     */
    public function getWorkflowTemplates($filters = [])
    {
        $filters = $this->prepareFilters($filters);
        $includeEagerLoading = true;
        try {
            return $this->workflowTemplateRepository->fetchAll($filters, $includeEagerLoading);
        } catch (\Exception $e) {
            throw new \RuntimeException('An error occurred when fetching workflow templates: ' . $e->getMessage());
        }
    }

    /**
     * @return array
     */
    public function getListAttachedTo()
    {
        return [WorkflowTemplate::ATTACHED_TO_RESIDENT, WorkflowTemplate::ATTACHED_TO_BALANCE, WorkflowTemplate::ATTACHED_TO_BUCKET, WorkflowTemplate::ATTACHED_TO_FACILITY, WorkflowTemplate::ATTACHED_TO_PAYER, WorkflowTemplate::ATTACHED_TO_PAYERTYPE, WorkflowTemplate::ATTACHED_TO_STAFF, WorkflowTemplate::ATTACHED_TO_COMPANY];
    }

    /**
     * @param array $filters
     * @return mixed
     */
    public function getListDevelopmentRules($filters = [])
    {
        $filters = $this->prepareFilters($filters);
        $query = WorkflowDevelopmentRule::where('company_id', Auth::user()->company_id)
            ->where('name', 'not like', '%admit date%');
        !Arr::has($filters, 'attached_to') ?: $query = $query->where('attached_to', $filters['attached_to']);
        $query->orderBy('attached_to', 'desc')->orderBy('code', 'asc');
        return $query->get();
    }

    /**
     * @param $data
     * @return mixed
     */
    public function createWorkflowTemplate($data)
    {
        //Fix for concurrent calls, it returns the same ID twice, so return $workflowTemplate as created object
        $workflowTemplate = null;
        DB::transaction(function () use ($data, &$workflowTemplate) {
            $newWorkflowTemplateData = array_intersect_key($data, array_flip(['name', 'attached_to', 'color', 'creator_id']));
            $requiredWorkflowTemplates = WorkflowTemplate::where('required', '!=', 0)
                ->where('company_id', Auth::user()->company_id)->orderBy('order')->get();

            $newWorkflowTemplateData['order'] = $this->getWorkflowTemplateMaxOrder() + 1;
            $newWorkflowTemplateData['code'] = WorkflowTemplate::withTrashed()->max('code') + 1;
            $newWorkflowTemplateData['company_id'] = Auth::user()->company_id;
            $newWorkflowTemplateData['editor_id'] = Auth::user()->id;
            $cloneId = $data['clone_id'] ?? null;
            if($cloneId) {
                $cloneWorkflow = WorkflowTemplate::where('id', $cloneId)->first();
                if($cloneWorkflow) {
                     $newWorkflowTemplateData = $this->getCloneTemplateRules($newWorkflowTemplateData, $cloneWorkflow);
                }
            }
            $workflowTemplate = WorkflowTemplate::create($newWorkflowTemplateData);
            if($cloneId) {
                $this->updateCloneCounts($workflowTemplate->id, $cloneId, 'create');
            }
            if(isset($data['cloneTasks']) && $data['cloneTasks'] ==  true) {
                $data['task_templates'] = $this->cloneTasks($cloneId);
            }
            $this->changeLogService->createChangeLog($workflowTemplate, 'create', $newWorkflowTemplateData);
            $requiredWorkflowTemplates->each(function ($workflowTemplate) {
                $workflowTemplateOld = $workflowTemplate->replicate();
                $workflowTemplate->increment('order', 1);
                $this->changeLogService->createChangeLog($workflowTemplate, 'reorder', $workflowTemplate,
                    $workflowTemplateOld);
            });
            $this->createTaskTemplates($workflowTemplate, $data);
            if(isset($data['clone_id']) && $data['clone_id']) {
                $this->updateCloneCount($data['clone_id']);
            }
        });
        return $workflowTemplate;
    }
    public function getWorkflowTemplateMaxOrder()
    {
        return WorkflowTemplate::withTrashed()->where('company_id', Auth::user()->company_id)->max('order');
    }

    /**
     * @param $workflowTemplate
     * @param $data
     */
    private function createTaskTemplates($workflowTemplate, $data)
    {
        if (Arr::has($data, 'task_templates')) {
            $data['task_templates'] = array_values($data['task_templates']);
            foreach ($data['task_templates'] as $key => $taskTemplateData) {
                $newTaskTemplateData = array_intersect_key($taskTemplateData, array_flip(['name', 'due_date', 'description', 'owner_rule_id', 'due_date_type']));
                // Keep the same order for clone task template
                if(isset($data['cloneTasks'])) {
                    $newTaskTemplateData['order'] = $taskTemplateData['order'];
                } else {
                    $newTaskTemplateData['order'] = $key + 1;
                }
                $newTaskTemplateData['code'] = TaskTemplate::withTrashed()->max('code') + 1;
                $newTaskTemplateData['editor_id'] = Auth::user()->id;
                $newTaskTemplateData['workflow_template_id'] = $workflowTemplate->id;
                //Adding Task trigger rules to check when new task should be triggered
                $newTaskTemplateData['trigger_rules'] = json_encode($taskTemplateData['trigger_rules']);
                $taskTemplate = TaskTemplate::create($newTaskTemplateData);
                $this->changeLogService->createChangeLog($taskTemplate, 'create', $newTaskTemplateData);
                Log::info('Change log created for task template', [
                    'task_template_id' => $taskTemplate->id
                ]);
            }
        }
    }

    /**
     * @param $workflowTemplate
     * @param $data
     * @return mixed
     */
    public function updateWorkflowTemplateRules($workflowTemplate, $data)
    {
        $workflowTemplateNewData = [];
        $awaiting_implementation = array_intersect_key($data, array_flip(['new_trigger', 'development_rule_ids', 'report_id']));
        $awaiting_implementation == $workflowTemplate->awaiting_implementation ?: $workflowTemplateNewData['awaiting_implementation'] = $awaiting_implementation;
        $workflowTemplate->editor_id == Auth::user()->id ?: $workflowTemplateData['editor_id'] = Auth::user()->id;
        $rules = $workflowTemplate->business_rules;
        if (count($workflowTemplateNewData) > 1 || (count($workflowTemplateNewData) == 1 && !Arr::has($workflowTemplateNewData, 'editor_id'))) {
            $state = $workflowTemplate->state;
            $workflowTemplateOldData = $workflowTemplate->replicate();
            $workflowTemplateNewData['state'] = $state;
            $workflowTemplateNewData['workflow_selection_type'] = $state;
            $workflowTemplate->update($workflowTemplateNewData);
            $this->changeLogService->createChangeLog($workflowTemplate, 'update', $workflowTemplateNewData, $workflowTemplateOldData);
            event(new UpdatedWorkflowTemplateRulesEvent($workflowTemplate, User::find(Auth::user()->id)));
        };


        return $workflowTemplate;
    }

    /**
     * @param WorkflowTemplate $workflowTemplate
     * @param array $requestData
     * @return WorkflowTemplate
     */
    public function updateReportForWorkflowTemplateRules(WorkflowTemplate $workflowTemplate, array $requestData): WorkflowTemplate
    {

        $workflowTemplate->update([
            'report_id' => $requestData['report_id'],
            'development_rule_ids' => $requestData['development_rule_ids']
        ]);

        $this->changeLogService->createChangeLog($workflowTemplate, 'update');

        return $workflowTemplate->refresh();
    }

    /**
     * @param $workflowTemplate
     * @param $data
     * @return mixed
     */
    public function updateWorkflowTemplate($workflowTemplate, $data)
    {
        DB::transaction(function () use ($workflowTemplate, $data) {
            $workflowNewData = [];
            $workflowTemplateNewData = [];
            $taskNewData = [];
            $taskTemplateNewData = [];
            $templateId = $data['template_id'] ?? 0;
            $workflowTemplateOldData = $workflowTemplate->replicate();
            if ($workflowTemplate->editor_id != Auth::user()->id) {
                $workflowTemplateNewData['editor_id'] = Auth::user()->id;
            }
            if (Arr::has($data, 'name') && $workflowTemplate->name != $data['name']) {
                if($this->templateAllowUpdate('name', $templateId)) {
                    $workflowTemplateNewData['name'] = $workflowNewData['name'] = $data['name'];
                }
            }
            if (Arr::has($data, 'attached_to') && $workflowTemplate->attached_to != $data['attached_to']) {
                if($this->templateAllowUpdate('attached_to', $templateId)) {
                    $workflowTemplateNewData['attached_to'] = $data['attached_to'];
                }
            }
            if (Arr::has($data, 'color') && $workflowTemplate->color != $data['color']) {
                if($this->templateAllowUpdate('color', $templateId)) {
                    $workflowTemplateNewData['color'] = $workflowNewData['color'] = $data['color'];
                }
            }
            if (Arr::has($data, 'creator_id') && $workflowTemplate->creator_id != $data['creator_id']) {
                if($this->templateAllowUpdate('creator_id', $templateId)) {
                    $workflowTemplateNewData['creator_id'] = $taskNewData['user_id'] = $data['creator_id'];
                }
            }
            if (Arr::has($data, 'state') && $workflowTemplate->state != $data['state'] ) {
                if($this->templateAllowUpdate('state', $templateId)) {
                    if ($data['state'] == WorkflowTemplate::STATE_ACTIVE && !is_null($workflowTemplate->business_rules)) {
                        $workflowTemplateNewData['state'] = $data['state'];
                    }
                    if ($data['state'] == WorkflowTemplate::STATE_NOT_ACTIVE) {
                        $workflowTemplateNewData['state'] = $data['state'];
                    }
                }
            }
            if (Arr::has($data, 'state')
                && is_null($workflowTemplate->awaiting_implementation)
                && $workflowTemplate->state != $data['state']
                && $data['state'] == WorkflowTemplate::STATE_ACTIVE
                && is_null($workflowTemplate->business_rules)) {
                if($this->templateAllowUpdate('state', $templateId)) {

                    Log::info('Updating workflow template rules', [
                        'current_trigger' => $workflowTemplate->current_trigger,
                        'development_rule_ids' => $workflowTemplate->development_rule_ids,
                        'report_id' => $workflowTemplate->report_id
                    ]);

                    $this->updateWorkflowTemplateRules($workflowTemplate, [
                        'new_trigger' => $workflowTemplate->current_trigger,
                        'development_rule_ids' => $workflowTemplate->development_rule_ids,
                        'report_id' => $workflowTemplate->report_id,
                    ]);
                }
            }

            if (count($workflowTemplateNewData) > 1 || (count($workflowTemplateNewData) == 1 && !Arr::has($workflowTemplateNewData, 'editor_id'))) {
                $workflowTemplate->update($workflowTemplateNewData);
                $this->changeLogService->createChangeLog($workflowTemplate, 'update', $workflowTemplateNewData, $workflowTemplateOldData);
            }

            if (count($workflowNewData) && $workflowTemplate->workflows()->count()) {
                $workflowTemplate->workflows()->update($workflowNewData);
            }
            if($templateId > 0) {
                $this->updateTaskTemplates($workflowTemplate, $data, $taskTemplateNewData, $taskNewData);
            }

        });
        return $workflowTemplate;
    }

    /**
     * @param $workflowTemplate
     * @param $data
     * @param $taskTemplateNewData
     * @param $taskNewData
     */
    private function updateTaskTemplates($workflowTemplate, $data, $taskTemplateNewData, $taskNewData)
    {
        $assignTasks = null;
        if (Arr::has($data, 'assign_task')) {
            $assignTasks = $data['assign_task'];
        }
        if (Arr::has($data, 'task_templates')) {
            $data['task_templates'] = array_values($data['task_templates']);
            Log::info('Processing task templates', ['task_templates_count' => count($data['task_templates'])]);


            foreach ($data['task_templates'] as $key => $taskTemplateData) {
                $currentTaskData = $taskNewData;
                $currentTaskTemplateData = $taskTemplateNewData;

                if (Arr::has($taskTemplateData, 'id')) {
                    $taskTemplate = $workflowTemplate->taskTemplates->find($taskTemplateData['id']);
                    $taskTemplateOld = $taskTemplate->replicate();

                    $taskTemplate->editor_id != Auth::user()->id ?
                        $currentTaskTemplateData['editor_id'] = Auth::user()->id : false;
                    Arr::has($taskTemplateData, 'name') && $taskTemplate->name != $taskTemplateData['name'] ?
                        $currentTaskTemplateData['name'] = $currentTaskData['name'] = $taskTemplateData['name'] : false;
                    Arr::has($taskTemplateData, 'description') && $taskTemplate->description != $taskTemplateData['description'] ?
                        $currentTaskTemplateData['description'] = $currentTaskData['description'] = $taskTemplateData['description'] : false;
                    Arr::has($taskTemplateData, 'due_date') && $taskTemplate->due_date != $taskTemplateData['due_date'] ?
                        $currentTaskTemplateData['due_date'] = $taskTemplateData['due_date'] : false;
                    Arr::has($taskTemplateData, 'due_date_type') && $taskTemplate->due_date_type != $taskTemplateData['due_date_type'] ?
                        $currentTaskTemplateData['due_date_type'] = $taskTemplateData['due_date_type'] : false;
                    Arr::has($taskTemplateData, 'owner_rule_id') && $taskTemplate->owner_rule_id != $taskTemplateData['owner_rule_id'] ?
                        $currentTaskTemplateData['owner_rule_id'] = $taskTemplateData['owner_rule_id'] : false;
                    $taskTemplate->order != $key + 1 ? $currentTaskTemplateData['order'] = $taskTemplateData['order'] = $currentTaskData['order'] = $key + 1 : false;
                    $currentTaskTemplateData['trigger_rules'] = json_encode($taskTemplateData['trigger_rules']);
                    if (count($currentTaskTemplateData) > 1 || (count($currentTaskTemplateData) == 1 && !Arr::has($currentTaskTemplateData, 'editor_id'))) {
                        $taskTemplate->update($currentTaskTemplateData);
                        $this->changeLogService->createChangeLog($taskTemplate, 'update', $currentTaskTemplateData, $taskTemplateOld);
                        Log::info('Task template updated in database', ['task_template_id' => $taskTemplate->id, 'updated_fields' => $currentTaskTemplateData]);
                    };

                    count($currentTaskData) ? $taskTemplate->tasks()->update($currentTaskData) : false;
                } else {
                    $currentTaskTemplateData = array_merge($currentTaskTemplateData, array_filter($taskTemplateData, function ($fieldName) {
                        return in_array($fieldName, ['name', 'description', 'due_date', 'due_date_type', 'owner_rule_id']);
                    }, ARRAY_FILTER_USE_KEY));

                    $currentTaskTemplateData['editor_id'] = Auth::user()->id;
                    $currentTaskTemplateData['order'] = $taskTemplateData['order'] = $key + 1;
                    $currentTaskTemplateData['code'] = TaskTemplate::withTrashed()->max('code') + 1;
                    $currentTaskTemplateData['workflow_template_id'] = $workflowTemplate->id;
                    $currentTaskTemplateData['trigger_rules'] = json_encode($taskTemplateData['trigger_rules']);
                    $taskTemplate = TaskTemplate::create($currentTaskTemplateData);
                    $taskTemplates = collect();
                    $taskTemplates->push($taskTemplate);
                    $workflowTemplate->workflows->each(function ($workflow) use ($workflowTemplate, $taskTemplates, $assignTasks) {
                        $resident = Resident::find($workflow->resident_id);
                        if ($workflow->bucket_id) {
                            $bucket = WorkflowBucket::where('id', $workflow->bucket_id)->first();
                            if ($bucket) {
                                $workflow->balance_id = $bucket->balance_id;
                            }
                        }
                        if ($assignTasks === TaskStatuses::NOT_NEEDED_CODE) {
                            $this->taskService->setNotNeededStatus($assignTasks);
                        }
                        $facilityId = null;
                        if(!empty($resident)) {
                            $facilityId = $resident->facility_id;
                        }
                        $this->taskService->assignTasksToWorkflow($facilityId, $workflowTemplate->creator_id, $workflow, $taskTemplates);
                    });
                    $data['task_templates'][$key]['id'] = $taskTemplate->id;
                    $this->changeLogService->createChangeLog($taskTemplate, 'create', $currentTaskTemplateData);
                    Log::info('New task template created', ['task_template_id' => $taskTemplate->id, 'template_data' => $currentTaskTemplateData]);
                }
            }

            $deleteWorkflowTemplates = array_diff($workflowTemplate->taskTemplates->pluck('id')->toArray(), array_filter(Arr::pluck($data['task_templates'], 'id')));
            $workflowTemplate->taskTemplates->each(function ($taskTemplate) use ($deleteWorkflowTemplates) {
                if (in_array($taskTemplate->id, $deleteWorkflowTemplates)) {
                    $taskTemplate->tasks()->update(['state' => Task::STATE_ARCHIVE]);
                    $this->changeLogService->createChangeLog($taskTemplate, 'delete', false);
                    $taskTemplate->update(['editor_id' => Auth::user()->id]);
                    $taskTemplate->delete();
                    $taskTemplate->getTaskTemplateTriggerRules()->delete();
                    Log::info('Task template archived and deleted', ['task_template_id' => $taskTemplate->id]);
                }
            });

        }
    }

    /**
     * @param $data
     */
    public function updateWorkflowTemplates($data)
    {
        DB::transaction(function () use ($data) {
            $balances = DB::table('balances')->where('company_id', Auth::user()->company_id)->lockForUpdate()->get();
            $workflows = DB::table('balances')->where('company_id', Auth::user()->company_id)->lockForUpdate()->get();
            $workflowTemplates = DB::table('workflow_templates')->where('company_id', Auth::user()->company_id)->lockForUpdate()->get();

            $oldListWorkflowTemplates = WorkflowTemplate::where('company_id', Auth::user()->company_id)->get();
            $requiredWorkflowTemplateIds = WorkflowTemplate::where('required', '!=', 0)
                ->where('company_id', Auth::user()->company_id)->orderBy('order')->pluck('id')->toArray();

            $workflowTemplatesIdForDelete = array_diff($oldListWorkflowTemplates->pluck('id')->toArray(), $data['ids'], $requiredWorkflowTemplateIds);
            !count($workflowTemplatesIdForDelete) ?: $this->deleteWorkflowTemplates($workflowTemplatesIdForDelete);

            $this->reorderWorkflowTemplates($data['ids'], $requiredWorkflowTemplateIds);
        });
    }

    /**
     * @param $workflowTemplatesIdForDelete
     */
    private function deleteWorkflowTemplates($workflowTemplatesIdForDelete)
    {
        foreach ($workflowTemplatesIdForDelete as $id) {
            $workflowTemplate = WorkflowTemplate::find($id);

            $workflowTemplate->taskTemplates->each(function ($taskTemplate) {
                $this->changeLogService->createChangeLog($taskTemplate, 'delete');
            });
            $workflowTemplate->taskTemplates()->delete();

            $this->changeLogService->createChangeLog($workflowTemplate, 'delete');
            $workflowTemplate->delete();
            $workflowSettings = WorkflowSettings::where('workflow_template_id', $workflowTemplate->id);
            if ($workflowSettings->exists()) {
                $workflowSettings->delete();
            }
            $workflows = Workflow::where(['company_id' => Auth::user()->company_id, 'workflow_template_id' => $id])->get();
            if ($workflows->count()) {
                $workflows->each(function ($workflow) use ($workflowTemplate) {
                    $workflow->tasks()->update(['state' => Task::STATE_ARCHIVE]);
                    if ($workflow->getTaskTemplateTriggerRules()->exists()) {
                        $workflow->getTaskTemplateTriggerRules()->delete();
                    }
                    $workflow->delete();
                    $this->workflowLogService->createNewWorkflowLog($workflow->id, WorkflowLog::EVENT_DELETED_BY_TEMPLATE);
                });
            }
        }
    }

    /**
     * @param $workflowTemplateIds
     * @param $requiredWorkflowTemplateIds
     */
    private function reorderWorkflowTemplates($workflowTemplateIds, $requiredWorkflowTemplateIds)
    {
        ksort($workflowTemplateIds);
        $workflowTemplateIds = array_diff($workflowTemplateIds, $requiredWorkflowTemplateIds);
        $workflowTemplateIds = array_merge($workflowTemplateIds, $requiredWorkflowTemplateIds);

        foreach ($workflowTemplateIds as $key => $id) {
            $workflowTemplate = WorkflowTemplate::firstWhere(['id' => $id, 'company_id' => Auth::user()->company_id]);
            $workflowTemplateOld = $workflowTemplate->replicate();
            $workflowTemplate->update(['order' => $key + 1]);
            $workflowTemplateOld->order == $key + 1 ?: $this->changeLogService->createChangeLog($workflowTemplate, 'reorder', $workflowTemplate, $workflowTemplateOld);
        }
    }

    /**
     * @param $reportObject
     */
    public function getWorkflowReports($filters)
    {
        $company_id = Company::companyId(Auth::user()->company_id);
        $company_id = $company_id->external_id;
        $workflow_type = $filters['workflow_type'];
        $attached_to = $filters['attached_to'];
        $report_type = $filters['report_type'];
        $ids = auth()->user()->company->reports()->pluck('reports.id');
        $results = Report::select('id', 'code', 'report_full_name as name', 'detail as description')
            ->where('report_type', $report_type)
            ->where('attached_to', 'LIKE', "%$attached_to%")
            ->where(function ($query) use ($company_id, $ids) {
                $query->whereIn('id', $ids);
                if (CompanyService::is24BucketCompany($company_id)) {
                    $query->where('report_name', '!=', 'ARAgingReport');
                } else {
                    $query->where('report_name', '!=', 'ARAging24Report');
                }
            })
            ->orderBy('report_full_name', 'asc')
            ->get();
        return $this->applyReportNameRules($company_id, $results);
    }

    /**
     * @param $AttachToObject
     */
    public function getWorkflowAttachments()
    {
        $results = WorkflowAttachments::where('active', 1)->orderBy('id', 'asc')
            ->get();
        return $results;
    }

    /**
     * @param $WorkflowTypesToObject
     */
    public function getWorkflowTypes()
    {
        $results = WorkflowTypes::get();
        foreach ($results as $result) {
            $workflow_triggers = WorkflowTriggers::where('workflow_type', $result->slug)->get();
            if ($workflow_triggers) {
                $result->children = $workflow_triggers;
            }
        }
        return $results;
    }

    /**
     * @param $WorkflowSettingsObject
     */
    public function saveWorkflowSettings($filters)
    {

        $id = isset($filters['id']) ? $filters['id'] : null;
        $reportId = isset($filters['report_id']) ? $filters['report_id'] : null;
        $timestamp = isset($filters['timestamp']) ? $filters['timestamp'] : null;
        $workflowType = $filters['workflow_type'];
        $settings = [
            'workflow_type' => $workflowType,
            'trigger_type' => isset($filters['trigger_type']) ? $filters['trigger_type'] : null,
            'attached_to' => isset($filters['attached_to']) ? $filters['attached_to'] : null,
            'settings' => isset($filters['settings']) ? $filters['settings'] : null,
            'bucket' => isset($filters['bucket']) ? $filters['bucket'] : null,
            'report_code' => isset($filters['report_code']) ? $filters['report_code'] : null,
        ];
        $awaiting_implementation = $this->getAwaitingMessage();
        if ($id) {

            $workflow = WorkflowSettings::where('workflow_template_id', $id)->first();
            if ($workflow) {
                Log::info('Resetting workflow rules and details', ['workflow_template_id' => $id]);
                //Reset Rules and Details
                $workflow->rules = null;
                $workflow->details = null;
                $workflow->update($settings);
            }
            $workflowTemplate = WorkflowTemplate::find($id);
            if ($workflowTemplate) {
                $workflowTemplate->attached_to = $workflow->attached_to;
                $workflowTemplate->report_id = $reportId;
                $workflowTemplate->development_rule_ids = [];
                $workflowTemplate['awaiting_implementation'] = $awaiting_implementation;
                $workflowTemplate->save();
                return $workflow;
            }
        } else {
            $workflow = new WorkflowSettings();
            $workflow = $workflow::create($settings);
        }
        /*
        *Create Workflow Template with Default Settings
        *Add workflow_type and workflow_selection_type
        *Because we want to distinguise between new and old templates
        */
        $workflowTypeState = WorkflowSettings::getWorkflowTypeStates($workflowType);
        $workflowName = "New Workflow - " . $timestamp;
        if ($workflowType == WorkflowSettings::SCHEDULED_TRIGGER) {
            $workflowName = 'New Scheduled Workflow Created';
        }
        $templateData = [
            "name" => $workflowName,
            "creator_id" => Auth::user()->id,
            "color" => "#000000",
            "task_templates" => [],
            "attached_to" => $filters['attached_to']
        ];
        $workflowTemplate = $this->createWorkflowTemplate($templateData);
        $workflowTemplate['awaiting_implementation'] = $awaiting_implementation;
        $workflowTemplate->workflow_type = $workflowTypeState;
        $workflowTemplate->workflow_selection_type = $workflowTypeState;
        $workflowTemplate->report_id = $reportId;
        $workflowTemplate->save();

        $workflow->workflow_template_id = $workflowTemplate->id;
        $workflow->save();
        return $workflow;
    }

    /**
     * @param $companyId
     * @param $ReportsObject
     * As we have generic reports codes so we need to modify name based on company ID
     */
    public function applyReportNameRules($companyId, $results)
    {
        foreach ($results as $result) {
            $result->description = json_decode($result->description);
            if ($companyId == 27 && $result->code == 1) {
                $result->name = str_replace(')', ',for DOS 1/1/22 and after)', $result->name);
            }
        }
        return $results;
    }

    /**
     * @param $templateId
     * @param $state
     */
    public function updateWorkflowState($data)
    {
        $templateId = $data['id'];
        $state = $data['state'];
        $template = WorkflowTemplate::find($templateId);
        if (!$template) {
            throw new Exception("Workflow Template not found");
        }
        $template->state = $state;
        $template->workflow_selection_type = $state;
        return $template->save();
    }

    /**
     * @param $templateId
     * @param $template Object
     */
    public function cloneWorkflowTemplate($templateId)
    {
        Log::info('Starting cloneWorkflowTemplate', ['template_id' => $templateId]);

        $companyId = Company::companyId();
        $template = WorkflowTemplate::where('id', $templateId)
            ->where('company_id', $companyId->id)->first();
        if ($template) {
            Log::info('Template found for cloning', ['template_id' => $template->id]);

            //Copy Workflow Template
            $instances = $template->copy_count + 1;
            $copyTemplate = $template->replicate();
            $copyTemplate->name = $template->name . " copy {$instances}";
            $copyTemplate->current_trigger = null;
            $copyTemplate->awaiting_implementation = null;
            $copyTemplate->state = 0;
            $copyTemplate->workflow_selection_type = 0;
            $copyTemplate->workflow_type = 0;
            $copyTemplate->code = WorkflowTemplate::withTrashed()->max('code') + 1;
            $copyTemplate->order = $this->getWorkflowTemplateMaxOrder()+1;
            $copyTemplate->save();
            $template->copy_count = $instances;
            $template->save();

            Log::info('Workflow template copied', ['original_template_id' => $template->id, 'copy_template_id' => $copyTemplate->id]);
            //Copy Task Templates
            $taskTemplates = TaskTemplate::where('workflow_template_id', $template->id)->get();
            foreach ($taskTemplates as $taskTemplate) {
                $copyTaskTemplate = $taskTemplate->replicate();
                $copyTaskTemplate->workflow_template_id = $copyTemplate->id;
                $copyTaskTemplate->save();

                Log::info('Task template copied', ['original_task_template_id' => $taskTemplate->id, 'copy_task_template_id' => $copyTaskTemplate->id]);
            }
            //Copy Workflow Settings
            $templateSettings = WorkflowSettings::where('workflow_template_id', $template->id);
            if ($templateSettings->exists()) {
                $copyTemplateSettings = $templateSettings->first()->replicate();
                $copyTemplateSettings->workflow_template_id = $copyTemplate->id;
                $copyTemplateSettings->rules = null;
                $copyTemplateSettings->save();
                Log::info('Workflow settings copied', ['original_template_id' => $template->id, 'copy_template_settings_id' => $copyTemplateSettings->id]);
            }
            Log::info('Completed cloneWorkflowTemplate', ['copy_template_id' => $copyTemplate->id]);
            return $copyTemplate;
        }
    }

    /**
     * @param $templateId
     * @param $template Object
     */
    public function updateWorkflowBuilderRules($id, $data)
    {
        $templateSettings = WorkflowSettings::where('workflow_template_id', $id)->first();
        if ($templateSettings) {
            $active = $data['active'];
            $rules = count($data['rules']) > 0 ? json_encode($data['rules']) : null;
            $details = count($data['details']) > 0 ? json_encode($data['details']) : null;
            $retriggerId = isset($data['retriggerId']) ? $data['retriggerId'] : null;
            $templateSettings->rules = $rules;
            $templateSettings->details = $details;
            $templateSettings->save();
            $rulesARP = App('App\ARP\Workflow\Services\WorkflowBuilderService')->convertRules($templateSettings);
            $template = WorkflowTemplate::where('id', $id)->first();
            $templateActive = $this->checkTemplateActive($rules, $retriggerId, $active);
            if ($template) {
                $template->state = $templateActive['state'];
                $template->awaiting_implementation = $templateActive['awaiting'];
                $template->development_rule_ids = [$retriggerId];
                $template->business_rules = $rulesARP;
                $template->save();
                return $templateSettings->workflowTemplate;
            }

        }
    }

    /**
     * @param $rules
     * @param $retriggerId
     * @param $active
     * @return $Object
     */
    public function checkTemplateActive($rules, $retriggerId, $active)
    {
        $state = 0;
        $awaiting = $this->getAwaitingMessage();
        if ($rules && $retriggerId && $active) {
            $state = 1;
            $awaiting = null;
        }
        return ['state' => $state, 'awaiting' => $awaiting];
    }

    /**
     * @return Awaiting Object
     */
    public function getAwaitingMessage()
    {
        return json_encode(['new_trigger' => 'Pending Rules Definition']);
    }
    /**
    * @param $type
    * @param $templateId
    * User can open workflow template in new tab
    * User can add more tasks on a separate page
    * Need to update the check if user updating task or template
    * @return Awaiting Object
    */
    public function templateAllowUpdate($type, $templateId) {
        //These are the values that can be updated from workflow template
        $allowTemplate = ["name", "creator_id", "color", "attached_to", "state"];
        if (in_array($type, $allowTemplate) && $templateId == 0) {
            return true;
        }
        return false;
    }
    /*
     * @param $workflowTemplateIds
     * @return Boolean
     */
    public function deleteWorkflowTemplate($id): bool {
        return DB::transaction(function () use ($id){
            $workflowTemplate = DB::table('workflow_templates')
            ->where('company_id', Auth::user()->company_id)
            ->where('id', $id)
            ->first();
            if(!$workflowTemplate) {
                return false;
            }
            $this->deleteWorkflowTemplates([$workflowTemplate->id]);
            $this->updateCloneCounts($workflowTemplate->id, null, 'delete');
            //Reorder workflow templates
            DB::table('workflow_templates')
            ->where('company_id', Auth::user()->company_id)
            ->where('order', '>', $workflowTemplate->order)
            ->decrement('order');
            return true;
        });
    }
    public function updateCloneCounts($templateId, $cloneId, $type = "create")
        {
            if ($type === "create" && $cloneId) {
                WorkflowTemplateClones::create([
                    'template_id' => $templateId,
                    'clone_id' => $cloneId,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            } else {
                WorkflowTemplateClones::where('template_id', $templateId)
                ->orWhere('clone_id', $templateId)
                ->delete();
            }
        }
    /*
     * @param $workflowTemplateId
     * @return tasks
     */
    public function cloneTasks($cloneId) {
        $workflowTemplate = DB::table('task_templates')
        ->where('workflow_template_id', $cloneId)
        ->whereNull('deleted_at')
        ->get()
        ->map(function ($item) {
            $itemArray = (array) $item;
            $itemArray['trigger_rules'] = !empty($itemArray['trigger_rules'])
                ? json_decode($itemArray['trigger_rules'], true) ?? []
                : [];
            return $itemArray;
        })
        ->toArray();
        return $workflowTemplate;
    }
    /*
     * @param $workflowTemplateId
     * @return update
     */
    public function updateCloneCount($id) {
        $template = WorkflowTemplate::find($id);
        if ($template) {
            $template->increment('copy_count');
            $template->save();
        }
    }
    /**
     * @return void
     */
    public function userCanEditTemplate() {
        $user = Auth::user();
        $userPermissionService = app('App\ARP\User\Services\UserPermissionService');
        $allowed = $userPermissionService->getAllowedPermissionKey(UserPermission::getWorkflowTemplateEditorKeys(), $user->id, $user->permissions);
        return $allowed == UserPermission::WORKFLOW_TEMPLATE_EDITOR;
    }
    /*
     * Rules are defined in AW-4815
     * @param $template
     * @param $cloneWorkflow
     * @return template
     */
    public function getCloneTemplateRules($template, $cloneWorkflow) {
        // Always set to manual/disabled state when clone
        $template['workflow_selection_type'] = 0;
        $template['state'] = 0;

        $hasAwaiting = !empty($cloneWorkflow['awaiting_implementation']);
        $hasBusinessRules = !empty($cloneWorkflow['business_rules']);

        if ($hasAwaiting || $hasBusinessRules) {
            $data = $cloneWorkflow['awaiting_implementation'] ?? [];
            // Set cloned true to show/hide the Awaiting implementation icon in the front end
            $data['cloned'] = true;
            if ($hasBusinessRules) {
                $data['report_id'] = $cloneWorkflow['report_id'] ?? null;
                $data['new_trigger'] = $cloneWorkflow['current_trigger'] ?? null;
                $data['development_rule_ids'] = $cloneWorkflow['development_rule_ids'] ?? null;
                $template['current_trigger'] = null;
            }
            $template['awaiting_implementation'] = $data;
        }
        return $template;
    }
}
