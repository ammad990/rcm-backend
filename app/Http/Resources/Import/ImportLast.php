<?php

namespace App\Http\Resources\Import;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class ImportLast extends JsonResource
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
            'exported_at' => $this->resource['last_import'] && $this->resource['last_import']->count() ?
                Carbon::parse($this['last_import']->exported_at, env('DEFAULT_REPORT_TIMEZONE'))->setTimezone($request->headers->get('timezone'))->format('m/d/y, g:ia') : '',
            'color_shifted_at' => $this['last_color_shift'] ? Carbon::parse($this['last_color_shift']->exported_at, env('DEFAULT_REPORT_TIMEZONE'))->format('m/d/y, g:ia') : ''
        ];
    }
}
