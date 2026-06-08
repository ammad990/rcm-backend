<?php

namespace App\Observers;

use App\ARP\Company\Services\CompanyService;
use App\Models\Company;
use Illuminate\Support\Facades\Cache;

class CompanyObserver
{

    public function __construct(){
    }
    /**
     * Handle the Company "created" event.
     *
     * @param  \App\Models\Company  $company
     * @return void
     */
    public function created(Company $company)
    {
        $this->reCache24Buckets();
    }

    /**
     * Handle the Company "updated" event.
     *
     * @param  \App\Models\Company  $company
     * @return void
     */
    public function updated(Company $company)
    {
        $this->reCache24Buckets();
    }

    /**
     * Handle the Company "deleted" event.
     *
     * @param  \App\Models\Company  $company
     * @return void
     */
    public function deleted(Company $company)
    {
        $this->reCache24Buckets();
    }

    /**
     * Handle the Company "restored" event.
     *
     * @param  \App\Models\Company  $company
     * @return void
     */
    public function restored(Company $company)
    {
        $this->reCache24Buckets();
    }

    /**
     * Handle the Company "force deleted" event.
     *
     * @param  \App\Models\Company  $company
     * @return void
     */
    public function forceDeleted(Company $company)
    {
        $this->reCache24Buckets();
    }

    private function reCache24Buckets(){
        Cache::forget('companies-24-buckets');
        return CompanyService::get24BucketCompanies();
    }
}
