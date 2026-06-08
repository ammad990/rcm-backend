<?php

namespace App\Http\Resources\Facility;

use Illuminate\Http\Resources\Json\JsonResource;

class FacilityBOM extends JsonResource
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
              'facility_id' => $this->facility_id,
              'position_id' => $this->position_id,
              'facility_name' => $this->facility_name,
              'users_id' =>  $this->user_id,
              'user_name' =>  $this->first_name . ' ' . $this->last_name,
          ];
    }
}
