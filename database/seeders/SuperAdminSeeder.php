<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get or create super admin role
        $superAdminRole = Role::where('slug', 'super-admin')
            ->whereNull('id_tenant')
            ->first();

        if (!$superAdminRole) {
            $superAdminRole = Role::create([
                'id_role' => Str::uuid(),
                'id_tenant' => null,
                'name' => 'Super Administrator',
                'slug' => 'super-admin',
                'created_by' => null,
                'updated_by' => null,
            ]);
        }

        // Create super admin user
        User::create([
            'id_user' => Str::uuid(),
            'id_tenant' => null, // Super admin has no tenant
            'id_role' => $superAdminRole->id_role,
            'name' => 'Super Admin',
            'email' => 'superadmin@example.com',
            'password' => Hash::make('password'), // Change this in production!
            'email_verified_at' => now(),
            'created_by' => null,
            'updated_by' => null,
        ]);

        $this->command->info('Super Admin created successfully!');
        $this->command->info('Email: superadmin@example.com');
        $this->command->info('Password: password');
    }
}
