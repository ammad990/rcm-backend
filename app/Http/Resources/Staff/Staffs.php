<?php

namespace App\Http\Resources\Staff;

use App\Http\Resources\Company\Company;
use Auth;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Role\Role as RoleResource;

class Staffs extends JsonResource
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
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'company' => new Company($this->company),
        ];
    }
}
