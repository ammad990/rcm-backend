<?php

namespace App\Http\Resources\Position;

use Illuminate\Http\Resources\Json\JsonResource;

class Position extends JsonResource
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
            'name' => $this->pivot->name,
            'one_per_facility' => $this->pivot->one_per_facility,
            'required_per_facility' => $this->pivot->required_per_facility,
            'popover' => $this->pivot->popover,
         ];
    }
}
