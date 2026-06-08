<?php

namespace App\Models;

use App\Casts\Json;
use Illuminate\Database\Eloquent\Model;
use App\Events\CreatedTaskOwnerRuleEvent;

class TaskOwnerRule extends Model
{

    public static $ownerTypesCustom  = 'custom';
    public static $ownerTypesUser  = 'user';
    public static $ownerTypesPosition = 'position';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'current_rule',
        'awaiting_implementation',
        'rule',
        'code',
        'report_id',
        'editor_id',
        'required',
        'company_id',
        'owner_type', 
        'owner_id'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'rule' => Json::class,
        'awaiting_implementation' => Json::class
    ];

    /**
     * The event map for the model.
     *
     * @var array
     */
    protected $dispatchesEvents = [
        'created' => CreatedTaskOwnerRuleEvent::class,
    ];

    /**
     * Get the report that owns the Task Owner Rule.
     */
    public function report()
    {
        return $this->belongsTo(Report::class);
    }

    /**
     * Get the change logs for the Task Owner Rule.
     */
    public function changeLogs()
    {
        return $this->morphMany(ChangeLog::class, 'eventable')->with('user');
    }

    public function owner(){
        return $this->morphTo();
    }
}
