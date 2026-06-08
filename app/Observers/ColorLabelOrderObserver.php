<?php

namespace App\Observers;

use App\Models\ColorLabelOrder;
use App\Helpers\ARPCache;

class ColorLabelOrderObserver
{
    /**
     * Handle the ColorLabelOrder "created" event.
     *
     * @param  \App\Models\ColorLabelOrder  $colorlabelorder
     * @return void
     */
    public function created(ColorLabelOrder $colorlabelorder)
    {
        $this->handleColorLabelOrderCaching($colorlabelorder);
    }

    /**
     * Handle the ColorLabelOrder "updated" event.
     *
     * @param  \App\Models\ColorLabelOrder  $colorlabelorder
     * @return void
     */
    public function updated(ColorLabelOrder $colorlabelorder)
    {
        $this->handleColorLabelOrderCaching($colorlabelorder);
    }

    /**
     * Handle the ColorLabelOrder "deleted" event.
     *
     * @param  \App\Models\ColorLabelOrder  $colorlabelorder
     * @return void
     */
    public function deleted(ColorLabelOrder $colorlabelorder)
    {
        $this->handleColorLabelOrderCaching($colorlabelorder);
    }

    /**
     * Handle the ColorLabelOrder "restored" event.
     *
     * @param  \App\Models\ColorLabelOrder  $colorlabelorder
     * @return void
     */
    public function restored(ColorLabelOrder $colorlabelorder)
    {
        $this->handleColorLabelOrderCaching($colorlabelorder);
    }

    /**
     * Handle the ColorLabelOrder "force deleted" event.
     *
     * @param  \App\Models\ColorLabelOrder  $colorlabelorder
     * @return void
     */
    public function forceDeleted(ColorLabelOrder $colorlabelorder)
    {
        $this->handleColorLabelOrderCaching($colorlabelorder);
    }


    /**
     * Handle the color label order caching behavior.
     * 
     * @param  \App\Models\ColorLabelOrder  $colorlabelorder
     * @return void
     */
    private function handleColorLabelOrderCaching(ColorLabelOrder $colorlabelorder)
    {
        ARPCache::Del("COLOR_LABELS_FOR_COMPANY_{$colorlabelorder->company_id}");
    }
}
