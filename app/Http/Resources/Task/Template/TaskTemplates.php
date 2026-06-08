<?php

namespace App\Http\Resources\Task\Template;
use App\Models\TaskTemplate;
use App\Models\TaskTriggerTemplateRule;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin TaskTemplate
 * */
class TaskTemplates extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $taskInstances = $this->all_tasks_count ?? 0;
        if (!$taskInstances && isset($this->id)) {
            $taskInstances = $this->tasks_instances;
        }

        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'order' => $this->order,
            'due_date' => $this->due_date,
            'due_date_type' => $this->due_date_type ?? 'task',
            'editor_id' => $this->editor_id,
            'owner_rule' => [
                'id' => $this->owner_rule_id,
                'name' => $this->ownerRule->name,
                'editor_id' => $this->editor_id,
                'owner_type' => $this->ownerRule->owner_type,
                'owner_id' => $this->ownerRule->owner_id,
            ],
            'taskInstances' => $taskInstances,
            'trigger_rules' => $this->trigger_rules ? TaskTemplatesRules::collection(json_decode($this->trigger_rules)) : $this->getPreDefinedTriggerSettings(),
        ];
    }
    /*
    *Get default settings if there is not any saved settings
    *Useful for the existing templates
    */
    public function getPreDefinedTriggerSettings() {
        $predefinedSettings = [];
        array_push($predefinedSettings, array(
            'id' => $this->generateUuid(),
            'typeSelected' =>  TaskTriggerTemplateRule::TRIGGER_TYPE_SELECTED,
            'triggerDays' =>  TaskTriggerTemplateRule::TRIGGER_DAYS,
            'type' =>  TaskTriggerTemplateRule::TRIGGER_DEFAULT_TYPE,
            'taskItem' => TaskTriggerTemplateRule::TRIGGER_TASK_ITEM,
            'status' =>  TaskTriggerTemplateRule::TRIGGER_STATUS,
            'color' =>  TaskTriggerTemplateRule::TRIGGER_COLOR,
            'statusName' =>  TaskTriggerTemplateRule::TRIGGER_STATUS_NAME,
        ));
        return $predefinedSettings;
    }
    public function generateUuid()
    {
        return sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff)
        );
    }

    public function getTaskCounts($templateId){
        $taskCounts = app('App\ARP\Task\Repositories\TaskRepository')->getTaskCountByWorkflowTemplateId($templateId, [1,2]);
        return $taskCounts ? $taskCounts->task_count : 0;
    }
}
