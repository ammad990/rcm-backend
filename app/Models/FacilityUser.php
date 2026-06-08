<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FacilityUser extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'facility_id', 'user_id', 'position_id'
    ];

    /**
     * @var string
     */
    protected $table = 'facility_user';

    /**
     * Get the users that for the facility.
     */
    public function users()
    {
        return $this->hasMany(User::class, 'id', 'user_id');
    }

    /**
     * Get the users that for the facility.
     */
    public function facilities()
    {
        return $this->hasMany(Facility::class, 'id', 'facility_id');
    }
}
