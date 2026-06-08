<?php

namespace App\Observers;

use App\Models\CompanyPosition;
use App\Helpers\ARPCache; 

class CompanyPositionObserver
{
    /**
     * Handle the CompanyPosition "created" event.
     *
     * @param  \App\Models\CompanyPosition  $position
     * @return void
     */
    public function created(CompanyPosition $position)
    {
        $this->handleFacilityCaching($position);
    }

    /**
     * Handle the CompanyPosition "updated" event.
     *
     * @param  \App\Models\CompanyPosition  $position
     * @return void
     */
    public function updated(CompanyPosition $position)
    {
        $this->handleFacilityCaching($position);
    }

    /**
     * Handle the CompanyPosition "deleted" event.
     *
     * @param  \App\Models\CompanyPosition  $position
     * @return void
     */
    public function deleted(CompanyPosition $position)
    {
        $this->handleFacilityCaching($position);
    }

    /**
     * Handle the CompanyPosition "restored" event.
     *
     * @param  \App\Models\CompanyPosition  $position
     * @return void
     */
    public function restored(CompanyPosition $position)
    {
        $this->handleFacilityCaching($position);
    }

    /**
     * Handle the CompanyPosition "force deleted" event.
     *
     * @param  \App\Models\CompanyPosition  $position
     * @return void
     */
    public function forceDeleted(CompanyPosition $position)
    {
        $this->handleFacilityCaching($position);
    }


    /**
     * Handle the position caching behavior.
     * 
     * @param  \App\Models\CompanyPosition  $position
     * @return void
     */
    private function handleFacilityCaching(CompanyPosition $position)
    {
        $companyId = $position->company_id;

        ARPCache::forget([
            "COMPANY_POSITIONS_{$companyId}",
        ]);
    }

}
