<?php

namespace App\LaravelPassportCacheToken;

use Laravel\Passport\ClientRepository;
use App\Helpers\ARPCache;
use Laravel\Passport\Client;
use RuntimeException;

class CacheClientRepository extends ClientRepository
{
    const CACHE_EXPIRY_TIME = 60 * 60 * 3;

    /**
     * Get a client by the given ID.
     *
     * @param  int  $id
     * @return \Laravel\Passport\Client|null
     */
    public function find($id)
    {
        $cacheKey = "passport_client_{$id}";


        if ($cached = ARPCache::get($cacheKey)) {
            return $cached;
        }

        $client = parent::find($id);

        if ($client) {
            ARPCache::put($cacheKey, $client, self::CACHE_EXPIRY_TIME);
        }

        return $client;
    }

    /**
     * Get an active client by the given ID.
     *
     * @param  int  $id
     * @return \Laravel\Passport\Client|null
     */
    public function findActive($id)
    {
        $cacheKey = "passport_client_active_{$id}";

        if ($cached = ARPCache::get($cacheKey)) {
            return $cached;
        }

        $client = parent::findActive($id);

        if ($client) {
            ARPCache::put($cacheKey, $client, self::CACHE_EXPIRY_TIME);
        }

        return $client;
    }

    /**
     * Get a client instance for the given ID and user ID.
     *
     * @param  int  $clientId
     * @param  mixed  $userId
     * @return \Laravel\Passport\Client|null
     */
    public function findForUser($clientId, $userId)
    {
        $cacheKey = "passport_client_for_user_{$clientId}_{$userId}";

        if ($cached = ARPCache::get($cacheKey)) {
            return $cached;
        }

        $client = parent::findForUser($clientId, $userId);

        if ($client) {
            ARPCache::put($cacheKey, $client, self::CACHE_EXPIRY_TIME);
        }

        return $client;
    }

    /**
     * Get the client instances for the given user ID.
     *
     * @param  mixed  $userId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function forUser($userId)
    {
        $cacheKey = "passport_clients_for_user_{$userId}";

        if ($cached = ARPCache::get($cacheKey)) {
            return $cached;
        }

        $clients = parent::forUser($userId);

        if ($clients) {
            ARPCache::put($cacheKey, $clients, self::CACHE_EXPIRY_TIME);
        }

        return $clients;



    }

    /**
     * Get the active client instances for the given user ID.
     *
     * @param  mixed  $userId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function activeForUser($userId)
    {
        $cacheKey = "passport_active_clients_for_user_{$userId}";

        if ($cached = ARPCache::get($cacheKey)) {
            return $cached;
        }

        $clients = parent::activeForUser($userId);

        if ($clients) {
            ARPCache::put($cacheKey, $clients, self::CACHE_EXPIRY_TIME);
        }

        return $clients;

    }

    /**
     * Get the personal access token client for the application.
     *
     * @return \Laravel\Passport\Client
     *
     * @throws \RuntimeException
     */
    public function personalAccessClient()
    {
        $cacheKey = 'passport_personal_access_client';

        if ($cached = ARPCache::get($cacheKey)) {
            return $cached;
        }

        $client = parent::personalAccessClient();

        if ($client) {
            ARPCache::put($cacheKey, $client, self::CACHE_EXPIRY_TIME);
        }

        return $client;
    }

    /**
     * Update the given client.
     *
     * @param  \Laravel\Passport\Client  $client
     * @param  string  $name
     * @param  string  $redirect
     * @return \Laravel\Passport\Client
     */
    public function update(Client $client, $name, $redirect)
    {
        $updatedClient = parent::update($client, $name, $redirect);

        $this->clearCache($client);

        return $updatedClient;
    }

    /**
     * Delete the given client.
     *
     * @param  \Laravel\Passport\Client  $client
     * @return void
     */
    public function delete(Client $client)
    {
        parent::delete($client);

        $this->clearCache($client);

    }


    private function clearCache(Client $client)
    {
        ARPCache::forget("passport_client_{$client->id}");
        ARPCache::forget("passport_client_active_{$client->id}");
        ARPCache::forget("passport_client_for_user_{$client->id}_{$client->user_id}");
        ARPCache::forget("passport_clients_for_user_{$client->user_id}");
        ARPCache::forget("passport_active_clients_for_user_{$client->user_id}");
    }
}