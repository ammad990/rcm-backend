<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Resources\Json\JsonResource;

class IncomplateTasksPerStaff extends JsonResource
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
            'count_overdue' => $this->count_overdue,
            'total_overdue' => $this->total_overdue,
            'count_ontime' => $this->count_ontime,
            'total_ontime' => $this->total_ontime,
            'count' => $this->count_overdue + $this->count_ontime,
            'total' => $this->total,
            'totalSum' => $this->totalSum,
        ];
    }
}
