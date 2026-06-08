<?php

namespace App\Observers;

use App\Models\Resident;
use App\Models\Task;
use App\Models\Company;


class ResidentObserver
{
    /**
     * Handle the Resident "created" event.
     *
     * @param  \App\Models\Resident  $resident
     * @return void
     */
    public function created(Resident $resident)
    {
        $this->handleFacilityCaching($resident);
    }

    /**
     * Handle the Resident "updated" event.
     *
     * @param  \App\Models\Resident  $resident
     * @return void
     */
    public function updated(Resident $resident)
    {
        if ($resident->wasChanged('facility_id')) {
            Task::where('resident_id', $resident->id)
                ->update(['facility_id' => $resident->facility_id]);
        }
        if ($resident->wasChanged('company_id')) {
            Task::where('resident_id', $resident->id)
                ->update(['company_id' => $resident->company_id]);
        }
        $this->handleFacilityCaching($resident);
    }

    /**
     * Handle the Resident "deleted" event.
     *
     * @param  \App\Models\Resident  $resident
     * @return void
     */
    public function deleted(Resident $resident)
    {
        $this->handleFacilityCaching($resident);
    }

    /**
     * Handle the Resident "restored" event.
     *
     * @param  \App\Models\Resident  $resident
     * @return void
     */
    public function restored(Resident $resident)
    {
        $this->handleFacilityCaching($resident);
    }

    /**
     * Handle the Resident "force deleted" event.
     *
     * @param  \App\Models\Resident  $resident
     * @return void
     */
    public function forceDeleted(Resident $resident)
    {
        $this->handleFacilityCaching($resident);
    }

    /**
     * Handle the resident caching behavior.
     * 
     * @param  \App\Models\Resident  $resident
     * @return void
     */
    private function handleFacilityCaching(Resident $resident)
    {
        $companyId = $resident->company_id;
        Company::clearCompanyCache($companyId);
    }
    
}
