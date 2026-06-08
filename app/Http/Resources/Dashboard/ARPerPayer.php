<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Resources\Json\JsonResource;

class ARPerPayer extends JsonResource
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
            "desc" => $this->desc,
            "total" => $this->total,
            "totalSum" => $this->totalSum,
            "percent" => round($this->total * 100 /$this->totalSum, 3),
        ];
    }
}
