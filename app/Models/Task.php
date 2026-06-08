<?php

namespace App\Models;

use App\Casts\Json;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
//    const STATUS_STUCK = 0;
//    const STATUS_WORKING = 1;
//    const STATUS_DONE = 2;
    use SoftDeletes;
    const STATE_ARCHIVE = 0;
    const STATE_ACTIVE = 1;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'description', 'status', 'due_date', 'order', 'state',
        'user_id', 'owner_id', 'resident_id', 'balance_id', 'workflow_id',
        'task_template_id', 'created_at', 'badge', 'temp_user_id', 'association',
        'bucket_name', 'bucket_name_current', 'facility_id', 'payer_id', 'payer_type_id',
        'company_id', 'staff_id', 'association_label', 'position'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'badge' => Json::class,
        'position' => Json::class,
    ];

    /**
     * @param $value
     * @return bool|string
     */
    public function getDueDateAttribute($value)
    {
        return Carbon::parse($value)->format('m/d/y');
    }

    /**
     * Get the user that create the task.
     */
    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /**
     * Get the owner that assigned the task.
     */
    public function owner()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /**
     * Get the resident that owns the task.
     */
    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }

    /**
     * Get the balance that owns the task.
     */
    public function balance()
    {
        return $this->belongsTo(Balance::class)->withTrashed()->with('payer');
    }

    /**
     * Get the facility that owns the task.
     */
    public function facility()
    {
        return $this->morphTo(Facility::class, 'association', 'facility_id');
    }

    /**
     * Get the workflow that owns the task.
     */
    public function workflow()
    {
        return $this->belongsTo(Workflow::class);
    }

    /**
     * Get the notes for the task.
     */
    public function notes()
    {
        return $this->morphMany(Note::class, 'notable');
    }

    /**
     * Get the logs for the task.
     */
    public function logs()
    {
        return $this->hasMany(Log::class);
    }

    /**
     * @return BelongsTo
     */
    public function taskTemplate(): BelongsTo
    {
        return $this->belongsTo(TaskTemplate::class, 'task_template_id');
    }

    public function attachFiles()
    {
        return $this->morphMany(AttachFile::class, 'notable');
    }

    /**
     * Default value for badge field
     *
     * @return array
     */
    public static function badgeDefaultValue()
    {
        return [
            'all' => [
                'Task Notes' =>
                    [
                        'count' => 0,
                        'updated_at' => Carbon::now()->toDateTimeString()
                    ],
                'updated_at' => Carbon::now()->toDateTimeString()
            ]
        ];
    }

    public function scopeActiveByWorkflowIds($query, $workflowIds){
        return $query->whereIn('workflow_id', $workflowIds)->where('state', self::STATE_ACTIVE);
    }

    public function payer()
    {
        return $this->belongsTo(Payer::class);
    }

    public function payerType()
    {
        return $this->belongsTo(PayerType::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'staff_id');
    }

    public function getUserNotification()
    {
        $notification = $this->notifications()->where('user_id', auth()->user()->id);
        if ($notification->count() > 0) {
            return $notification->first();
        }
        return null;
    }

    public function notifications()
    {
        return $this->morphMany(Notification::class, 'notable');
    }

    public function scopeReminderDescription($query)
    {
        return $query->where('description', 'LIKE', '%This is a reminder to follow up on this Note from%');
    }

    public function scopeCreatedAtExact($query, $timestamp)
    {
        return $query->whereRaw("DATE_FORMAT(created_at, '%Y-%m-%d %H:%i') = ?", [
            Carbon::parse($timestamp)->format('Y-m-d H:i')
        ]);

    }

    /**
     * Get the facility that is associated with task.
     */
    public function taskFacility()
    {
        return $this->belongsTo(Facility::class, 'facility_id');
    }

    public function recurringTask()
    {
        return $this->hasOne(TasksRecurring::class, 'task_id')
            ->latestOfMany(); // automatically fetches the record with the highest id
    }
}
