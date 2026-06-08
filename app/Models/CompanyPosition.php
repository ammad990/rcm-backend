<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyPosition extends Model
{
    use HasFactory;

    protected $table = 'company_position';
    protected $fillable = ['name', 'position_id', 'required_per_facility', 'one_per_facility', 'company_id'];
}