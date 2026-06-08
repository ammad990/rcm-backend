<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Log extends Model
{
    const EVENT_CREATE = 'create';
    const EVENT_OWNER = 'owner';
    const EVENT_DUE_DATE = 'due date';
    const EVENT_STATUS = 'status';
    const EVENT_DELETE = 'delete';
    const EVENT_RECUR = 'recur';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'event', 'detail', 'user_id', 'task_id', 'created_at','additional'
    ];

    /**
     * @param $value
     * @return bool|string
     */
    public function getCreatedAtAttribute($value)
    {
        return Carbon::parse($value)->format('m/d/y h:i:sa');
    }

    /**
     * Get the user that owns the log.
     */
    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }
}
