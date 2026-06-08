<?php

namespace App\Observers;

use App\Models\PayerType;
use App\Models\Company;


class PayerTypeObserver
{
    /**
     * Handle the PayerType "created" event.
     *
     * @param  \App\Models\PayerType  $payerType
     * @return void
     */
    public function created(PayerType $payerType)
    {
        
        $this->handlePayerTypeCaching($payerType);
    }

    /**
     * Handle the PayerType "updated" event.
     *
     * @param  \App\Models\PayerType  $payerType
     * @return void
     */
    public function updated(PayerType $payerType)
    {
        
        $this->handlePayerTypeCaching($payerType);
    }

    /**
     * Handle the PayerType "deleted" event.
     *
     * @param  \App\Models\PayerType  $payerType
     * @return void
     */
    public function deleted(PayerType $payerType)
    {
        
        $this->handlePayerTypeCaching($payerType);
    }

    /**
     * Handle the PayerType "restored" event.
     *
     * @param  \App\Models\PayerType  $payerType
     * @return void
     */
    public function restored(PayerType $payerType)
    {
        
        $this->handlePayerTypeCaching($payerType);
    }

    /**
     * Handle the PayerType "force deleted" event.
     *
     * @param  \App\Models\PayerType  $payerType
     * @return void
     */
    public function forceDeleted(PayerType $payerType)
    {
        
        $this->handlePayerTypeCaching($payerType);
    }

    public function handlePayerTypeCaching(PayerType $payerType)
    {
        $companyId = $payerType->company_id;

        Company::clearCompanyCache($companyId);
    }
}
