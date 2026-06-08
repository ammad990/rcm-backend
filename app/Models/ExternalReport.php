<?php

namespace app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExternalReport extends Model
{

    protected $fillable = [
        'name', 'url', 'company_id', 'user_id', 'only_admins', 'created_at', 'updated_at', 'gl_codes'
    ];

    protected $casts = [
        'gl_codes' => 'array',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class)->withTrashed();
    }

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }
}
