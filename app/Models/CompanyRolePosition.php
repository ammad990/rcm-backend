<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyRolePosition extends Model
{
    use HasFactory;
    protected $table = 'company_role_position';
    protected $fillable = ['role_id', 'company_id', 'position_id'];
}