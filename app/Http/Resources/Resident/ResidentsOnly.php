<?php

namespace app\Http\Resources\Resident;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;
use App\Models\Resident;

class ResidentsOnly extends JsonResource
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
            'id' => $this->resident_id,
            'resident_id' => $this->import_resident_id,
            'first_name' => $this->resident_first_name,
            'last_name' => $this->resident_last_name,
            'facility_id' => $this->facility_id
        ];
    }
}
