<?php
namespace App\LaravelPassportCacheToken;

use Illuminate\Support\ServiceProvider;
use Laravel\Passport\TokenRepository;
use Laravel\Passport\ClientRepository;

class CacheTokenServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(TokenRepository::class, function () {
            return new CacheTokenRepository(
                \config('passport.cache.prefix'),
                \config('passport.cache.expires_in'),
                \config('passport.cache.tags', []),
                \config('passport.cache.store', \config('cache.default'))
            );
        });

        $this->app->singleton(ClientRepository::class, CacheClientRepository::class);
    }
}