<?php

namespace App\Providers;

use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable as UserContract;
use App\Helpers\ARPCache;

class CachedUserProvider extends EloquentUserProvider
{

    const CACHE_EXPIRY_TIME = 60 * 30 * 1;


    /**
     * Retrieve a user by their unique identifier.
     *
     * @param  mixed  $identifier
     * @return \Illuminate\Contracts\Auth\Authenticatable|null
     */
    public function retrieveById($identifier)
    {
        $cacheKey = "user:{$identifier}";

        if (ARPCache::has($cacheKey)) {
            return ARPCache::get($cacheKey);
        }
    
        $result = parent::retrieveById($identifier);
        $result?->load('roles', 'company');
        $result?->loadCount('roles');
        $result?->loadCount('company');
    
        ARPCache::set($cacheKey, $result, self::CACHE_EXPIRY_TIME);
    
        return $result;
    }
}