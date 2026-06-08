<?php

namespace App\Http\Resources\Resident;

use Illuminate\Http\Resources\Json\JsonResource;

class ResidentShort extends JsonResource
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
            "resident_id" => $this->resident_id,
            "first_name" => $this->first_name,
            "last_name" => $this->last_name,
            "middle_name" => $this->middle_name,
        ];
    }
}
