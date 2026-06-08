<?php

namespace App\Http\Resources\Balance;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Resident\ResidentShort;

class Bucket extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'balance_id' => $this->id,
            'resident' => new ResidentShort($this->resident),
            'payer_desc' => $this->payer->desc,
            'bucket_name' => $this->bucket->bucket_name,
            'bucket_total' => $this->{$this->bucket->bucket_name},
            'bucket_color' => $this->bucket->details ? $this->bucket->details->color : null,
            'bucket_info' => BalanceInfo::collection($this->bucket->bucket_info),
        ];
    }
}
