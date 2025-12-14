<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\Tenant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tenants = Tenant::all();

        foreach ($tenants as $tenant) {
            // Layanan Pendaftaran
            Service::create([
                'id_service' => Str::uuid(),
                'id_tenant' => $tenant->id_tenant,
                'name' => 'Pendaftaran Pasien Baru',
                'letter_code' => 'A',
                'flow_type' => 'sequential',
                'is_kiosk_visible' => true,
                'is_registration' => true,
                'created_by' => null,
            ]);

            // Layanan Poli Umum
            Service::create([
                'id_service' => Str::uuid(),
                'id_tenant' => $tenant->id_tenant,
                'name' => 'Poli Umum',
                'letter_code' => 'B',
                'flow_type' => 'sequential',
                'is_kiosk_visible' => true,
                'is_registration' => false,
                'created_by' => null,
            ]);

            // Layanan Poli Gigi
            Service::create([
                'id_service' => Str::uuid(),
                'id_tenant' => $tenant->id_tenant,
                'name' => 'Poli Gigi',
                'letter_code' => 'C',
                'flow_type' => 'sequential',
                'is_kiosk_visible' => true,
                'is_registration' => false,
                'created_by' => null,
            ]);

            // Layanan Farmasi
            Service::create([
                'id_service' => Str::uuid(),
                'id_tenant' => $tenant->id_tenant,
                'name' => 'Farmasi',
                'letter_code' => 'D',
                'flow_type' => 'sequential',
                'is_kiosk_visible' => false,
                'is_registration' => false,
                'created_by' => null,
            ]);

            // Layanan Laboratorium
            Service::create([
                'id_service' => Str::uuid(),
                'id_tenant' => $tenant->id_tenant,
                'name' => 'Laboratorium',
                'letter_code' => 'E',
                'flow_type' => 'sequential',
                'is_kiosk_visible' => true,
                'is_registration' => false,
                'created_by' => null,
            ]);
        }
    }
}
