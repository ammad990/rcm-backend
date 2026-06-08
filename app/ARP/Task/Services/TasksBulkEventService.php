<?php

namespace App\ARP\Task\Services;

use App\ARP\Workflow\Services\WorkflowLogService;
use App\Models\User;
use App\Models\Task;
use App\Models\UserPermission;
use App\Models\TaskStatuses;

use App\ARP\Task\Repositories\TaskRepository;

use App\Models\WorkflowLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Arr;
use Exception;
use Illuminate\Support\Facades\Log;
use App\Traits\TableFilters;
class TasksBulkEventService
{
    use TableFilters;
    /**
     * @var TaskRepository
     */
    protected $taskRepository;

    /**
     * @var TaskService
     */
    protected $taskService;

    /**
     * @var TaskStatusesService
     */
    protected $taskStatusesService;

    /**
     * @var WorkflowLogService
     */
    protected $workflowLogService;


    public function __construct(TaskRepository $taskRepository,
                                TaskService $taskService,
                                WorkflowLogService $workflowLogService,
                                TaskStatusesService $taskStatusesService)
    {
        $this->taskRepository = $taskRepository;
        $this->taskService = $taskService;
        $this->workflowLogService = $workflowLogService;
        $this->taskStatusesService = $taskStatusesService;
    }

    /**
     * @param $data
     * @param string $byModelName
     * @return int|mixed
     * @throws Exception
     */
    public function tasksBulkUpdate($data, $byModelName = '')
    {
        $taskIds = [];
        DB::transaction(function () use($data, $byModelName, &$taskIds) {
            $tasks = collect();
            !Arr::has($data, 'status') ? : $tasks = $tasks->merge($this->updateTasksStatus($data, $byModelName));
            !Arr::has($data, 'owner_id') ? : $tasks = $tasks->merge($this->updateTasksOwner($data, $byModelName));
            $this->taskBulkCreateNote($tasks->unique('id'), $data);
            $taskIds = $tasks->unique('id')->pluck('id')->toArray();
        });

        return $taskIds;
    }

    /**
     * @param $data
     * @param $byModelName
     * @return mixed
     * @throws Exception
     */
    private function updateTasksStatus( $data, $byModelName)
    {
        $tasks = $this->filterTasksForUpdateStatus($data, $byModelName);
        $tasks = collect($tasks);
        $tasks->each(function ($task, $key) use($data) {
            $taskOld = $task->replicate();
            $task->status = $data['status'];
            in_array($data['status'], $this->taskStatusesService->getStatusCodesByCategory(TaskStatuses::STATUS_CATEGORY_NOT_DONE)) && !$task->workflow_id ?
                $task->state = Task::STATE_ACTIVE : null;
            $task->save();
            $this->taskService->writeLog($taskOld, $task, $data);
            /*
            * Check Task rules against workflow ID for existing queue items
            */
            if(isset($task->workflow_id) && $task->workflow_id) {
                $taskTriggerService = app('App\ARP\Task\Services\TaskTriggerTemplateRuleService');
                $trigger_rule_matched = $taskTriggerService->taskTriggerByWorkflow($task->workflow_id);
            }
        });


        $hasWorkflow = count($tasks) && $tasks->last()->workflow;
        $countTasksWorkingAndStuck = $hasWorkflow ? $tasks->last()->workflow->tasks()->whereIn('status',[1,2])
            ->where('state', '=', Task::STATE_ACTIVE)
            ->count():0;

        // If all Tasks were marked ‘Done’ or ‘Not needed’ create a new log register
        if($hasWorkflow && $countTasksWorkingAndStuck == 0 && ($data['status'] == 3 || $data['status'] == 4))
        {
            $this->workflowLogService->createNewWorkflowLog($tasks->last()->workflow->id, WorkflowLog::EVENT_DONE);
        }


        return $tasks;
    }

    private function deleteTasks($data, $byModelName)
    {
        $tasks = $this->filterTasksForUpdateStatus($data, $byModelName, true);
        $tasks = collect($tasks);
        $tasks->each(function ($task){
            $task->delete();
            $this->taskService->writeLog($task, $task, ['delete' => 'delete']);
        });
        return $tasks;
    }

