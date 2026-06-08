<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveOauthTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('oauth_auth_codes');
        Schema::dropIfExists('oauth_clients');
        Schema::dropIfExists('oauth_personal_access_clients');
        Schema::dropIfExists('oauth_refresh_tokens');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (!Schema::hasTable('oauth_auth_codes')) {
            Schema::create('oauth_auth_codes', function (Blueprint $table) {
                $table->string('id', 100)->primary();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->unsignedBigInteger('client_id');
                $table->text('scopes')->nullable();
                $table->boolean('revoked')->default(false);
                $table->dateTime('expires_at')->nullable();

                $table->index('user_id', 'oauth_auth_codes_user_id_index');
            });
        }

        if (!Schema::hasTable('oauth_clients')) {
            Schema::create('oauth_clients', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('name', 255);
                $table->string('secret', 100)->nullable();
                $table->string('provider', 255)->nullable();
                $table->text('redirect');
                $table->boolean('personal_access_client')->default(false);
                $table->boolean('password_client')->default(false);
                $table->boolean('revoked')->default(false);
                $table->timestamps();

                $table->index('user_id', 'oauth_clients_user_id_index');
            });

            DB::table('oauth_clients')->insert([
                [
                    'id' => 1,
                    'user_id' => null,
                    'name' => 'ARP Personal Access Client',
                    'secret' => '',
                    'provider' => null,
                    'redirect' => 'http://localhost',
                    'personal_access_client' => true,
                    'password_client' => false,
                    'revoked' => false,
                    'created_at' => '2020-04-23 14:41:27',
                    'updated_at' => '2020-04-23 14:41:27',
                ],
                [
                    'id' => 2,
                    'user_id' => null,
                    'name' => 'ARP Password Grant Client',
                    'secret' => '',
                    'provider' => null,
                    'redirect' => 'http://localhost',
                    'personal_access_client' => false,
                    'password_client' => true,
                    'revoked' => false,
                    'created_at' => '2020-04-23 14:41:27',
                    'updated_at' => '2020-04-23 14:41:27',
                ]
            ]);
        }

        if (!Schema::hasTable('oauth_personal_access_clients')) {
            Schema::create('oauth_personal_access_clients', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('client_id');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('oauth_refresh_tokens')) {
            Schema::create('oauth_refresh_tokens', function (Blueprint $table) {
                $table->string('id', 100)->primary();
                $table->string('access_token_id', 100);
                $table->boolean('revoked')->default(false);
                $table->dateTime('expires_at')->nullable();
            });
        }
    }
}
