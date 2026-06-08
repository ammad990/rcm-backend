<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewUsersTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('new_users', function (Blueprint $table) {
            $table->id();
            $table->string('first_name', 255)->nullable();
            $table->string('last_name', 255)->nullable();
            $table->string('email', 255)->unique();
            $table->string('phone', 255)->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password', 255);
            $table->unsignedBigInteger('company_id')->nullable();
            $table->string('remember_token', 100)->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('new_companies', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->timestamps();
            $table->integer('external_id')->nullable();

            $table->boolean('is_24_buckets')->default(false);
            $table->boolean('is_scraped')->default(true);
            $table->boolean('is_visible')->default(true);
            $table->string('website', 255)->nullable();

            $table->unique('name', 'companies_name_unique');
            $table->index('is_24_buckets', 'companies_is_24_buckets_index');
        });

        Schema::create('new_user_companies', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('company_id');

            $table->boolean('is_admin')->default(false);
            $table->boolean('main_tasks_admin')->default(false);
            $table->integer('access_facilities')->default(-1);
            $table->boolean('can_edit_color')->default(false);
            $table->integer('edit_tasks')->default(-1);
            $table->integer('delete_tasks')->default(-1);
            $table->boolean('trigger_workflow_balance')->default(false);
            $table->integer('delete_workflows')->default(-1);
            $table->integer('workflow_templates_editor')->default(-1);
            $table->boolean('manage_users')->default(false);

            $table->boolean('inbox_bulk_delete')->default(false);
            $table->boolean('email_notifications')->default(false);
            $table->boolean('statistics_subscription')->default(2);
            $table->timestamps();

            $table->primary(['user_id', 'company_id']);
            $table->foreign('user_id')->references('id')->on('new_users')->onDelete('cascade');
            $table->foreign('company_id')->references('id')->on('new_companies')->onDelete('cascade');
        });

        Schema::create('new_user_activity', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('company_id');

            $table->timestamp('login_at')->nullable();
            $table->timestamp('notification_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->primary(['user_id', 'company_id']);
            $table->foreign('user_id')->references('id')->on('new_users')->onDelete('cascade');
            $table->foreign('company_id')->references('id')->on('new_companies')->onDelete('cascade');
        });

        Schema::create('new_company_positions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id');

            $table->string('name', 255)->nullable();
            $table->boolean('one_per_facility')->default(false);
            $table->boolean('required_per_facility')->default(false);
            $table->string('popover', 1500)->nullable();
            $table->timestamps();

            $table->foreign('company_id')->references('id')->on('new_companies')->onDelete('cascade');
        });

        Schema::create('new_user_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('company_id');

            $table->string('action', 100);
            $table->text('description')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('user_id')->references('id')->on('new_users')->onDelete('cascade');
            $table->foreign('company_id')->references('id')->on('new_companies')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('new_user_audit_logs');
        Schema::dropIfExists('new_company_positions');
        Schema::dropIfExists('new_user_companies');
        Schema::dropIfExists('new_user_activity');
        Schema::dropIfExists('new_companies');
        Schema::dropIfExists('new_users');
    }
}
