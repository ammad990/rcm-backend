<?php

namespace App\Observers;

use App\Models\FacilityUser;
use App\Helpers\ARPCache;

class FacilityUserObserver
{
    /**
     * Handle the FacilityUser "created" event.
     *
     * @param  \App\Models\FacilityUser  $facilityUser
     * @return void
     */
    public function created(FacilityUser $facilityUser)
    {
        $this->handleFacilityUserCaching($facilityUser);
    }

    /**
     * Handle the FacilityUser "updated" event.
     *
     * @param  \App\Models\FacilityUser  $facilityUser
     * @return void
     */
    public function updated(FacilityUser $facilityUser)
    {
        $this->handleFacilityUserCaching($facilityUser);
    }

    /**
     * Handle the FacilityUser "deleted" event.
     *
     * @param  \App\Models\FacilityUser  $facilityUser
     * @return void
     */
    public function deleted(FacilityUser $facilityUser)
    {
        $this->handleFacilityUserCaching($facilityUser);
    }

    /**
     * Handle the FacilityUser "restored" event.
     *
     * @param  \App\Models\FacilityUser  $facilityUser
     * @return void
     */
    public function restored(FacilityUser $facilityUser)
    {
        $this->handleFacilityUserCaching($facilityUser);
    }

    /**
     * Handle the FacilityUser "force deleted" event.
     *
     * @param  \App\Models\FacilityUser  $facilityUser
     * @return void
     */
    public function forceDeleted(FacilityUser $facilityUser)
    {
        $this->handleFacilityUserCaching($facilityUser);
    }


    /**
     * Handle the facility user caching behavior.
     * 
     * @param  \App\Models\FacilityUser  $facilityUser
     * @return void
     */
    public function handleFacilityUserCaching(FacilityUser $facilityUser)
    {
        ARPCache::Del("FACILITIES_FOR_COMPANY_{$facilityUser?->user_id}");
    }
}
    