<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GeneralNote extends Model
{
    use SoftDeletes;
   /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'general_notes';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'lastName', 'firstName', 'code', 'effectiveDate', 'noteType', 'noteText', 'revisedBy', 'revisedDate',
        'company_id', 'facility_code', 'file_created_at', 'created_at', 'updated_at', 'deleted_at'
    ];
}
