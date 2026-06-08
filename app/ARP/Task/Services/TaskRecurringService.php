<?php

namespace App\ARP\Task\Services;

use App\Models\Task;
use App\Models\TasksRecurring;
use App\Models\Log;
use Carbon\Carbon;
use Auth;
use App\ARP\Task\Services\TaskService;
use App\ARP\Task\Services\TaskStatusesService;
use Illuminate\Http\Request;


class TaskRecurringService
{
    protected $taskService;
    protected $taskStatusesService;

    public function __construct(TaskService $taskService, 
                                TaskStatusesService $taskStatusesService,)
    {
        $this->taskService = $taskService;
        $this->taskStatusesService = $taskStatusesService;
    }

    /**
     * Handle creation of recurring tasks when a task is completed.
     *
     * @param Task $task
     * @return void
     */
    public function createTaskRecurring(Task $task): void
    {
        $recurring = TasksRecurring::where('task_id', $task->id)
            ->orderByDesc('id')
            ->first();

        if (!$recurring) {
            return;
        }
        // Replicate task in tasks table

        // Calculate due date
        $expectedDue = Carbon::parse($recurring->expected_due_date);
        $dueDate = $expectedDue->isFuture() ? $expectedDue : Carbon::today();

        // Clone the task
        $recurTask = $task->replicate();
        $recurTask->status = $this->taskStatusesService->getDefaultStatus()->status->code;
        $recurTask->user_id = Auth::user()->id;
        $recurTask->due_date = $dueDate;
        $recurTask->created_at = now();
        $recurTask->updated_at = now();
        $recurTask->save();

        // Prepare additional log data
        if (!empty($task->bucket_name)) {
            $this->taskService->prepareAdditionalTaskData(
                $task->association_label,
                Log::EVENT_RECUR,
                $task->bucket_name
            );
        } else {
            $this->taskService->prepareAdditionalTaskData(
                $task->association_label,
                Log::EVENT_RECUR
            );
        }

        $additionalTaskData = $this->taskService->getAdditionalTaskData()
            ? json_encode($this->taskService->getAdditionalTaskData())
            : null;

        // Create a log for recurring task
        $recurTask->logs()->create([
            'event'      => Log::EVENT_RECUR,
            'detail'     => 'Created by ' . Auth::user()->first_name . ' ' . Auth::user()->last_name,
            'user_id'    => Auth::user()->id,
            'additional' => $additionalTaskData,
        ]);
    }

    public function createRecurringTaskMeta(Task $task, array $data): void
    {
        if (empty($data['isRecurringTask'])) {
            return;
        }
        // store recurring task meta in TaskRecurring Model
        $count = (int)($data['recurCount'] ?? 1);
        $unit  = strtolower($data['recurSelectedOption'] ?? 'day');

        $expectedDueDate = null;
        if (!empty($task->due_date)) {
            $carbon = Carbon::parse($task->due_date);

            $expectedDueDate = in_array($unit, ['weekday', 'weekdays'], true)
                ? $carbon->copy()->addWeekdays($count)
                : $carbon->copy()->add($count, $unit);
        }

        TasksRecurring::create([
            'task_id'           => $task->id,
            'is_recurring'      => true,
            'recur_every'       => json_encode([
                'count' => $count,
                'unit'  => $unit,
            ]),
            'expected_due_date' => $expectedDueDate,
            'updated_by'        => Auth::user()->id,
        ]);
    }

    public static function isRecurring(int $taskId): bool
    {
        return Log::where('task_id', $taskId)
            ->where('event', Log::EVENT_RECUR)
            ->exists();
    }

    public function taskRecurringUpsert(array $data)
    {
        $recurEvery = json_decode($data['recur_every'], true);
        $count = (int)($recurEvery['count'] ?? 1);
        $unit  = strtolower($recurEvery['unit'] ?? 'day');

        // Find or create recurring task
        $taskRecurring = TasksRecurring::firstOrNew(['task_id' => $data['taskId']]);
        $taskRecurring->recur_every = $data['recur_every']; // keep as string

        // Calculate expected_due_date
        $carbon = Carbon::parse($data['due_date']);
        $expectedDueDate = in_array($unit, ['weekday', 'weekdays'], true)
            ? $carbon->copy()->addWeekdays($count)
            : $carbon->copy()->add($count, $unit);

        $taskRecurring->expected_due_date = $expectedDueDate;
        $taskRecurring->updated_by = Auth::user()->id;
        $taskRecurring->save();

        return $taskRecurring;
    }
}
