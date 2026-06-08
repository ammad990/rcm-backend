<?php

namespace Database\Seeders;

use App\Models\Role;

use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * @var array
     */
    private $roles = [Role::ROLE_SUPER_ADMIN, Role::ROLE_ADMIN, Role::ROLE_STAFF];
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(Role $role)
    {
        foreach ($this->roles as $value) {
            $role->create(['name' => $value]);
        }
    }
}
