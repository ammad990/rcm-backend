<?php

namespace App\Providers;

use App\Models\Facility;
use App\Models\User;
use App\Models\Role;
use App\Models\Position;

use App\Policies\UserPolicy;
use App\Policies\RolePolicy;
use App\Policies\PositionPolicy;
use App\Policies\FacilityPolicy;
use App\Policies\ResidentPolicy;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Laravel\Passport\Passport;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\Hashing\Hasher as HasherContract;



class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        User::class => UserPolicy::class,
        Role::class => RolePolicy::class,
        Position::class => PositionPolicy::class,
        Facility::class => FacilityPolicy::class,
        Resident::class => ResidentPolicy::class,
    ];


     /**
         * Register any application services.
         *
         * @return void
         */
    public function register()
    {
        // Register the custom provider
        $this->app->bind('auth.cached', function($app) {
            return new CachedUserProvider($app->make(HasherContract::class), config('auth.providers.users.model'));
        });
    }



    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        Passport::personalAccessTokensExpireIn(now()->addHours(12));

        Passport::routes();

        Auth::provider('cached', function($app, array $config) {
            return $app->make('auth.cached');
        });
    }
}
