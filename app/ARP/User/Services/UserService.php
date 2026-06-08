<?php

namespace App\ARP\User\Services;

use App\Models\User;
use App\Models\Role;
use App\Models\Company;
use App\Models\UserPermission;
use App\ARP\User\Repositories\UserRepository;
use App\ARP\Company\Repositories\CompanyRepository;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Notifications\WelcomeResetPasswordNotification;
use App\Notifications\AccessToCompanyNotification;
use App\Notifications\ResetPasswordNotification;
use App\Helpers\ARPCache;

class UserService
{
    /**
     * @var UserRepository
     */
    private $userRepository;

    /**
     * @var UserRoleService
     */
    private $userRoleService;
    /**
     * @var UserPermissionService
     */
    private $userPermissionService;

    /**
     * @var CompanyRepository
     */
    private $companyRepository;

    /**
     * UserService constructor.
     *
     * @param UserRepository $userRepository
     * @param UserRoleService $userRoleService
     * @param CompanyRepository $companyRepository
     */
    public function __construct(UserRepository    $userRepository,
                                UserRoleService   $userRoleService,
                                UserPermissionService $userPermissionService,
                                CompanyRepository $companyRepository)
    {
        $this->userRepository = $userRepository;
        $this->userRoleService = $userRoleService;
        $this->companyRepository = $companyRepository;
        $this->userPermissionService = $userPermissionService;
    }

    /**
     * @param $request
     * @return mixed
     */
    public function createUser($request)
    {
        $authUser = Auth::user();

        $authUser->clearCompanyCache();

        $existUser = User::withTrashed()->where('email', $request->email)->with('child_users.company', 'parent_users.child_users.company')->first();
        $data = $request->all();

        if ($existUser && (!isset($data['create_user_relations_confirmed']) || !(bool)$data['create_user_relations_confirmed'])) {
            Log::info("Users - Create - System reject to create user with {$data['email']} as system found the same user to the same company");
            return $existUser;
        }

        $data['company_id'] = $authUser->company_id;
        $data['password'] = Hash::make($data['password']);

        $requiredFields = [
            'main_tasks_admin' => 0,
            'workflow_templates_editor' => 0,
            'inbox_bulk_delete' => 0,
        ];
        foreach ($requiredFields as $field => $defaultValue) {
            $data[$field] = request($field, $defaultValue);
        }

        if ($existUser) {
            Log::info("Users - Create - There is already a user with {$data['email']}, Generating new email so system can attach new user at company");
            $data['email'] = $this->generateUniqueEmail($data['email']);
        }

        $user = $this->userRepository->createNew($data);
        DB::transaction(function () use ($user, $request, $existUser) {
            $this->userRepository->save($user);
            $this->userRoleService->syncRole($user, $request);
            $this->userPermissionService->addUserPermissions($user, $request->permissions);
        });

        $this->createUsersRelation($existUser, $request->email, $user);
        if ($existUser && $existUser->trashed()) {
            Log::info("Users - Create - Restore {$existUser->email} from soft deleted user {$user->id} to create as new user at company");
            $this->activateParentDeletedUser($request->email);
        }
        if (!$existUser) {
            $this->sendWelcomeEmail($user, $request->password);
            Log::info("Users - Create - Send welcome email to newly created user at : {$data['email']} from company");
        }
        return $user->refresh();
    }

    /**
     * @param $request
     * @param $user
     * @return mixed
     */
    public function updateUser($request, $user)
    {
        $user?->clearCompanyCache();

        $existUser = User::withTrashed()
            ->where('email', $request->email)
            ->where('id', '!=', $user->id)
            ->with('child_users.company', 'parent_users.child_users.company')
            ->first();

        $data = $request->all();

        //if email is parent email
        $searchUser = !$existUser || in_array($existUser->id, $user->parent_users->pluck('id')->toArray())
            ? null
            : array_search($existUser->id, $user->parent_users->pluck('id')->toArray());
        if ($existUser && array_key_exists($searchUser, $user->parent_users->pluck('id')->toArray())) {
            $existUser = null;
        }

        if ($existUser) {
            if (!isset($data['create_user_relations_confirmed']) || !(bool)$data['create_user_relations_confirmed']) {
                DB::transaction(function () use ($request, $user, $data) {
                    !$user->trashed() ?: $user->restore();
                    $user->update($request->except('email'));
                    $this->userRoleService->syncRole($user, $request);
                    $this->userPermissionService->updateUserPermissions($user, $request->permissions);
                });
                return $existUser;
            }
            $data['email'] = $this->generateUniqueEmail($data['email']);
        }
        if($request->role_id){
            $newUserRole = Role::find($request->role_id);
            if ($newUserRole && $newUserRole->name == Role::ROLE_STAFF) {
                $data['main_tasks_admin'] =  0;
                $data['workflow_templates_editor'] = 0;
                $data['inbox_bulk_delete'] = 0;
            }
        }

        DB::transaction(function () use ($request, $user, $data) {
            !$user->trashed() ?: $user->restore();
            if ($user->parent_users->pluck('id')->count()) {
                $this->updateExistingAccounts($user, $data['email']);
            } else {
                $user->update($data);
            }

            $this->userRoleService->syncRole($user, $request);
            $this->userPermissionService->updateUserPermissions($user, $request->permissions);
        });
        /* == if user update any facilities then email should not be triggered === */
        $this->createUsersRelation($existUser, $request->email, $user, $trigger_email = 0);

        Log::info('Users - User updated successfully.', ['user_id' => $user->id]);

        return $user->refresh();
    }

