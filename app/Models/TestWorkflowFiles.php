<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TestWorkflowFiles extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'company_id', 'report_id', 'file_name', 'file_size', 'mime_type', 'url',
        'created_at', 'updated_at', 'deleted_at'
    ];
}
