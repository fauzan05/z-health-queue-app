<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Tenant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create Super Admin Role (Global - no tenant)
        Role::create([
            'id_role' => Str::uuid(),
            'id_tenant' => null, // Super admin has no tenant
            'name' => 'Super Administrator',
            'slug' => 'super-admin',
            'created_by' => null,
            'updated_by' => null,
        ]);

        // 2. Create Tenant-specific Roles for each tenant
        $tenants = Tenant::all();

        foreach ($tenants as $tenant) {
            // Admin Role
            Role::create([
                'id_role' => Str::uuid(),
                'id_tenant' => $tenant->id_tenant,
                'name' => 'Administrator',
                'slug' => 'admin',
                'created_by' => null,
                'updated_by' => null,
            ]);

            // Operator Role
            Role::create([
                'id_role' => Str::uuid(),
                'id_tenant' => $tenant->id_tenant,
                'name' => 'Operator',
                'slug' => 'operator',
                'created_by' => null,
                'updated_by' => null,
            ]);

            // You can add more custom roles per tenant here
            // Example:
            // Role::create([
            //     'id_role' => Str::uuid(),
            //     'id_tenant' => $tenant->id_tenant,
            //     'name' => 'Receptionist',
            //     'slug' => 'receptionist',
            //     'created_by' => null,
            //     'updated_by' => null,
            // ]);
        }
    }
}
