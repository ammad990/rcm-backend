<?php

namespace App\Models;

use App\Casts\Json;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'category_name', 'name', 'state', 'variants', 'detail', 'company_id', 'user_id', 'code'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'detail' => Json::class,
    ];

    const CATEGORY_INBOX_SORTING = 'inbox-sorting';
    const CATEGORY_AR_AGING_SORTING = 'ar-aging-sorting';
}
