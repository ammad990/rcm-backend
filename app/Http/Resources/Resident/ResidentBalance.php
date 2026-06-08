<?php

namespace app\Http\Resources\Resident;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;
use App\Models\Resident;

class ResidentBalance extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $balanceDetails = [
            'id' => $this->balance_id,
            'total' => $this->balance_total,
            'payer' => [
                'id' => $this->payer_id,
                'desc' => $this->payer_desc,
                'type' => $this->payer_types_name
            ],
        ];
        return $balanceDetails;
    }
}
