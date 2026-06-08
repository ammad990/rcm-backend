<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyTaskStatuses extends Model
{
    protected $table = 'task_status_company';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'enabled', 'company_id', 'task_status_id'
    ];

    /**
     * Get the status record associated with the Company Task Status.
     */
    public function status()
    {
        return $this->hasOne(TaskStatuses::class, 'id', 'task_status_id');
    }
}
