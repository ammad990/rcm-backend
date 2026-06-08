<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Auth;
use App\Helpers\ARPCache;
use Illuminate\Support\Str;

class Company extends Model
{
    use HasFactory;

    const SYMPHONY_NETWORK_ID = 38;
    const SYMPHONY_NETWORK_CURRENT_ID = 41;
    const COMPANYDataRelay = [5,27,36,43,44,46,48,50,51,54,55,57,58,59,60,61,62,63,64,65,66,67,68,69,70];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'external_id', 'website', 'is_24_buckets'
    ];

    /**
     * Get the users for the company.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'company_id');
    }

    /**
     * Get the admins for the company.
     */
    public function admins()
    {
        return $this->hasManyThrough(RoleUser::class, User::class)->where('role_id', Role::getRoleId(Role::ROLE_ADMIN));
    }

    /**
     * Get the facilities for the company.
     */
    public function facilities()
    {
        return $this->hasMany(Facility::class);
    }

    /**
     * Get the balances for the company.
     */
    public function balances()
    {
        return $this->hasMany(Balance::class);
    }

    /**
     * Get the workflows for the company.
     */
    public function workflows()
    {
        return $this->hasMany(Workflow::class);
    }

    /**
     * Get the workflow template for the company
     * @return HasMany
     */
    public function workflowTemplates(): HasMany
    {
        return $this->hasMany(WorkflowTemplate::class);
    }

    /**
     *  The reports that belong to the company.
     */
    public function reports()
    {
        return $this->belongsToMany(Report::class)->withPivot('update_interval_m', 'update_start_time')->withTimestamps();
    }

    /**
     *  The positions that belong to the company.
     */
    public function positions()
    {
        return $this->belongsToMany(Position::class)->withTimestamps()->withPivot(['name', 'one_per_facility', 'required_per_facility', 'popover']);
    }

    public function companyPositions(){
        return $this->hasMany(CompanyPosition::class);
    }

    /**
     * The positions that belong to the roles of company.
     */
    public function rolePositions()
    {
        return $this->belongsToMany(Position::class, 'company_role_position')->withTimestamps();
    }

    public function colorLabels()
    {
        return $this->hasMany(ColorLabel::class);
    }

    public static function companyId()
    {
        return Company::where('id', auth()->user()->company_id)->first();
    }

    /**
     * @return HasMany
     */
    public function settings(): HasMany
    {
        return $this->hasMany(Setting::class);
    }

    public function scopeHas24Buckets($query, $externalId = null)
    {
        if($externalId) {
            $query->whereExternalId($externalId);
        }
        return $query->where('is_24_buckets', 1);
    }

    /**
     * Clear the cache for the given company.
     *
     * @param int $companyId
     * @param string $options Options for clearing specific cache types (e.g., 'all', 'payer_types').
     * @return void
     */
    public static function clearCompanyCache(int $companyId, string $options = 'all'): void
    {
        $cacheKeys = [
            'payer_types' => ["BALANCE_FILTERS_PAYER_TYPES_{$companyId}"],
            'facilities' => ["BALANCE_FILTERS_FACILITIES_{$companyId}"],
            'insurance' => ["BALANCE_FILTERS_INSURANCE_{$companyId}"],
            'payers' => ["BALANCE_FILTERS_PAYERS_{$companyId}"],
            'all' => [
                "BALANCE_CACHE_AGGREGATED_{$companyId}",
                "BALANCE_CACHE_PAGINATED_{$companyId}",
                "BALANCE_FILTERS_PAYER_TYPES_{$companyId}",
                "BALANCE_FILTERS_FACILITIES_{$companyId}",
                "BALANCE_FILTERS_INSURANCE_{$companyId}",
                "BALANCE_FILTERS_PAYERS_{$companyId}",
                "FACILITIES_FOR_COMPANY_{$companyId}",
            ],
        ];

        try {
            foreach ($cacheKeys as $key => $keys) {
                if (Str::contains($options, $key)) {
                    ARPCache::del($keys);
                }
            }
        } catch (\Exception $e) {
            \Log::error("Failed to clear cache for company ID {$companyId}. Options: '{$options}'. Error: " . $e->getMessage());
        }
    }
}
