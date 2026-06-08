<?php

namespace App\Http\Resources\Resident;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;
use App\Models\Resident;

class Residents extends JsonResource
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
            'first_name' => $this->resident_first_name,
            'last_name' => $this->resident_last_name,
            'resident_id' => $this->import_resident_id,
            'birth_date' => $this->formatDate($this->residents_birth_date),
            'discharged_date' => $this->formatDate($this->resident_discharged_date),
            'balance' => [
                'total' => $this->balance_total
            ],
            'facility' => [
                'id' => $this->facility_id,
                'name' => $this->facility_name,
            ],
            'info' => [
                "summary" => $this->resident_info_summary,
                "creator_id" => $this->resident_info_creator_id,
                "editor_id" =>  $this->resident_info_editor_id,
                "created_at" => $this->formatDate($this->resident_info_created_at, $request),
                "updated_at" => $this->formatDate($this->resident_info_updated_at, $request),
            ]
        ];
    }

    private function formatDate($date, $format = 'm/d/Y')
    {
        return $date ? Carbon::parse($date)->format($format) : $date;
    }
}
