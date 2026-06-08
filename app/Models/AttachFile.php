<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AttachFile extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'notable_type', 'notable_id', 'notable_balance', 'notable_bucket', 'notable_bucket_current', 'notable_date',
        'user_id', 'file_name', 'file_size', 'mime_type', 'url',
        'created_at', 'updated_at', 'deleted_at'
    ];

    public function notable()
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }
}
