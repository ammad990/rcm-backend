<?php
namespace App\Console\Commands;

use App\Models\Company;
use App\Models\Role;
use App\Models\User;
use Arr;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CreateTestUsers extends Command
{
    const ADMIN_USERS = [
        ['first_name' => 'User 1', 'email' => 'autoadmin_01@test.com'],
        ['first_name' => 'User 2', 'email' => 'autoadmin_02@test.com'],
        ['first_name' => 'User 3', 'email' => 'autoadmin_03@test.com'],
        ['first_name' => 'User 4', 'email' => 'autoadmin_04@test.com'],
        ['first_name' => 'User 5', 'email' => 'autoadmin_05@test.com'],
        ['first_name' => 'User 6', 'email' => 'autoadmin_06@test.com'],
        ['first_name' => 'User 7', 'email' => 'autoadmin_07@test.com'],
        ['first_name' => 'User 8', 'email' => 'autoadmin_08@test.com'],
        ['first_name' => 'User 9', 'email' => 'autoadmin_09@test.com'],
        ['first_name' => 'User 10', 'email' => 'autoadmin_10@test.com'],
        ['first_name' => 'User 11', 'email' => 'autoadmin_11@test.com'],
        ['first_name' => 'User 12', 'email' => 'autoadmin_12@test.com'],
        ['first_name' => 'User 13', 'email' => 'autoadmin_13@test.com'],
        ['first_name' => 'User 14', 'email' => 'autoadmin_14@test.com'],
        ['first_name' => 'User 15', 'email' => 'autoadmin_15@test.com'],
        ['first_name' => 'User 16', 'email' => 'autoadmin_16@test.com'],
        ['first_name' => 'User 17', 'email' => 'autoadmin_17@test.com'],
        ['first_name' => 'User 18', 'email' => 'autoadmin_18@test.com'],
        ['first_name' => 'User 19', 'email' => 'autoadmin_19@test.com'],
        ['first_name' => 'User 20', 'email' => 'autoadmin_20@test.com'],
        ['first_name' => 'User 21', 'email' => 'autoadmin_21@test.com'],
        ['first_name' => 'User 22', 'email' => 'autoadmin_22@test.com'],
        ['first_name' => 'User 23', 'email' => 'autoadmin_23@test.com'],
        ['first_name' => 'User 24', 'email' => 'autoadmin_24@test.com'],
        ['first_name' => 'User 25', 'email' => 'autoadmin_25@test.com'],
        ['first_name' => 'User 26', 'email' => 'autoadmin_26@test.com'],
        ['first_name' => 'User 27', 'email' => 'autoadmin_27@test.com'],
        ['first_name' => 'User 28', 'email' => 'autoadmin_28@test.com'],
        ['first_name' => 'User 29', 'email' => 'autoadmin_29@test.com'],
        ['first_name' => 'User 30', 'email' => 'autoadmin_30@test.com'],
        ['first_name' => 'User 31', 'email' => 'autoadmin_31@test.com'],
        ['first_name' => 'User 32', 'email' => 'autoadmin_32@test.com'],
        ['first_name' => 'User 33', 'email' => 'autoadmin_33@test.com'],
        ['first_name' => 'User 34', 'email' => 'autoadmin_34@test.com'],
        ['first_name' => 'User 35', 'email' => 'autoadmin_35@test.com'],
        ['first_name' => 'User 36', 'email' => 'autoadmin_36@test.com'],
        ['first_name' => 'User 37', 'email' => 'autoadmin_37@test.com'],
        ['first_name' => 'User 38', 'email' => 'autoadmin_38@test.com'],
        ['first_name' => 'User 39', 'email' => 'autoadmin_39@test.com'],
        ['first_name' => 'User 40', 'email' => 'autoadmin_40@test.com'],
        ['first_name' => 'User 41', 'email' => 'autoadmin_41@test.com'],
        ['first_name' => 'User 42', 'email' => 'autoadmin_42@test.com'],
        ['first_name' => 'User 43', 'email' => 'autoadmin_43@test.com'],
        ['first_name' => 'User 44', 'email' => 'autoadmin_44@test.com'],
        ['first_name' => 'User 45', 'email' => 'autoadmin_45@test.com'],
        ['first_name' => 'User 46', 'email' => 'autoadmin_46@test.com'],
        ['first_name' => 'User 47', 'email' => 'autoadmin_47@test.com'],
        ['first_name' => 'User 48', 'email' => 'autoadmin_48@test.com'],
        ['first_name' => 'User 49', 'email' => 'autoadmin_49@test.com'],
        ['first_name' => 'User 50', 'email' => 'autoadmin_50@test.com'],
        ['first_name' => 'User 51', 'email' => 'autoadmin_51@test.com'],
        ['first_name' => 'User 52', 'email' => 'autoadmin_52@test.com'],
        ['first_name' => 'User 53', 'email' => 'autoadmin_53@test.com'],
        ['first_name' => 'User 54', 'email' => 'autoadmin_54@test.com'],
        ['first_name' => 'User 55', 'email' => 'autoadmin_55@test.com'],
        ['first_name' => 'User 56', 'email' => 'autoadmin_56@test.com'],
        ['first_name' => 'User 57', 'email' => 'autoadmin_57@test.com'],
        ['first_name' => 'User 58', 'email' => 'autoadmin_58@test.com'],
        ['first_name' => 'User 59', 'email' => 'autoadmin_59@test.com'],
        ['first_name' => 'User 60', 'email' => 'autoadmin_60@test.com'],
        ['first_name' => 'User 61', 'email' => 'autoadmin_61@test.com'],
        ['first_name' => 'User 62', 'email' => 'autoadmin_62@test.com'],
        ['first_name' => 'User 63', 'email' => 'autoadmin_63@test.com'],
        ['first_name' => 'User 64', 'email' => 'autoadmin_64@test.com'],
        ['first_name' => 'User 65', 'email' => 'autoadmin_65@test.com'],
        ['first_name' => 'User 66', 'email' => 'autoadmin_66@test.com'],
        ['first_name' => 'User 67', 'email' => 'autoadmin_67@test.com'],
        ['first_name' => 'User 68', 'email' => 'autoadmin_68@test.com'],
        ['first_name' => 'User 69', 'email' => 'autoadmin_69@test.com'],
        ['first_name' => 'User 70', 'email' => 'autoadmin_70@test.com'],
        ['first_name' => 'User 71', 'email' => 'autoadmin_71@test.com'],
        ['first_name' => 'User 72', 'email' => 'autoadmin_72@test.com'],
        ['first_name' => 'User 73', 'email' => 'autoadmin_73@test.com'],
        ['first_name' => 'User 74', 'email' => 'autoadmin_74@test.com'],
        ['first_name' => 'User 75', 'email' => 'autoadmin_75@test.com'],
        ['first_name' => 'User 76', 'email' => 'autoadmin_76@test.com'],
        ['first_name' => 'User 77', 'email' => 'autoadmin_77@test.com'],
        ['first_name' => 'User 78', 'email' => 'autoadmin_78@test.com'],
        ['first_name' => 'User 79', 'email' => 'autoadmin_79@test.com'],
        ['first_name' => 'User 80', 'email' => 'autoadmin_80@test.com'],
        ['first_name' => 'User 81', 'email' => 'autoadmin_81@test.com'],
        ['first_name' => 'User 82', 'email' => 'autoadmin_82@test.com'],
        ['first_name' => 'User 83', 'email' => 'autoadmin_83@test.com'],
        ['first_name' => 'User 84', 'email' => 'autoadmin_84@test.com'],
        ['first_name' => 'User 85', 'email' => 'autoadmin_85@test.com'],
        ['first_name' => 'User 86', 'email' => 'autoadmin_86@test.com'],
        ['first_name' => 'User 87', 'email' => 'autoadmin_87@test.com'],
        ['first_name' => 'User 87', 'email' => 'autoadmin_87@test.com'],
        ['first_name' => 'User 89', 'email' => 'autoadmin_89@test.com'],
        ['first_name' => 'User 90', 'email' => 'autoadmin_90@test.com'],
        ['first_name' => 'User 91', 'email' => 'autoadmin_91@test.com'],
        ['first_name' => 'User 92', 'email' => 'autoadmin_92@test.com'],
        ['first_name' => 'User 93', 'email' => 'autoadmin_93@test.com'],
        ['first_name' => 'User 94', 'email' => 'autoadmin_94@test.com'],
        ['first_name' => 'User 95', 'email' => 'autoadmin_95@test.com'],
        ['first_name' => 'User 96', 'email' => 'autoadmin_96@test.com'],
        ['first_name' => 'User 97', 'email' => 'autoadmin_97@test.com'],
        ['first_name' => 'User 98', 'email' => 'autoadmin_98@test.com'],
        ['first_name' => 'User 99', 'email' => 'autoadmin_99@test.com'],
        ['first_name' => 'User 100', 'email' => 'autoadmin_100@test.com'],
    ];

    const STAFF_USERS = [
        ['first_name' => 'User 1', 'email' => 'autostaff_01@test.com'],
        ['first_name' => 'User 2', 'email' => 'autostaff_02@test.com'],
        ['first_name' => 'User 3', 'email' => 'autostaff_03@test.com'],
        ['first_name' => 'User 4', 'email' => 'autostaff_04@test.com'],
        ['first_name' => 'User 5', 'email' => 'autostaff_05@test.com'],
        ['first_name' => 'User 6', 'email' => 'autostaff_06@test.com'],
        ['first_name' => 'User 7', 'email' => 'autostaff_07@test.com'],
        ['first_name' => 'User 8', 'email' => 'autostaff_08@test.com'],
        ['first_name' => 'User 9', 'email' => 'autostaff_09@test.com'],
        ['first_name' => 'User 10', 'email' => 'autostaff_10@test.com'],
        ['first_name' => 'User 11', 'email' => 'autostaff_11@test.com'],
        ['first_name' => 'User 12', 'email' => 'autostaff_12@test.com'],
        ['first_name' => 'User 13', 'email' => 'autostaff_13@test.com'],
        ['first_name' => 'User 14', 'email' => 'autostaff_14@test.com'],
        ['first_name' => 'User 15', 'email' => 'autostaff_15@test.com'],
        ['first_name' => 'User 16', 'email' => 'autostaff_16@test.com'],
        ['first_name' => 'User 17', 'email' => 'autostaff_17@test.com'],
        ['first_name' => 'User 18', 'email' => 'autostaff_18@test.com'],
        ['first_name' => 'User 19', 'email' => 'autostaff_19@test.com'],
        ['first_name' => 'User 20', 'email' => 'autostaff_20@test.com'],
        ['first_name' => 'User 21', 'email' => 'autostaff_21@test.com'],
        ['first_name' => 'User 22', 'email' => 'autostaff_22@test.com'],
        ['first_name' => 'User 23', 'email' => 'autostaff_23@test.com'],
        ['first_name' => 'User 24', 'email' => 'autostaff_24@test.com'],
        ['first_name' => 'User 25', 'email' => 'autostaff_25@test.com'],
        ['first_name' => 'User 26', 'email' => 'autostaff_26@test.com'],
        ['first_name' => 'User 27', 'email' => 'autostaff_27@test.com'],
        ['first_name' => 'User 28', 'email' => 'autostaff_28@test.com'],
        ['first_name' => 'User 29', 'email' => 'autostaff_29@test.com'],
        ['first_name' => 'User 30', 'email' => 'autostaff_30@test.com'],
        ['first_name' => 'User 31', 'email' => 'autostaff_31@test.com'],
        ['first_name' => 'User 32', 'email' => 'autostaff_32@test.com'],
        ['first_name' => 'User 33', 'email' => 'autostaff_33@test.com'],
        ['first_name' => 'User 34', 'email' => 'autostaff_34@test.com'],
        ['first_name' => 'User 35', 'email' => 'autostaff_35@test.com'],
        ['first_name' => 'User 36', 'email' => 'autostaff_36@test.com'],
        ['first_name' => 'User 37', 'email' => 'autostaff_37@test.com'],
        ['first_name' => 'User 38', 'email' => 'autostaff_38@test.com'],
        ['first_name' => 'User 39', 'email' => 'autostaff_39@test.com'],
        ['first_name' => 'User 40', 'email' => 'autostaff_40@test.com'],
        ['first_name' => 'User 41', 'email' => 'autostaff_41@test.com'],
        ['first_name' => 'User 42', 'email' => 'autostaff_42@test.com'],
        ['first_name' => 'User 43', 'email' => 'autostaff_43@test.com'],
        ['first_name' => 'User 44', 'email' => 'autostaff_44@test.com'],
        ['first_name' => 'User 45', 'email' => 'autostaff_45@test.com'],
        ['first_name' => 'User 46', 'email' => 'autostaff_46@test.com'],
        ['first_name' => 'User 47', 'email' => 'autostaff_47@test.com'],
        ['first_name' => 'User 48', 'email' => 'autostaff_48@test.com'],
        ['first_name' => 'User 49', 'email' => 'autostaff_49@test.com'],
        ['first_name' => 'User 50', 'email' => 'autostaff_50@test.com'],
        ['first_name' => 'User 51', 'email' => 'autostaff_51@test.com'],
        ['first_name' => 'User 52', 'email' => 'autostaff_52@test.com'],
        ['first_name' => 'User 53', 'email' => 'autostaff_53@test.com'],
        ['first_name' => 'User 54', 'email' => 'autostaff_54@test.com'],
        ['first_name' => 'User 55', 'email' => 'autostaff_55@test.com'],
        ['first_name' => 'User 56', 'email' => 'autostaff_56@test.com'],
        ['first_name' => 'User 57', 'email' => 'autostaff_57@test.com'],
        ['first_name' => 'User 58', 'email' => 'autostaff_58@test.com'],
        ['first_name' => 'User 59', 'email' => 'autostaff_59@test.com'],
        ['first_name' => 'User 60', 'email' => 'autostaff_60@test.com'],
        ['first_name' => 'User 61', 'email' => 'autostaff_61@test.com'],
        ['first_name' => 'User 62', 'email' => 'autostaff_62@test.com'],
        ['first_name' => 'User 63', 'email' => 'autostaff_63@test.com'],
        ['first_name' => 'User 64', 'email' => 'autostaff_64@test.com'],
        ['first_name' => 'User 65', 'email' => 'autostaff_65@test.com'],
        ['first_name' => 'User 66', 'email' => 'autostaff_66@test.com'],
        ['first_name' => 'User 67', 'email' => 'autostaff_67@test.com'],
        ['first_name' => 'User 68', 'email' => 'autostaff_68@test.com'],
        ['first_name' => 'User 69', 'email' => 'autostaff_69@test.com'],
        ['first_name' => 'User 70', 'email' => 'autostaff_70@test.com'],
        ['first_name' => 'User 71', 'email' => 'autostaff_71@test.com'],
        ['first_name' => 'User 72', 'email' => 'autostaff_72@test.com'],
        ['first_name' => 'User 73', 'email' => 'autostaff_73@test.com'],
        ['first_name' => 'User 74', 'email' => 'autostaff_74@test.com'],
        ['first_name' => 'User 75', 'email' => 'autostaff_75@test.com'],
        ['first_name' => 'User 76', 'email' => 'autostaff_76@test.com'],
        ['first_name' => 'User 77', 'email' => 'autostaff_77@test.com'],
        ['first_name' => 'User 78', 'email' => 'autostaff_78@test.com'],
        ['first_name' => 'User 79', 'email' => 'autostaff_79@test.com'],
        ['first_name' => 'User 80', 'email' => 'autostaff_80@test.com'],
        ['first_name' => 'User 81', 'email' => 'autostaff_81@test.com'],
        ['first_name' => 'User 82', 'email' => 'autostaff_82@test.com'],
        ['first_name' => 'User 83', 'email' => 'autostaff_83@test.com'],
        ['first_name' => 'User 84', 'email' => 'autostaff_84@test.com'],
        ['first_name' => 'User 85', 'email' => 'autostaff_85@test.com'],
        ['first_name' => 'User 86', 'email' => 'autostaff_86@test.com'],
        ['first_name' => 'User 87', 'email' => 'autostaff_87@test.com'],
        ['first_name' => 'User 87', 'email' => 'autostaff_87@test.com'],
        ['first_name' => 'User 89', 'email' => 'autostaff_89@test.com'],
        ['first_name' => 'User 90', 'email' => 'autostaff_90@test.com'],
        ['first_name' => 'User 91', 'email' => 'autostaff_91@test.com'],
        ['first_name' => 'User 92', 'email' => 'autostaff_92@test.com'],
        ['first_name' => 'User 93', 'email' => 'autostaff_93@test.com'],
        ['first_name' => 'User 94', 'email' => 'autostaff_94@test.com'],
        ['first_name' => 'User 95', 'email' => 'autostaff_95@test.com'],
        ['first_name' => 'User 96', 'email' => 'autostaff_96@test.com'],
        ['first_name' => 'User 97', 'email' => 'autostaff_97@test.com'],
        ['first_name' => 'User 98', 'email' => 'autostaff_98@test.com'],
        ['first_name' => 'User 99', 'email' => 'autostaff_99@test.com'],
        ['first_name' => 'User 100', 'email' => 'autostaff_100@test.com'],
    ];

    const LEGACY_HEALTH_CARE_EXTERNAL_ID = 36;
    const TESTING_FOR_QA_EXTERNAL_ID     = 99999;

    static $ADMIN_ROLE_ID;
    static $STAFF_ROLE_ID;

    const CURRENT_HOST_ENVIRONMENTS = ['preview', 'staging', 'arp_cluster'];

    private function setRoleIds()
    {
        self::$ADMIN_ROLE_ID = Role::getRoleId(Role::ROLE_ADMIN);
        self::$STAFF_ROLE_ID = Role::getRoleId(Role::ROLE_STAFF);
    }

    /**
     * Retrieve company ID based on external ID.
     *
     * @param int $externalId
     * @return int
     */
    private function getCompanyId(int $externalId): int
    {
        $company = Company::where('external_id', $externalId)->first();
        if (! $company) {
            return 0;
        } else {
            return $company->id;
        }
    }

    /**
     * Map user details for a specific company.
     *
     * @param array $users
     * @param int $companyId
     * @param int $externalId
     * @return array
     */
    private function mapUserDetails(array $users, int $companyId, int $externalId, bool $isAdmin = false): array
    {
        return array_map(function ($user) use ($companyId, $externalId, $isAdmin) {

            $modified_user = array_merge($user, [
                'company_id' => $companyId,
                'email'      => str_replace('test.com', "$externalId.com", $user['email']),
                'password'   => '$2y$10$LWpYrHWpjPj6e0lg7Ik5jOdtkEvk2PpyO3CfaosmXGgiRydYgIrPW',
            ]);

            $modified_user = array_merge($modified_user, [
                'main_tasks_admin'          => $isAdmin,
                'workflow_templates_editor' => $isAdmin,
                'can_edit_color'            => $isAdmin,
            ]);

            return $modified_user;

        }, $users);
    }

    /**
     * Set up users for multiple companies.
     *
     * @return array
     */
    public function setupUsers(): array
    {
        $legacyHealthCareId = $this->getCompanyId(self::LEGACY_HEALTH_CARE_EXTERNAL_ID);
        $testingForQAId     = $this->getCompanyId(self::TESTING_FOR_QA_EXTERNAL_ID);

        if (! $legacyHealthCareId || ! $testingForQAId) {
            return [];
        }

        $legacyHealthCareAdminUsers = $this->mapUserDetails(
            self::ADMIN_USERS,
            $legacyHealthCareId,
            self::LEGACY_HEALTH_CARE_EXTERNAL_ID,
            true
        );
        $testingForQAAdminUsers = $this->mapUserDetails(
            self::ADMIN_USERS,
            $testingForQAId,
            self::TESTING_FOR_QA_EXTERNAL_ID,
            true
        );

        $legacyHealthCareStaffUsers = $this->mapUserDetails(
            self::STAFF_USERS,
            $legacyHealthCareId,
            self::LEGACY_HEALTH_CARE_EXTERNAL_ID,
            false
        );
        $testingForQAStaffUsers = $this->mapUserDetails(
            self::STAFF_USERS,
            $testingForQAId,
            self::TESTING_FOR_QA_EXTERNAL_ID,
            false
        );

        return array_merge(
            $legacyHealthCareAdminUsers,
            $testingForQAAdminUsers,
            $legacyHealthCareStaffUsers,
            $testingForQAStaffUsers
        );
    }

    protected $signature   = 'create:CreateTestUsers {action}';
    protected $description = 'Fix duplicate residents for legacy systems';

    private $companyId;

    private $action;

    public function handle()
    {
        $this->action = $this->argument('action');

        if ($this->action === 'create') {
            DB::beginTransaction();
            try {
                $this->info('Starting Create Test Users process...');

                $users_list = $this->setupUsers();
                $this->setRoleIds();

                $admin_users = Arr::where($users_list, function ($user) {
                    return $user['main_tasks_admin'];
                });

                $staff_users = Arr::where($users_list, function ($user) {
                    return ! $user['main_tasks_admin'];
                });

                User::upsert($users_list, ['email'], ['password', 'first_name', 'company_id', 'created_at', 'updated_at']);

                $admin_users_created = User::select(
                    'email',
                    'id',
                )->whereIn('email', array_map(function ($user) {
                    return $user['email'];
                }, $admin_users))->get();

                $staff_users_created = User::select(
                    'email',
                    'id',
                )->whereIn('email', array_map(function ($user) {
                    return $user['email'];
                }, $staff_users))->get();

                DB::table("role_user")->upsert(
                    array_merge(
                        $admin_users_created->map(function ($user) {
                            return [
                                'role_id'    => self::$ADMIN_ROLE_ID,
                                'user_id'    => $user->id,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ];
                        })->toArray(),
                        $staff_users_created->map(function ($user) {
                            return ['role_id' => self::$STAFF_ROLE_ID,
                                'user_id'         => $user->id,
                                'created_at'      => now(),
                                'updated_at'      => now(),
                            ];
                        })->toArray()
                    ),
                    ['role_id', 'user_id', 'created_at', 'updated_at'],
                    ['role_id', 'user_id']
                );

                DB::commit();
                $this->info('Successfully created test users.');
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Error during duplicate resident cleanup: ' . $e->getMessage());
                $this->error('An error occurred: ' . $e->getMessage());
            }
        } else {
            $emails = array_map(function ($user) {
                return $user['email'];
            }, $this->setupUsers());

            $this->info('Deleting test users...');

            $users_count = DB::table('users')->whereIn('email', $emails)->count();

            if ($users_count === 0) {
                $this->info('No test users found.');
                return;
            }

            DB::table('users')->whereIn('email', $emails)->delete();

            $maxId        = DB::table('users')->max('id');
            $maxIdPlusOne = is_null($maxId) ? 1 : $maxId + 1;
            DB::statement("ALTER TABLE users AUTO_INCREMENT = $maxIdPlusOne");

            $this->info('Successfully deleted test users.');
        }

    }

}
