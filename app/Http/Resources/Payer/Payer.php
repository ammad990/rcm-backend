<?php

namespace App\Http\Resources\Payer;

use Illuminate\Http\Resources\Json\JsonResource;

class Payer extends JsonResource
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
            'code' => $this->code,
            'code2' => $this->code2,
            'type' => $this->type->name,
            'total' => app('App\ARP\Payer\Repositories\PayerRepository')->getTotalForPayer($this->id)->first()->total,
        ];
    }
}
