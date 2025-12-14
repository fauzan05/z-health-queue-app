<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tenants = Tenant::all();

        foreach ($tenants as $tenant) {
            // Get admin role for this tenant
            $adminRole = Role::where('id_tenant', $tenant->id_tenant)
                ->where('slug', 'admin')
                ->first();

            if (!$adminRole) {
                continue;
            }

            // Create Admin user for this tenant
            User::create([
                'id_user' => Str::uuid(),
                'id_tenant' => $tenant->id_tenant,
                'id_role' => $adminRole->id_role,
                'name' => 'Admin ' . $tenant->name,
                'email' => "admin@{$tenant->slug}.com",
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'created_by' => null,
            ]);

            $this->command->info("Admin created for {$tenant->name}");
            $this->command->info("Email: admin@{$tenant->slug}.com");
            $this->command->info("Password: password");
        }
    }
}
