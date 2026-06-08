<?php

namespace App\Observers;

use App\Models\Payer;
use App\Models\Company;


class PayerObserver
{
    /**
     * Handle the Payer "created" event.
     *
     * @param  \App\Models\Payer  $payer
     * @return void
     */
    public function created(Payer $payer)
    {
        
        $this->handlePayerCaching($payer);
    }

    /**
     * Handle the Payer "updated" event.
     *
     * @param  \App\Models\Payer  $payer
     * @return void
     */
    public function updated(Payer $payer)
    {
        
        $this->handlePayerCaching($payer);
    }

    /**
     * Handle the Payer "deleted" event.
     *
     * @param  \App\Models\Payer  $payer
     * @return void
     */
    public function deleted(Payer $payer)
    {
        
        $this->handlePayerCaching($payer);
    }

    /**
     * Handle the Payer "restored" event.
     *
     * @param  \App\Models\Payer  $payer
     * @return void
     */
    public function restored(Payer $payer)
    {
        
        $this->handlePayerCaching($payer);
    }

    /**
     * Handle the Payer "force deleted" event.
     *
     * @param  \App\Models\Payer  $payer
     * @return void
     */
    public function forceDeleted(Payer $payer)
    {
        
        $this->handlePayerCaching($payer);
    }


    /**
     * Handle the payer caching behavior.
     * 
     * @param  \App\Models\Payer  $payer
     * @return void
     */
    private function handlePayerCaching(Payer $payer)
    {
        $companyId = $payer->company_id;

        Company::clearCompanyCache($companyId);
    }
}