    public function updateStaffUser($request, $user)
    {
        $user?->clearCompanyCache();
        $data = $request->all();

        $existUser = User::withTrashed()
            ->where('email', $request->email)
            ->where('id', '!=', $user->id)
            ->with('child_users.company', 'parent_users.child_users.company')
            ->first();

        $data = $request->all();

        //if email is parent email
        $searchUser = !$existUser || in_array($existUser->id, $user->parent_users->pluck('id')->toArray())
            ? null
            : array_search($existUser->id, $user->parent_users->pluck('id')->toArray());
        if ($existUser && array_key_exists($searchUser, $user->parent_users->pluck('id')->toArray())) {
            $existUser = null;
        }

        if ($existUser) {
            DB::transaction(function () use ($request, $user) {
                $user->update($request->except('email'));
            });
            $data['email'] = $this->generateUniqueEmail($data['email']);
            return $existUser;
        }

        DB::transaction(function () use ($user, $data, $request) {
            if ($user->parent_users->pluck('id')->count()) {
                $this->updateExistingAccounts($user, $data['email']);
            } else {
                $user->update($data);
            }
            $this->userPermissionService->updateUserPermissions($user, $request->permissions);
        });
        Log::info('Users - Staff User updated successfully.', ['user_id' => $user->id]);
        return $user->refresh();
    }

    private function updateExistingAccounts($user, $newEmail)
    {
        DB::transaction(function () use ($user, $newEmail) {
            $parentUser = $user->parent_users[0];
            $parentUser->update(['email' => $newEmail]);
            $user->update(['email' => $this->generateUniqueEmail($newEmail)]);
        });
    }

    /**
     * @param $existUser
     * @param $email
     * @param $user
     * @return void
     */
    private function createUsersRelation($existUser, $email, $user, $trigger_email = 1)
    {
        if ($existUser && !$existUser->company_id) {
            $parentUser = $user->parent_users->first();
            if ($parentUser) {
                $parentUser->child_users()->detach(['child_user_id' => $user->id]);
            }
            $existUser->child_users()->attach(['child_user_id' => $user->id]);

            if ($user->email_notifications && $trigger_email) {
                try {
                    $this->accessToCompanyEmail($existUser, $user->company);
                } catch (\Exception $exception) {

                }
            }
        } else if ($existUser && $existUser->company_id) {

            $existUser->update(['email' => $this->generateUniqueEmail($existUser->email),]);

            $parentUser = $existUser->replicate();
            $parentUser->email = $email;
            $parentUser->company_id = NULL;
            $parentUser->save();

            $parentUser->child_users()->attach([
                ['child_user_id' => $user->id],
                ['child_user_id' => $existUser->id]
            ]);

            if ($user->email_notifications) {
                try {
                    $this->accessToCompanyEmail($parentUser, $user->company);
                } catch (\Exception $exception) {

                }
            }
        }
    }

    /**
     * @param string $oldEmail
     * @return string
     */
    private function generateUniqueEmail(string $oldEmail): string
    {
        $i = 1;
        $emailDomain = substr($oldEmail, strpos($oldEmail, "@") + 1);
        $email = $this->tokenizeEmail($oldEmail,$emailDomain,$i);
        $emailExist = User::withTrashed()->where('email', $email)->first();

        while ($emailExist) {
            $i++;
            $email = $this->tokenizeEmail($oldEmail,$emailDomain,$i);
            $emailExist = User::withTrashed()->where('email', $email)->first();
        }

        return $email;
    }

    public function tokenizeEmail($inputEmail,$emailDomain,$count){
        $email = strtok($inputEmail, '@'); // tokenize email with @ sign
        if(strtok($email, '+') != false) {
            // tokenize email with existing + sign
            // without having this condition earlier, repeated +1 was added in the email address like admin+1+1+1@domain.com
            $email = strtok($email, '+') . '+' . $count . '@' . $emailDomain;
        } else {
            $email = strtok($inputEmail, '@') . '+' . $count . '@' . $emailDomain;
        }
        return $email;
    }

    /**
     * @param $user
     */
    public function sendInviteEmail($user)
    {
        $password = Str::random(8);
        $user->update(['password' => Hash::make($password)]);
        $this->sendWelcomeEmail($user, $password);
    }

    /**
     * @param $user
     */
    public static function sendWelcomeEmail($user, $password)
    {
        $user->notify(new WelcomeResetPasswordNotification($password));
    }

