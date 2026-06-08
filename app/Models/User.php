<?php

namespace App\Models;


use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Helpers\ARPCache;
use Illuminate\Support\Facades\Auth;
use App\Models\Company;
use Illuminate\Support\Str;
use Firebase\JWT\JWT;
use Carbon\Carbon;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable, SoftDeletes, HasFactory;

    const MAIN_TASKS_ADMIN = 1;
    const STATISTICS_SUBSCRIPTION_DISABLE = 0;
    const STATISTICS_SUBSCRIPTION_DAILY = 1;
    const STATISTICS_SUBSCRIPTION_WEEKLY = 2;
    const STATISTICS_SUBSCRIPTION_MONTHLY = 3;
    const USER_CACHE_KEY = "CACHED_USER_";
    const CACHE_EXPIRY_TIME = 60 * 60 * 4;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'password',
        'company_id',
        'deleted_at',
        'email_notifications',
        'statistics_subscription',
        'workflow_templates_editor',
        'inbox_bulk_delete',
        'main_tasks_admin',
        'trigger_workflow_balance',
        'can_edit_color'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function getUsers($foreignKey, $relatedKey)
    {
        return $this->belongsToMany(User::class, 'user_user', $foreignKey, $relatedKey)->withTimestamps()->with('company');
    }

    /**
     * The child users that belong to the parent user.
     */
    public function child_users()
    {
        return $this->getUsers('parent_user_id', 'child_user_id');
    }

    /**
     * The parent users that belong to the child user.
     */
    public function parent_users()
    {
        return $this->getUsers('child_user_id', 'parent_user_id');
    }

    /**
     * The roles that belong to the user.
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class)->withTimestamps();
    }

    /**
     * Get the company that owns the user.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id')->where('is_visible', 1);
    }

    /**
     * The facilities that belong to the user.
     */
    public function facilities()
    {
        return $this->belongsToMany(Facility::class)->withTimestamps();
    }

    /**
     * The facilities that belong to the user.
     */
    public function enabled_facilities()
    {
        return $this->belongsToMany(Facility::class)->where('facilities.enabled', 1);
    }

    public function facilitiesWithUser()
    {
        return $this->belongsToMany(Facility::class, 'facility_user')->withTimestamps()->withPivot('position_id')->with('users');
    }

    /**
     * The positions that belong to the user.
     */
    public function positions()
    {
        return $this->belongsToMany(Position::class, 'facility_user', 'user_id', 'position_id')->withTimestamps()->withPivot('facility_id');
    }

    /**
     * Get the tasks for which user is owner.
     */
    public function ownerTasks()
    {
        return $this->hasMany(Task::class, 'owner_id', 'id');
    }

    /**
     * Find the user instance for the given username.
     *
     * @param string $username
     * @return User
     */
    public function findForPassport($username)
    {
        return $this->where('email', $username)->first();
    }

    public function isSuperAdmin()
    {
        $cacheKey = self::getCacheKey($this->id);
        $field = 'is_super_admin';

        if (ARPCache::hexists($cacheKey, $field)) {
            return ARPCache::hget($cacheKey, $field);
        }

        $isSuperAdmin = $this->roles()->where('name', Role::ROLE_SUPER_ADMIN)->count() > 0 ? true : false;

        ARPCache::setWithExpiry($cacheKey, $field, $isSuperAdmin, self::CACHE_EXPIRY_TIME);

        return $isSuperAdmin;
    }

    public function isAdmin()
    {
        $cacheKey = self::getCacheKey($this->id);
        $field = 'is_admin';

        if (ARPCache::hexists($cacheKey, $field)) {
            return ARPCache::hget($cacheKey, $field);
        }

        $isAdmin = $this->roles()->where('name', Role::ROLE_ADMIN)->count() > 0 ? true : false;

        ARPCache::setWithExpiry($cacheKey, $field, $isAdmin, self::CACHE_EXPIRY_TIME);

        return $isAdmin;
    }

    public function isStaff()
    {
        $cacheKey = self::getCacheKey($this->id);
        $field = 'is_staff';

        if (ARPCache::hexists($cacheKey, $field)) {
            return ARPCache::hget($cacheKey, $field);
        }

        $isStaff = $this->roles()->where('name', Role::ROLE_STAFF)->count() > 0 ? true : false;

        ARPCache::setWithExpiry($cacheKey, $field, $isStaff, self::CACHE_EXPIRY_TIME);

        return $isStaff;
    }

    public function hasRole()
    {
        $cacheKey = self::getCacheKey($this->id);
        $field = 'has_role';

        if (ARPCache::hexists($cacheKey, $field)) {
            return ARPCache::hget($cacheKey, $field);
        }

        $hasRole = $this->roles()->count() ? true : false;

        ARPCache::setWithExpiry($cacheKey, $field, $hasRole, self::CACHE_EXPIRY_TIME);

        return $hasRole;
    }

    static public function getCacheKey($userId)
    {
        return self::USER_CACHE_KEY . $userId;
    }

    static public function getCurrentUserCompanyId()
    {
        $userId = Auth::id();
        $cacheKey = self::getCacheKey($userId);
        $field = 'company_id';

        if (ARPCache::hexists($cacheKey, $field)) {
            return ARPCache::hget($cacheKey, $field);
        }

        $companyId = Auth::user()?->company_id;

        if ($companyId) {
            ARPCache::setWithExpiry($cacheKey, $field, $companyId, self::CACHE_EXPIRY_TIME);
        }

        return $companyId;
    }

    public function clearUserCache()
    {
        try {
            if ($this?->id){
                ARPCache::forget("user:{$this->id}");
                ARPCache::del(self::getCacheKey($this->id));
            }
        } catch (\Exception $e) {
            \Log::error($e->getMessage());
        }
    }


    public function clearCompanyCache()
    {
        try {

            $companyId = $this->company_id;


            $this?->clearUserCache();
            Company::clearCompanyCache($companyId);
        } catch (\Exception $e) {
            \Log::error($e->getMessage());
        }

    }

    public function createToken($text)
    {
        $payload = [
            'sub' => $this->id,
            'exp' => time() + 60 * 60 * 12,
        ];
        $token = (object) [
            'accessToken' => JWT::encode($payload, Str::random(60), 'HS256'),
            'token' => (object) [
                'expires_at' => Carbon::now()->addHours(12),
            ],
        ];
        return $token;
    }
    public function permissions()
    {
        return $this->hasOne(UserPermission::class);
    }
}
