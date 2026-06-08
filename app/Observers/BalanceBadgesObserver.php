<?php

namespace App\Observers;

use App\Models\BalanceBadges;
use App\Models\Company;

class BalanceBadgesObserver
{
    /**
     * Handle the BalanceBadges "created" event.
     *
     * @param  \App\Models\BalanceBadges  $balanceBadge
     * @return void
     */
    public function created(BalanceBadges $balanceBadge)
    {
        $this->handleBalanceCaching($balanceBadge);
    }

    /**
     * Handle the BalanceBadges "updated" event.
     *
     * @param  \App\Models\BalanceBadges  $balanceBadge
     * @return void
     */
    public function updated(BalanceBadges $balanceBadge)
    {
        $this->handleBalanceCaching($balanceBadge);
    }

    /**
     * Handle the BalanceBadges "deleted" event.
     *
     * @param  \App\Models\BalanceBadges  $balanceBadge
     * @return void
     */
    public function deleted(BalanceBadges $balanceBadge)
    {
        $this->handleBalanceCaching($balanceBadge);
    }

    /**
     * Handle the BalanceBadges "restored" event.
     *
     * @param  \App\Models\BalanceBadges  $balanceBadge
     * @return void
     */
    public function restored(BalanceBadges $balanceBadge)
    {
        $this->handleBalanceCaching($balanceBadge);
    }

    /**
     * Handle the BalanceBadges "force deleted" event.
     *
     * @param  \App\Models\BalanceBadges  $balanceBadge
     * @return void
     */
    public function forceDeleted(BalanceBadges $balanceBadge)
    {
        $this->handleBalanceCaching($balanceBadge);
    }

    public function handleBalanceCaching(BalanceBadges $balanceBadge)
    {
        $companyId = $balanceBadge?->balance?->company_id;
        if ($companyId !== null) {
            Company::clearCompanyCache($companyId, 'payer_types,facilities,insurance,payers');
        }
    }
}