    /**
     * @param $user
     */
    public static function resetPasswordEmail($user)
    {
        $user->notify(new ResetPasswordNotification());
    }

    /**
     * @param $user
     * @param $company
     * @return void
     */
    public static function accessToCompanyEmail($user, $company)
    {
        $user->notify(new AccessToCompanyNotification($company));
    }

    /**
     * @return mixed
     */
    public function getUsers($filters = [])
    {
        $user = auth()->user();
        $companyId = $user->company_id;

        $user_roles = array_flip($user->roles->pluck('name')->toArray());
        if (Arr::has($filters, 'facility_id')) {
            return $this->fetchAllByFacilities([$filters['facility_id']], $filters, $user);
        } elseif (Arr::has($filters, 'facilities')) {
            return $this->fetchAllByFacilities($filters['facilities'], $filters, $user);
        } elseif (isset($user_roles[Role::ROLE_SUPER_ADMIN])) {
            return $this->userRepository->fetchAll();
        } elseif (isset($user_roles[Role::ROLE_ADMIN]) || Arr::has($filters, 'all') && (int)$filters['all'] === 1) {
            return $this->userRepository->fetchAllForCompany($filters, $companyId);
        } elseif (isset($user_roles[Role::ROLE_STAFF])) {
            $facilities = $user->facilities()->pluck('facilities.id');
            return $this->fetchAllByFacilities($facilities, $filters, $user);
        }
        return collect();
    }

    /**
     * @param array $facilityIds
     * @param $filters
     * @return mixed
     */
    private function fetchAllByFacilities($facilityIds = [], $filters = [], $user = null)
    {
        $company_id = isset($user) && isset($user->company_id) ? $user->company_id : auth()->user()->company_id;

        $query = User::with(['roles', 'company', 'child_users', 'parent_users', 'child_users.company', 'parent_users.child_users.company', 'company.workflowTemplates'])
            ->whereHas('facilities', function ($query) use ($facilityIds) {
                $query->whereIn('facility_id', $facilityIds);
            });
        if (!Arr::has($filters, 'roles')) {
            $query->orWhereHas('roles', function ($query) {
                $query->where('role_id', '=', Role::getRoleId(Role::ROLE_ADMIN));
            });
        } else {
            $query->whereHas('roles', function ($query) use ($filters) {
                $rolesId = array_map([Role::class, 'getRoleId'], $filters['roles']);
                $query->whereIn('role_id', $rolesId);
            });
        }

        !Arr::has($filters, 'workflow_templates_editor') ?: $query->where('workflow_templates_editor', 1);
        $query->where('company_id', '=', $company_id);
        return $query->get();
    }

    /**
     * @param $companyId
     * @return mixed
     */
    public function getMainAdmin($companyId)
    {
        return $this->userRepository->getMainTasksAdminForCompany($companyId);
    }

    /**
     * @param $state
     */
    public function updateStatisticsSubscription($state)
    {
        Auth::user()->update(['statistics_subscription' => $state]);
    }

    /**
     * @param $company_name
     * @return mixed
     */
    public function getSubCompanyUser($company_name)
    {
        $company = $this->companyRepository->getWhere(['name' => $company_name]);
        $users = Auth::user()->child_users->merge(Auth::user()->parent_users->pluck('child_users')->flatten());
        return Auth::user()->company_id == $company->id ? Auth::user() : $users->where('company_id', $company->id)->first();
    }

    /**
     * @param $company_externalId
     * @return mixed
     */
    public function getSubCompanyByCode($code)
    {
        $company = $this->companyRepository->getWhere(['external_id' => $code]);
        $users = Auth::user()->child_users->merge(Auth::user()->parent_users->pluck('child_users')->flatten());
        return Auth::user()->company_id == $company->id ? Auth::user() : $users->where('company_id', $company->id)->first();
    }

    /**
     * @param $email
     */
    public function activateParentDeletedUser($email)
    {
        //While creating new User from parent deleted user we need to activate parent user with null company id
        $parentUser = User::withTrashed()->where('email', $email)->whereNull('company_id')->first();
        $parentUser->restore();
        $parentUser->save();
    }
    public function isUserMainTaskAdmin($userId) {
        $mainTask = $this->userRepository->getMainTasksAdminById($userId);
        if($mainTask) {
            return true;
        } else {
            return false;
        }
    }
    public function isUserTemplateEditor($userId) {
        $mainTask = $this->userRepository->getTemplateEditorById($userId);
        if($mainTask) {
            return true;
        } else {
            return false;
        }
    }
    /**
     * @return void
     */
    public function userPermissionAllowed() {
        $user = Auth::user();
        $userPermissionService = app('App\ARP\User\Services\UserPermissionService');
        $allowed = $userPermissionService->getAllowedPermissionKey(UserPermission::getUserEditorKeys(), $user->id, $user->permissions);
        return $allowed == UserPermission::ADD_EDIT_CREATED_USER;
    }
}
