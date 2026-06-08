<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Auth;

class BucketNotes extends Model
{
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'balance_id', 'user_id', 'bucket_name', 'bucket_name_current', 'bucket_balance', 'note', 'bucket_date', 'task_id'
    ];

    /**
     * Get the user that owns the log.
     */
    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /**
     * @return BelongsTo
     */
    public function balance(): BelongsTo
    {
        return $this->belongsTo(Balance::class)->withTrashed();
    }

    public function getUserNotification()
    {
        $notification = $this->notifications()->where('user_id', Auth::user()->id);
        if ($notification->count() > 0) {
            return $notification->first();
        }
        return null;
    }

    public function notifications()
    {
        return $this->morphMany(Notification::class, 'notable');
    }

    public function getTasks()
    {
        return $this->hasOne(Task::class, 'balance_id', 'balance_id')
        ->select('id as task_id', 'name', 'description', 'due_date', 'balance_id')
        ->whereNull('bucket_name')
        ->reminderDescription()
        ->createdAtExact($this->created_at);
    }   
}
