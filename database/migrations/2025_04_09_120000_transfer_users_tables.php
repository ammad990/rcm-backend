<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class TransferUsersTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('new_user_companies', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('new_users', function (Blueprint $table) {
            $table->dropColumn('company_id');
        });

        DB::statement('
            INSERT INTO new_users (
                id, first_name, last_name, email, phone, email_verified_at,
                password, remember_token, deleted_at, created_at, updated_at
            )
            SELECT
                id, first_name, last_name, email, phone, email_verified_at,
                password, remember_token, deleted_at, created_at, updated_at
            FROM users
            WHERE id NOT IN (
                SELECT DISTINCT child_user_id
                FROM user_user
            ) OR id IN (
                SELECT DISTINCT parent_user_id
                FROM user_user
            )
        ');

        DB::statement('
            INSERT INTO new_companies (
                id, name, created_at, updated_at, external_id,
                is_24_buckets, is_scraped, is_visible, website
            )
            SELECT
                id, name, created_at, updated_at, external_id,
                is_24_buckets, is_scraped, is_visible, website
            FROM companies
        ');

        DB::statement('
            INSERT IGNORE INTO new_user_companies (
                user_id, company_id, is_admin,
                main_tasks_admin, access_facilities, can_edit_color,
                edit_tasks, delete_tasks,
                trigger_workflow_balance, delete_workflows, workflow_templates_editor,
                manage_users, inbox_bulk_delete, email_notifications, statistics_subscription,
                created_at, updated_at, deleted_at
            )
            SELECT
                IFNULL(uu.parent_user_id, u.id), u.company_id, CASE
                    WHEN ru.role_id = 2 THEN 1
                    WHEN ru.role_id = 3 THEN 0
                END AS is_admin,
                u.main_tasks_admin,
                CASE
                    WHEN ru.role_id = 2 THEN 1
                    WHEN ru.role_id = 3 THEN 0
                END AS access_facilities,
                u.can_edit_color,
                CASE
                    WHEN ru.role_id = 2 THEN 1
                    WHEN ru.role_id = 3 THEN 0
                END AS edit_tasks,
                CASE
                    WHEN ru.role_id = 2 THEN 1
                    WHEN ru.role_id = 3 THEN -1
                END AS delete_tasks,
                u.trigger_workflow_balance,
                CASE
                    WHEN ru.role_id = 2 THEN 1
                    WHEN ru.role_id = 3 THEN -1
                END AS delete_workflows,
                u.workflow_templates_editor,
                CASE
                    WHEN ru.role_id = 2 THEN 1
                    WHEN ru.role_id = 3 THEN -1
                END AS manage_users,
                u.inbox_bulk_delete,
                u.email_notifications, u.statistics_subscription,
                u.created_at, u.updated_at, u.deleted_at
            FROM users u
            LEFT JOIN user_user uu ON uu.child_user_id = u.id
            LEFT JOIN role_user ru ON ru.user_id = u.id
            WHERE u.company_id IS NOT NULL
        ');

        DB::statement('
            INSERT IGNORE INTO new_user_activity (
                user_id, company_id, login_at, notification_at, updated_at
            )
            SELECT
                IFNULL(uu.parent_user_id, u.id), u.company_id, u.login_at, u.notification_at, u.updated_at
            FROM users u
            LEFT JOIN user_user uu ON uu.child_user_id = u.id
            WHERE u.company_id IS NOT NULL
        ');

        DB::statement('
            INSERT INTO new_company_positions (
                id, company_id, name,
                one_per_facility, required_per_facility, popover,
                created_at, updated_at
            )
            SELECT
                id, company_id, name,
                one_per_facility, required_per_facility, popover,
                created_at, updated_at
            FROM company_position
        ');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('new_user_activity')->truncate();
        DB::table('new_user_companies')->truncate();
        DB::table('new_company_positions')->truncate();
        DB::table('new_users')->truncate();
        DB::table('new_companies')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
        Schema::table('new_users', function (Blueprint $table) {
            $table->unsignedBigInteger('company_id')->nullable();
        });
        Schema::table('new_user_companies', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
}
