<?php

namespace App\Http\Resources\Task\Template;

use App\Models\TaskTriggerTemplateRule;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskTemplatesRules extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'typeSelected' =>  $this->typeSelected ?? TaskTriggerTemplateRule::TRIGGER_TYPE_SELECTED,
            'triggerDays' =>  $this->triggerDays ?? TaskTriggerTemplateRule::TRIGGER_DAYS,
            'type' =>  $this->type ?? TaskTriggerTemplateRule::TRIGGER_DEFAULT_TYPE,
            'taskItem' =>  $this->taskItem ?? TaskTriggerTemplateRule::TRIGGER_TASK_ITEM,
            'status' =>  $this->status ?? TaskTriggerTemplateRule::TRIGGER_STATUS,
            'color' =>  $this->color ?? TaskTriggerTemplateRule::TRIGGER_COLOR,
            'statusName' =>  $this->statusName ?? TaskTriggerTemplateRule::TRIGGER_STATUS_NAME,
        ];
    }
}