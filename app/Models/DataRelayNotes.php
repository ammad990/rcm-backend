<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataRelayNotes extends Model
{

    const CREATED_AT = 'arp_created_at';
    const UPDATED_AT = 'arp_updated_at';
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'data_relay_notes';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['balance_id', 'resident_id'];

    public function balance()
    {
        return $this->belongsTo(Balance::class, 'balance_id');
    }
}
