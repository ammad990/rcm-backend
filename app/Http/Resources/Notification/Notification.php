<?php

namespace app\Http\Resources\Notification;

use App\Models\User;
use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class Notification extends JsonResource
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
            'category' => $this->category,
            'user_id' => $this->user_id,
            'created_by' => $this->user->first_name.' '.$this->user->last_name,
            'created_at' => $this->formatDate($this->created_at),
            'updated_at' => $this->formatDate($this->updated_at),
            'deleted_at' => $this->formatDate($this->deleted_at),
            'read_at' => $this->formatDate($this->getUserNotification() ? $this->getUserNotification()->created_at : null),
        ];
        switch ($this->category) {
            case 'Task Note':
            case 'Balance Note':
            case 'Resident Note':
                $result['message'] = $this->message;
                $result['notable_id'] = $this->notable_id;
                $result['bucket_name'] = '';
                break;
            case 'Bucket Note':
                $result['message'] = $this->note;
                $result['notable_id'] = $this->balance_id;
                $result['bucket_name'] = $this->bucket_name_current;
                break;
            case 'Task Mention':
                $result['message'] = $this->message;
                $result['notable_id'] = $this->id;
                $result['bucket_name'] = '';
                break;
        }
        return $result;
    }

    private function formatDate($date)
    {
        return $date ? Carbon::parse($date)->format('D m/d/Y h:i:sa') : $date;
    }
}
