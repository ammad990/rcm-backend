<?php

namespace App\Http\Resources\Payer;

use Illuminate\Http\Resources\Json\JsonResource;

class Payers extends JsonResource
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
            'desc' => $this->desc,
            'code' => $this->code,
            'code2' => $this->code2,
            'account' => $this->account
        ];
        if (isset($this->type_id)) {
            $result['type' ] = [
                'id' => $this->type_id,
                'name' => $this->type_name,
            ];
        }
        return $result;
    }
}
