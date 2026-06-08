<?php

namespace App\Http\Resources\Payer;

use Illuminate\Http\Resources\Json\JsonResource;

class PayerForTask extends JsonResource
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
            'desc' => $this->desc,
        ];
    }
}
