<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class Role extends Model
{
    const ROLE_SUPER_ADMIN= 'super admin';
    const ROLE_ADMIN = 'admin';
    const ROLE_STAFF = 'staff';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name'
    ];

    /**
     * The users that belong to the role.
     */
    public function users()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    /**
     * The positions that belong to the role.
     */
    public function positions()
    {
        return $this->belongsToMany(Position::class, 'company_role_position')->where('company_id', Auth::user()->company_id)->withTimestamps();
    }

    public static function getRoleId($name)
    {
        return self::where('name', $name)->get()->pluck('id')->first();
    }
}
