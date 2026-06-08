<?php

namespace App\Http\Resources\Facility;

use Illuminate\Http\Resources\Json\JsonResource;
/**
 * @mixin \App\Models\Facility
 * */
class Facility extends JsonResource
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
            'name' => $this->name,
            'code' => $this->code,
            'npi' => $this->npi,
            'tax_id' => $this->tax_id,
            'address' => $this->address,
            'enabled' => $this->enabled,
            $this->mergeWhen($this->users, [
                'users' => $this->users ? : [],
            ]),
            'user_detail' => $this->user_detail ?? []
        ];
    }
}
