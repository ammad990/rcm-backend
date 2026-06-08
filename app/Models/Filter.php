<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class Filter extends Model
{
    protected $fillable = [
        'title', 'data', 'type', 'company_id', 'default', 'availability'
    ];

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected static function boot()
    {
        parent::boot();
        self::creating(function (Model $model) {
            $model->uuid = Str::uuid();
            $model->user_id = Auth::id();
            $model->company_id = Auth::user()->company_id;
        });
    }
}
