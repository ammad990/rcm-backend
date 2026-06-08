<?php

namespace App\Http\Resources\Setting;

use App\Models\User;

use App\Http\Resources\User\UserShort as UserResource;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class Setting extends JsonResource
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
            'category_name' => $this->category_name,
            'name' => $this->name,
            'state' => $this->state,
            'code' => $this->code,
            'detail' => $this->detail,
            'user_id' => new UserResource(User::withTrashed()->find($this->user_id)),
            'updated_at' => $this->formatDate($this->updated_at),
        ];
    }

    private function formatDate($date, $format = 'Y-m-d')
    {
        return $date ? Carbon::parse($date)->format($format) : $date;
    }
}
