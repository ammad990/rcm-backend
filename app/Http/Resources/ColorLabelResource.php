<?php

namespace App\Http\Resources;


use App\Models\BucketDetail;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class ColorLabelResource extends JsonResource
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
            'id' => $this->id,
            'hex_color' => $this->hex_color,
            'label' => $this->label,
            'company_id' => $this->company_id,
            'order' => $this->order,
            'total_uses' => $this->bucketDetails->count()
        ];
    }
}
