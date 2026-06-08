<?php

namespace App\Http\Resources\Payer;

use Illuminate\Http\Resources\Json\JsonResource;

class PowerbiPayers extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $result = [
            'id' => $this->id,
            'desc' => $this->description,
            'code' => $this->code,
            'code2' => $this->code2,
            'type' => $this->type ? $this->type->name : null,
        ];
        return $result;
    }
}
