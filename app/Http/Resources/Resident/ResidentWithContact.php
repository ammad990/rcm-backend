<?php

namespace App\Http\Resources\Resident;

use Illuminate\Http\Resources\Json\JsonResource;

class ResidentWithContact extends JsonResource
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
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'resident_id' => $this->resident_id,
            'birth_date' => $this->birth_date,
            'discharge_date' => $this->discharge_date,
            'admit' => $this->admit,
            'contact' => [
                'first_name' => $this->contact_first_name,
                'last_name' => $this->contact_last_name,
                'number' => $this->contact_number,
            ],
        ];
    }
}
