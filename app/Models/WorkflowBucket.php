<?php

namespace App\Models;

use App\Casts\Json;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class WorkflowBucket extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'balance_id', 'user_id', 'bucket_name', 'bucket_name_current', 'bucket_balance', 'bucket_date'
    ];

    /**
     * Get the balance that owns the comment.
     */
    public function balance()
    {
        return $this->belongsTo(Balance::class);
    }
        /**
     * Get the workflows for the balance.
     */
    public function workflows()
    {
        return $this->hasMany(Workflow::class, 'bucket_id');
    }
}
