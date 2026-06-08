<?php

namespace App\Observers;

use App\Models\ColorLabel;
use App\Helpers\ARPCache;

class ColorLabelObserver
{
    /**
     * Handle the ColorLabel "created" event.
     *
     * @param  \App\Models\ColorLabel  $colorLabel
     * @return void
     */
    public function created(ColorLabel $colorLabel)
    {
        $this->handleColorLabelCaching($colorLabel);
    }

    /**
     * Handle the ColorLabel "updated" event.
     *
     * @param  \App\Models\ColorLabel  $colorLabel
     * @return void
     */
    public function updated(ColorLabel $colorLabel)
    {
        $this->handleColorLabelCaching($colorLabel);
    }

    /**
     * Handle the ColorLabel "deleted" event.
     *
     * @param  \App\Models\ColorLabel  $colorLabel
     * @return void
     */
    public function deleted(ColorLabel $colorLabel)
    {
        $this->handleColorLabelCaching($colorLabel);
    }

    /**
     * Handle the ColorLabel "restored" event.
     *
     * @param  \App\Models\ColorLabel  $colorLabel
     * @return void
     */
    public function restored(ColorLabel $colorLabel)
    {
        $this->handleColorLabelCaching($colorLabel);
    }

    /**
     * Handle the ColorLabel "force deleted" event.
     *
     * @param  \App\Models\ColorLabel  $colorLabel
     * @return void
     */
    public function forceDeleted(ColorLabel $colorLabel)
    {
        $this->handleColorLabelCaching($colorLabel);
    }


    /**
     * Handle the color label caching behavior.
     * 
     * @param  \App\Models\ColorLabel  $colorLabel
     * @return void
     */
    private function handleColorLabelCaching(ColorLabel $colorLabel)
    {
        ARPCache::Del("COLOR_LABELS_FOR_COMPANY_{$colorLabel->company_id}");
    }
}
