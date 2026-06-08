<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;
use Auth;

class Note extends Model
{
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'message', 'user_id', 'notable_id', 'created_at', 'notable_type', 'task_id'
    ];

    /**
     * Get the owning notable model.
     */
    public function notable()
    {
        return $this->morphTo();
    }

    /**
     * @param $value
     * @return bool|string
     */
    public function getCreatedAtAttribute($value)
    {
        return Carbon::parse($value)->format('m/d/y g:i:sa');
    }

    /**
     * Get the user that owns the note.
     */
    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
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
        return $this->hasOne(Task::class, 'balance_id', 'notable_id')
        ->select('id as task_id', 'name', 'description', 'due_date', 'balance_id')
        ->whereNull('bucket_name')
        ->reminderDescription()
        ->createdAtExact($this->created_at);
    }    
}
