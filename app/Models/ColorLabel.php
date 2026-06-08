<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Auth;

class ColorLabel extends Model
{
    use HasFactory;

    protected $fillable = [
        'hex_color',
        'label'
    ];

    public function userOrder()
    {
        return $this->hasOne(ColorLabelOrder::class);
    }

    public function bucketDetails()
    {
        return $this->hasMany(BucketDetail::class, 'color', 'hex_color')
            ->whereHas('balance', function ($query) {
            $query->where('company_id', Auth::user()->company_id);
        });
    }
}
