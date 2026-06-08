<?php

namespace App\Models;

use App\Casts\Json;
use Illuminate\Database\Eloquent\Model;

class BalanceBadges extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'count_balance_notes', 'count_task_notes', 'count_users_watched_notes', 'balance_color'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'count_users_watched_notes' => Json::class,
    ];

    /**
     * Get the balance that owns the comment.
     */
    public function balance()
    {
        return $this->belongsTo(Balance::class);
    }

}
