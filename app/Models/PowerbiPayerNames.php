<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class PowerbiPayerNames extends Model
{
    public function type()
    {
        return $this->belongsTo(PowerbiPayerTypes::class,'payer_type_id');
    }
}
