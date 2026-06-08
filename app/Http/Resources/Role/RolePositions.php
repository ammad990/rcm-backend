<?php

namespace App\Http\Resources\Role;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Position\Position as PositionResource;
use Auth;

class RolePositions extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $positions = Auth::user()->company->positions()->whereIn('position_id', $this->positions->pluck('id'))->get();

        return [
            'id' => $this->id,
            'name' => $this->name,
            'positions' => PositionResource::collection($positions),
        ];
    }
}
