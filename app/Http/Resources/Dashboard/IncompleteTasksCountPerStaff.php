<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Resources\Json\JsonResource;

class IncompleteTasksCountPerStaff extends JsonResource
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
            'owner_id' => $this->owner_id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'count_ontime' => $this->count_ontime,
            'count_overdue' => $this->count_overdue,
        ];
    }
}
