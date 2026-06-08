<?php

namespace App\Models;

use App\Casts\Json;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class BucketDetail extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'balance_id', 'user_id', 'bucket_name', 'bucket_name_current', 'bucket_balance', 'color', 'count_bucket_notes', 'count_users_watched_notes'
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
     * Get the user that owns the log.
     */
    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /**
     * Get the balance that owns the comment.
     */
    public function balance()
    {
        return $this->belongsTo(Balance::class)->withTrashed();
    }
}
