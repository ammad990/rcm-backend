<?php

namespace App\Http\Resources\Report;

use Illuminate\Http\Resources\Json\JsonResource;

class Reports extends JsonResource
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
//            'id' => $this->report_id,
            'name' => $this->name,
            'site' => $this->site,
            'attached_to' => $this->attached_to,
            'columns' => $this->columns,
            'report_type' => $this->report_type,
            'code' => $this->code
        ];
    }
}
