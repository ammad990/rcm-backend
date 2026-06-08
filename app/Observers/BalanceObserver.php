<?php

namespace App\Observers;

use App\ARP\Workflow\Repositories\WorkflowBucketRepository;
use App\Models\Balance;
use App\Models\Company;

class BalanceObserver
{
    protected $workflowBucketRepository;

    public function __construct(WorkflowBucketRepository $workflowBucketRepository)
    {
        $this->workflowBucketRepository = $workflowBucketRepository;
    }
    /**
     * Handle the Balance "created" event.
     *
     * @param  \App\Models\Balance  $balance
     * @return void
     */
    public function created(Balance $balance)
    {
        $this->handleBalanceCaching($balance);
    }

    /**
     * Handle the Balance "updated" event.
     *
     * @param  \App\Models\Balance  $balance
     * @return void
     */
    public function updated(Balance $balance)
    {
        $this->handleBalanceCaching($balance);
    }

    /**
     * Handle the Balance "deleted" event.
     *
     * @param  \App\Models\Balance  $balance
     * @return void
     */
    public function deleted(Balance $balance)
    {
        $this->handleBalanceCaching($balance);
    }

    /**
     * Handle the Balance "restored" event.
     *
     * @param  \App\Models\Balance  $balance
     * @return void
     */
    public function restored(Balance $balance)
    {
        $this->handleBalanceCaching($balance);
    }

    /**
     * Handle the Balance "force deleted" event.
     *
     * @param  \App\Models\Balance  $balance
     * @return void
     */
    public function forceDeleted(Balance $balance)
    {
        $this->handleBalanceCaching($balance);
    }

    /**
     * Handle the balance caching behavior.
     * 
     * @param  \App\Models\Balance  $facility
     * @return void
    */
    private function handleBalanceCaching(Balance $balance)
    {
        $companyId = $balance?->company_id;

        Company::clearCompanyCache($companyId);
    }
}
