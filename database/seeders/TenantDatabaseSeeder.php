<?php

namespace Database\Seeders;

use Database\Seeders\Tenant\AttachPermissionToOwnerSeeder;
use Database\Seeders\Tenant\{ RoleSeeder, PermissionSeeder, CategorySeeder};
use Illuminate\Database\Seeder;

class TenantDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->call(RoleSeeder::class);
        $this->call(PermissionSeeder::class);
        $this->call(CategorySeeder::class);
        $this->call(AttachPermissionToOwnerSeeder::class);
    }
}
