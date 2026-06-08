<?php

namespace app\Http\Resources\ExternalReport;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class ExternalReport extends JsonResource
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
            'name' => $this->name,
            'group_id' => $this->group_id,
            'report_id' => $this->report_id,
            'gl_codes' => $this->gl_codes,
        ];
    }

    private function formatDate($date)
    {
        return $date ? Carbon::parse($date)->format('D m/d/Y h:ia') : $date;
    }
}
