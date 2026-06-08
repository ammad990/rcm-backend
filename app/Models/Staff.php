<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    const STAFF_TYPE = 'employee';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'staff_id', 'first_name', 'last_name', 'email', 'active', 'company_id', 'created_at', 'updated_at'
    ];
    public function workflows()
    {
        return $this->hasMany(Workflow::class);
    }
}
