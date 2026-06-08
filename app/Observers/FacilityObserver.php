<?php

namespace App\Observers;

use App\Models\Facility;
use App\Models\Company;


class FacilityObserver
{
    /**
     * Handle the Facility "created" event.
     *
     * @param  \App\Models\Facility  $facility
     * @return void
     */
    public function created(Facility $facility)
    {
        $this->handleFacilityCaching($facility);
    }

    /**
     * Handle the Facility "updated" event.
     *
     * @param  \App\Models\Facility  $facility
     * @return void
     */
    public function updated(Facility $facility)
    {
        $this->handleFacilityCaching($facility);
    }

    /**
     * Handle the Facility "deleted" event.
     *
     * @param  \App\Models\Facility  $facility
     * @return void
     */
    public function deleted(Facility $facility)
    {
        $this->handleFacilityCaching($facility);
    }

    /**
     * Handle the Facility "restored" event.
     *
     * @param  \App\Models\Facility  $facility
     * @return void
     */
    public function restored(Facility $facility)
    {
        $this->handleFacilityCaching($facility);
    }

    /**
     * Handle the Facility "force deleted" event.
     *
     * @param  \App\Models\Facility  $facility
     * @return void
     */
    public function forceDeleted(Facility $facility)
    {
        $this->handleFacilityCaching($facility);
    }


    /**
     * Handle the facility caching behavior.
     * 
     * @param  \App\Models\Facility  $facility
     * @return void
     */
    private function handleFacilityCaching(Facility $facility)
    {
        $companyId = $facility->company_id;

        Company::clearCompanyCache($companyId);
    }

}
