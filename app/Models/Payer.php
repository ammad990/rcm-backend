<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payer extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'code', 'code2', 'desc', 'type_id', 'account', 'active_ar_sum', 'company_id'
    ];

    /**
     * Get the type for the  payer.
     */
    public function type()
    {
        return $this->belongsTo(PayerType::class);
    }

    /**
     * Get the balances for the payer.
     */
    public function balances()
    {
        return $this->hasMany(Balance::class);
    }
    /**
     * The Workflows that belong to the Payer.
     */
    public function workflows()
    {
        return $this->hasMany(Workflow::class);
    }
}
