<?php

namespace App\Http\Resources\Resident;

use App\Models\ResidentInfo;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Facility\Facility as FacilityResource;

class Resident extends JsonResource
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
            'total_ar' => app('App\ARP\Resident\Repositories\ResidentRepository')->getTotalForResident($this->id)->first()->total,
            'facility' => new FacilityResource($this->facility),
            'discharged_date' => $this->discharged_date,
            'medicaid_id' => $this->medicaid_id ?? null,
            'medicare_beneficiary_id' => $this->medicare_beneficiary_id ?? null,
            'contact' => [
                'first_name' => $this->contact_first_name,
                'last_name' => $this->contact_last_name,
                'number' => $this->contact_number,
            ],
            'info' => new ResidentInfoResource($this->residentInfo),
        ];
    }
}
