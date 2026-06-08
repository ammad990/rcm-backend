<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NoteEMR extends Model
{
    const DATASOURCE = 'PCCDataRelay';
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'notes_emr';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'date', 'created_by', 'type', 'note', 'resident_id', 'balance_id', 'activity_id', 'data_source'
    ];

    public function balance()
    {
        return $this->belongsTo(Balance::class);
    }
}
