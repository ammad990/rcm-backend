<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UserPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $userPermissionService = app('App\ARP\User\Services\UserPermissionService');
        if (!$userPermissionService) {
            Log::error('UserPermissionService not resolved.');
            return;
        }

        $updatedBy = 87;
        $now = Carbon::now();
        $table = 'user_permissions';

        // Get default permissions base
        $basePermissions = $userPermissionService->getDefaultPermissions();

        // Get all relevant users
        $users = User::select('users.*', 'role_user.role_id')
            ->join('role_user', 'users.id', '=', 'role_user.user_id')
            ->whereNull('users.deleted_at')
            ->get();   
        // Fetch all existing permission records
        $existingPermissions = DB::table($table)
            ->whereIn('user_id', $users->pluck('id'))
            ->get()
            ->keyBy(fn ($row) => $row->user_id);

        // Prepare per-role permissions cache
        $preparedPermissionsCache = [];

        // Chunk users for transactional safety
        $users->chunk(200)->each(function ($chunk) use (
            $userPermissionService,
            $basePermissions,
            $existingPermissions,
            &$preparedPermissionsCache,
            $now,
            $updatedBy,
            $table
        ) {
            DB::transaction(function () use (
                $chunk,
                $userPermissionService,
                $basePermissions,
                $existingPermissions,
                &$preparedPermissionsCache,
                $now,
                $updatedBy,
                $table
            ) {
                foreach ($chunk as $user) {
                    $userId = $user->id;
                    $companyId = $user->company_id;
                    $roleId = $user->role_id;
                    // Cache permission structure per role
                    $permissions = $preparedPermissionsCache[$roleId] ??= 
                        $userPermissionService->prepareDefaultPermissions($basePermissions, $roleId);
                    // We need to update current permissions from users table
                        $updateCurrentPermissions = $userPermissionService->updateCurrentPermissions(
                            $permissions,
                            $user
                        );
                    $key = $userId;
                    $existing = $existingPermissions[$key] ?? null;

                    if ($existing) {
                        // Merge and update
                        $merged = $userPermissionService->mergePermissions(
                            json_decode($existing->website_permissions ?? '[]', true),
                            $permissions
                        );
                        DB::table($table)
                            ->where('id', $existing->id)
                            ->update([
                                'website_permissions' => json_encode($merged),
                                'updated_at' => $now,
                                'updated_by' => $updatedBy,
                            ]);

                        Log::info("Updated permissions for user_id={$userId}, company_id={$companyId}");
                    } else {
                        DB::table($table)->insert([
                            'user_id' => $userId,
                            'company_id' => $companyId,
                            'website_permissions' => json_encode($updateCurrentPermissions),
                            'created_at' => $now,
                            'updated_at' => $now,
                            'updated_by' => $updatedBy,
                        ]);
                        Log::info("Inserted default permissions for user_id={$userId}, role_id={$roleId}, company_id={$companyId}");
                    }
                }
            });
        });
    }
}
