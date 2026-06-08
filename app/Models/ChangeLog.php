<?php

namespace App\Models;

use App\Casts\Json;
use Illuminate\Database\Eloquent\Model;

class ChangeLog extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'editor_id',
        'eventable_id',
        'eventable_type',
        'event',
        'field_name',
        'old_value',
        'new_value',
        'comment'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'old_value' => Json::class,
        'new_value' => Json::class,
    ];

}
