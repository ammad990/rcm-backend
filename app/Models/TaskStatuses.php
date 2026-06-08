<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskStatuses extends Model
{
    const STATUS_DISABLED = 0;
    const STATUS_ENABLED = 1;

    const STATUS_ORIGINAL_NAME_STUCK = 'Stuck';
    const STATUS_ORIGINAL_NAME_WORKING = 'Working';
    const STATUS_ORIGINAL_NAME_DONE = 'Done';
    const STATUS_ORIGINAL_NAME_NOT_NEEDED = 'Not needed';

    const STATUS_CATEGORY_DONE = 'done';
    const STATUS_CATEGORY_NOT_DONE = 'not done';

    const NOT_NEEDED_CODE = 4;
    const STATUS_DELETED = ['name' => 'Deleted', 'code' => 'deleted', 'id' => "-1"];
    const STATUS_NOT_YET_TRIGGERED = ['name' => 'Not yet triggered', 'code' => 'not_triggered', 'id' => "-2"];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'code', 'category', 'description', 'color', 'default'
    ];

    public function companyTaskStatuses()
    {
        return $this->hasMany(CompanyTaskStatuses::class, 'task_status_id');
    }

    public function scopeWithCompanyTaskStatuses($query, int $companyId)
    {
        return $query->with(['companyTaskStatuses' => function ($q) use ($companyId) {
            $q->where('company_id', $companyId);
        }]);
    }
}
