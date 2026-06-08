<?php

namespace App\Http\Resources\Resident;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class ResidentInfoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            "summary" => $this->summary,
            "creator_id" => $this->creator_id,
            "editor_id" =>  $this->editor_id,
            "created_at" => $this->formatDate($this->created_at, $request),
            "updated_at" => $this->formatDate($this->updated_at, $request),
        ];
    }

    private function formatDate($date, $request)
    {
        return $date
            ? Carbon::parse($date, env('DEFAULT_REPORT_TIMEZONE'))
                ->setTimezone($request->headers->get('timezone'))
                ->format('m/d/y, g:ia')
            : '';
    }
}
