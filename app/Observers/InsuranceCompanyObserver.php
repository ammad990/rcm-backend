<?php

namespace App\Observers;

use App\Models\InsuranceCompany;
use App\Models\Company;

class InsuranceCompanyObserver
{
    /**
     * Handle the InsuranceCompany "created" event.
     *
     * @param  \App\Models\InsuranceCompany  $insuranceCompany
     * @return void
     */
    public function created(InsuranceCompany $insuranceCompany)
    {
        
        $this->handleInsuranceCompanyCaching($insuranceCompany);
    }

    /**
     * Handle the InsuranceCompany "updated" event.
     *
     * @param  \App\Models\InsuranceCompany  $insuranceCompany
     * @return void
     */
    public function updated(InsuranceCompany $insuranceCompany)
    {
        
        $this->handleInsuranceCompanyCaching($insuranceCompany);
    }

    /**
     * Handle the InsuranceCompany "deleted" event.
     *
     * @param  \App\Models\InsuranceCompany  $insuranceCompany
     * @return void
     */
    public function deleted(InsuranceCompany $insuranceCompany)
    {
        
        $this->handleInsuranceCompanyCaching($insuranceCompany);
    }

    /**
     * Handle the InsuranceCompany "restored" event.
     *
     * @param  \App\Models\InsuranceCompany  $insuranceCompany
     * @return void
     */
    public function restored(InsuranceCompany $insuranceCompany)
    {
        
        $this->handleInsuranceCompanyCaching($insuranceCompany);
    }

    /**
     * Handle the InsuranceCompany "force deleted" event.
     *
     * @param  \App\Models\InsuranceCompany  $insuranceCompany
     * @return void
     */
    public function forceDeleted(InsuranceCompany $insuranceCompany)
    {
        
        $this->handleInsuranceCompanyCaching($insuranceCompany);
    }

    /**
     * Handle the insurance company caching behavior.
     * 
     * @param  \App\Models\InsuranceCompany  $insuranceCompany
     * @return void
     */
    private function handleInsuranceCompanyCaching(InsuranceCompany $insuranceCompany)
    {
        $companyId = $insuranceCompany->company_id;
        Company::clearCompanyCache($companyId, 'payer_types,facilities,insurance,payers');
    }
}
