<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            TenantSeeder::class,      // Buat tenant dulu
            RoleSeeder::class,         // Baru buat roles berdasarkan tenant
            SuperAdminSeeder::class,   // Buat super admin
            AdminSeeder::class,        // Buat admin untuk setiap tenant
            ServiceSeeder::class,      // Buat services untuk setiap tenant
            CounterSeeder::class,      // Buat counters untuk setiap tenant
            OperatorSeeder::class,     // Buat operators untuk setiap tenant
        ]);
    }
}
