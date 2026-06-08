<?php

namespace App\Http\Resources\Position;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Facility\Facility as FacilityResource;

class Positions extends JsonResource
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
            'id' => $this->position_id,
            'name' => $this->position_name,
            'one_per_facility' => $this->position_one_per_facility,
            'required_per_facility' => $this->position_required_per_facility,
            'position_facility_id' => $this->position_facility_id ?? null,
            'user_with_least_tasks' => $this->user_with_least_tasks ?? null,
            $this->mergeWhen($this->facilities, [
                'facilities' =>  FacilityResource::collection($this->facilities)
            ]),
        ];
    }
}
