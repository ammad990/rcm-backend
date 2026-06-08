<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Resources\Json\JsonResource;

class ARTotalSumResource extends JsonResource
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
            'total' => number_format($this['balanceTotalSum'],2),
            'completeWorkflows' => number_format($this['completeWorkflowsBalanceTotalSum'], 2),
            'incompleteOntimeWorkflows' => number_format($this['incompleteOntimeWorkflowsBalanceTotalSum'], 2),
            'incompleteOverdueWorkflows' => number_format($this['incompleteOverdueWorkflowsBalanceTotalSum'], 2),
            'balancesWithoutWorkflows' => number_format($this['balancesWithoutWorkflowsTotalSum'], 2),
            'controlTotal' => number_format($this['completeWorkflowsBalanceTotalSum']+
                              $this['incompleteOntimeWorkflowsBalanceTotalSum']+
                              $this['incompleteOverdueWorkflowsBalanceTotalSum']+
                              $this['balancesWithoutWorkflowsTotalSum'],2),
        ];
    }
}
