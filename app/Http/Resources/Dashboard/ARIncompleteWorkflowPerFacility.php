<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Resources\Json\JsonResource;

class ARIncompleteWorkflowPerFacility extends JsonResource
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
            'name' => $this->name,
            'total_ontime' => $this->total_ontime,
            'total_overdue' => $this->total_overdue,
            'total' => $this->total,
            'total_ontime_sum' => $this->total_ontime_sum,
            'total_overdue_sum' => $this->total_overdue_sum,
            'total_sum' => $this->totalSum,

        ];
    }
}
