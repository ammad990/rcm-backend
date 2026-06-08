<?php

namespace App\Http\Resources\Balance;

use App\Http\Resources\User\UserShort;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class BucketColorLogs extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $bucketBalance = json_decode($this->additional_data, true);
        $bucketBalance = array_combine(array_keys($bucketBalance), array_values($bucketBalance));

        return array_merge([
            'id' => $this->id,
            'description' => $this->description,
            'created_at' => $this->formatDate($this->created_at),
            'updated_at' => $this->formatDate($this->updated_at),
            'user' => new UserShort($this->user),
        ], $bucketBalance);
    }

    private function formatDate($date)
    {
        return $date ? Carbon::parse($date)->format('D m/d/Y h:i:sa') : $date;
    }
}
