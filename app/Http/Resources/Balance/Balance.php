<?php

namespace App\Http\Resources\Balance;

use App\Models\Resident;
use App\Models\Workflow;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Resident\ResidentWithContact as ResidentResource;
use App\Http\Resources\Payer\Payer as PayerResource;
use App\Http\Resources\Workflow\Workflow as WorkflowResource;

class Balance extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $resident = Resident::find($this->resident_id);
        return [
            'id' => $this->id,
            'insurance' => $this->insurance_co,
            'policy_number' => $this->policy_number,
            'resident' => new ResidentResource($resident),
            'payer' => $this->payer ? new PayerResource($this->payer) : [],
            'workflow' => new WorkflowResource(Workflow::where('balance_id',$this->id)->first()),
        ];
    }
}
