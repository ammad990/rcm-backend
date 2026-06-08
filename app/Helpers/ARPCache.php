<?php
namespace App\Helpers;

use Carbon\Carbon;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Cache;

class ARPCache {
    public static function hexists($rootCacheKey, $paramsKey){
        try{
            return Redis::hexists($rootCacheKey, $paramsKey);
        }catch(\Exception $e){
            return false;
        }
    }

    public static function hget($rootCacheKey, $paramsKey){
        try{
            return Redis::hget($rootCacheKey, $paramsKey);
        }catch(\Exception $e){
            return false;
        }
    }

    public static function hset($rootCacheKey, $paramsKey, $value){
        try{
            return Redis::hset($rootCacheKey, $paramsKey, $value);
        }catch(\Exception $e){
            return false;
        }
    }

    public static function setWithExpiry($rootCacheKey, $paramsKey, $value, $time){
        try{
            $cache = Redis::hset($rootCacheKey, $paramsKey, $value);
            Redis::expire($rootCacheKey, $time);
            return $cache;
        }catch(\Exception $e){
            return false;
        }
    }

    public static function hdel($rootCacheKey, $paramsKey){
        try{
            return Redis::hdel($rootCacheKey, $paramsKey);
        }catch(\Exception $e){
            return false;
        }
    }

    public static function hkeys($rootCacheKey){
        try{
            return Redis::hkeys($rootCacheKey);
        }catch(\Exception $e){
            return [];
        }
    }


    public static function del($key){
        try{
            return Redis::del($key);
        }catch(\Exception $e){
            return false;
        }
    }


    public static function has($key){
        try{
            return Cache::has($key);
        }catch(\Exception $e){
            return false;
        }
    }

    public static function get($key){
        try{
            return Cache::get($key);
        }catch(\Exception $e){
            return false;
        }
    }

    public static function set($key, $value, $time = 60){
        try{
            return Cache::set($key, $value, $time);
        }catch(\Exception $e){
            return false;
        }
    }

    public static function forget($key){
        try{
            return Cache::forget($key);
        }catch(\Exception $e){
            return false;
        }
    }

    public static function flush(){
        try{
            return Cache::flush();
        }catch(\Exception $e){
            return false;
        }
    }

    public static function store($key){
        try{
            return Cache::store($key);
        }catch(\Exception $e){
            return false;
        }
    }

    public static function put($key, $value, $time = 60){
        try{
            return Cache::put($key, $value, $time);
        }catch(\Exception $e){
            return false;
        }
    }
}
