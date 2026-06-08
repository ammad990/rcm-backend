<?php

namespace App\Http\Resources\Balance;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\User\UserShort;

class BucketNotes extends JsonResource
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
            'bucket_name' => $this->bucket_name,
            'bucket_name_current' => $this->bucket_name_current,
            'bucket_balance' => $this->bucket_balance,
            'note' => $this->note,
            'bucket_date' => $this->bucket_date,
            'created_at' => $this->formatDate($this->created_at),
            'updated_at' => $this->formatDate($this->updated_at),
            'deleted_at' => $this->formatDate($this->deleted_at),
            'user' => new UserShort($this->user),
        ];
    }

    /**
     * @param $date
     * @return string
     */
    private function formatDate($date)
    {
        return $date ? Carbon::parse($date)->format('D m/d/Y h:i:sa') : $date;
    }
}
