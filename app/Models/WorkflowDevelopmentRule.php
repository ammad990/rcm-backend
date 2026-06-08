<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkflowDevelopmentRule extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'attached_to', 'code', 'company_id', 'type'
    ];
}
