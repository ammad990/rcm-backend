<?php

namespace App\Http\Resources\AttachFile;

use App\Models\User;
use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class AttachFile extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $logUser = User::withTrashed()->find($this->user_id);
        return [
            'id' => $this->id,
            'category' => $this->category,
            'user_id' => $this->user_id,
            'notable_name' => $this->notable_bucket_current,
            'notable_date' => $this->notable_date,
            'notable_balance' => $this->notable_balance,
            'type' => $this->type,
            'file_name' => $this->file_name,
            'file_size' => $this->file_size,
            'mime_type' => $this->mime_type,
            'url' => $this->url,
            'share_url' => $this->share_url,
            'created_by' => $logUser->first_name.' '.$logUser->last_name,
            'created_at' => $this->formatDate($this->created_at),
            'updated_at' => $this->formatDate($this->updated_at),
            'deleted_at' => $this->formatDate($this->deleted_at),
        ];
    }

    private function formatDate($date)
    {
        return $date ? Carbon::parse($date)->format('D m/d/Y h:ia') : $date;
    }
}
