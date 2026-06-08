<?php

namespace App\Http\Resources\Position;

use App\Models\Facility;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Facility\Facility as FacilityResource;

class PositionFacility extends JsonResource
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
            'position_id' => $this->id,
            'position_name' => $this->name,
            'facility_id' =>$this->pivot->facility_id,
            'facility' => new FacilityResource(Facility::find($this->pivot->facility_id))
        ];
    }
}
