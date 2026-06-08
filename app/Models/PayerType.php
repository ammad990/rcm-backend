<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayerType extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'company_id'
    ];
    /**
     * The Workflows that belong to the Payer Type.
     */
    public function workflows()
    {
        return $this->hasMany(Workflow::class);
    }
}
