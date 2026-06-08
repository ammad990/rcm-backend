<?php

namespace App\Models;

use App\Casts\Json;
use Illuminate\Database\Eloquent\Model;

class Support extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'support';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'email_template_id', 'company_id', 'user_id',
        'topic', 'category', 'details', 'attachments'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'attachments' => Json::class,
    ];
}