    /**
     * @param $data
     * @return array
     * @throws Exception
     */
    private function updateTasksOwner($data)
    {
        $tasks = $this->filterTasksForUpdateOwner($data);
        $tasks = collect($tasks);
        $tasks->each(function ($task) use($data) {
            $taskOld = $task->replicate();
            $task->update(['owner_id' => $data['owner_id']]);
            $this->taskService->writeLog($taskOld, $task, $data);
        });

        return $tasks;
    }

    /**
     * @param $tasks
     * @param $data
     */
    public function taskBulkCreateNote($tasks, $data)
    {
        if(Arr::has( $data,'note') ){
            $tasks->each(function ($task) use($data) {
                $this->taskService->createTaskNote($task, $data['note']);
            });
        }
    }

    /**
     * @param $data
     * @param $byModelName
     * @return mixed
     * @throws \Exception
     */

    private function filterTasksForUpdateStatus($data, $byModelName, $deletingTasks = false)
    {
        switch ($byModelName){
            case 'task':
                if(Arr::has($data, 'apply_to_all_tasks') && $data['apply_to_all_tasks']){
                    $filters = Arr::has($data, 'filters') ? $data['filters'] : [];
                    $filters['per_page'] = false;
                    $tasks = $this->taskService->getTasks($filters);

                    if(isset($tasks['data'])){
                        $data['ids']  = $tasks['data']->pluck('task_id');
                    }else{
                        $data['ids']  = $tasks->pluck('task_id');
                    }
                }
                if(!count($data['ids'])) return collect([]);
                $tasks = Task::whereIn('id', $data['ids']);
                break;
            case 'workflow':
                if(!count($data['ids'])) return collect([]);
                $tasks = Task::whereIn('workflow_id', $data['ids']);
                break;
        }

        $tasks->where('state', Task::STATE_ACTIVE);

        if(!$deletingTasks){
            $tasks->where('status','!=', $data['status']);
        }

        !Arr::has($data, 'apply_to_all_users') || (Arr::has($data, 'apply_to_all_users') && !$data['apply_to_all_users']) ?
            $tasks->where('owner_id', Auth::user()->id) : null;

        return $tasks->get();
    }

    /**
     * @param $data
     * @return array
     * @throws \Exception
     */

    private function filterTasksForUpdateOwner($data)
    {
        $tasksNewOwner = User::find($data['owner_id']);
        $user = Auth::user();
        if(Arr::has($data, 'apply_to_all_tasks') && $data['apply_to_all_tasks']){
            $filters = Arr::has($data, 'filters') ? $data['filters'] : [];
            $filters['per_page'] = false;
            $tasks = $this->taskService->getTasks($filters);

            if(isset($tasks['data'])){
                $data['ids']  = $tasks['data']->pluck('task_id');
            }else{
                $data['ids']  = $tasks->pluck('task_id');
            }
        }

        if(!count($data['ids'])) return collect([]);

        $tasks = Task::whereIn('id', $data['ids']);

        !Arr::has($data, 'apply_to_all_users') || (Arr::has($data, 'apply_to_all_users') && !$data['apply_to_all_users']) ?
            $tasks->where('owner_id', Auth::user()->id) : $tasks->where('owner_id', '!=', $tasksNewOwner->id);

        if($tasksNewOwner->isStaff()){
            $facilities = collect();
            $permissions = $this->checkFacilityPermissions($user);
            if($permissions == UserPermission::FACILITY_TO_ALL) {
                $facilities = User::find($data['owner_id'])->facilities->pluck('id');
            } else {
                $facilities = $user->facilities->intersect(User::find($data['owner_id'])->facilities)->pluck('id');
            }
            if($facilities->count()){
                $tasks->whereHas('resident', function ($query) use ($facilities){
                    $query->whereIn('facility_id', $facilities);
                });
            }
        }
        return $tasks->get();
    }

    public function tasksBulkDelete($data, $byModelName = '')
    {
        $taskIds = [];
        DB::transaction(function () use($data, $byModelName, &$taskIds) {
            $tasks = collect();
            $tasks = $tasks->merge($this->deleteTasks($data, $byModelName));
            $taskIds = $tasks->unique('id')->pluck('id')->toArray();
            return [];
        });

        return $taskIds;
    }
}
