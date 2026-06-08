<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Import extends Model
{
    const STATE_START_IMPORT = 0;
    const STATE_FINISH_IMPORT = 1;

    const EVENT_UPDATE_BALANCES = 'update balances';
    const EVENT_ADD_NOTES = 'add notes';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'file_name', 'state', 'rows', 'error', 'company_id', 'exported_at', 'event',
        'non_zero_rows', 'row_shift', 'left_shift', 'color_shift'
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
