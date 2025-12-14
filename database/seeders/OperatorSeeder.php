<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OperatorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tenants = Tenant::all();

        foreach ($tenants as $tenant) {
            // Get operator role for this tenant
            $operatorRole = Role::where('id_tenant', $tenant->id_tenant)
                ->where('slug', 'operator')
                ->first();

            if (!$operatorRole) {
                continue;
            }

            // Create Operator 1
            User::create([
                'id_user' => Str::uuid(),
                'id_tenant' => $tenant->id_tenant,
                'id_role' => $operatorRole->id_role,
                'name' => 'Operator 1',
                'email' => "operator1@{$tenant->slug}.com",
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'created_by' => null,
            ]);

            // Create Operator 2
            User::create([
                'id_user' => Str::uuid(),
                'id_tenant' => $tenant->id_tenant,
                'id_role' => $operatorRole->id_role,
                'name' => 'Operator 2',
                'email' => "operator2@{$tenant->slug}.com",
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'created_by' => null,
            ]);

            // Create Operator 3
            User::create([
                'id_user' => Str::uuid(),
                'id_tenant' => $tenant->id_tenant,
                'id_role' => $operatorRole->id_role,
                'name' => 'Operator 3',
                'email' => "operator3@{$tenant->slug}.com",
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'created_by' => null,
            ]);

            // Create Operator 4
            User::create([
                'id_user' => Str::uuid(),
                'id_tenant' => $tenant->id_tenant,
                'id_role' => $operatorRole->id_role,
                'name' => 'Operator 4',
                'email' => "operator4@{$tenant->slug}.com",
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'created_by' => null,
            ]);

            // Create Operator 5
            User::create([
                'id_user' => Str::uuid(),
                'id_tenant' => $tenant->id_tenant,
                'id_role' => $operatorRole->id_role,
                'name' => 'Operator 5',
                'email' => "operator5@{$tenant->slug}.com",
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'created_by' => null,
            ]);
        }
    }
}
