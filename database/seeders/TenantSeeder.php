<?php

namespace Database\Seeders;

use App\Models\Tenant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TenantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default tenant
        Tenant::create([
            'id_tenant' => Str::uuid(),
            'name' => 'Klinik Sehat Sentosa',
            'slug' => 'klinik-sehat-sentosa',
            'address' => 'Jl. Kesehatan No. 123, Jakarta Selatan',
            'email' => 'info@kliniksehat.com',
            'phone' => '021-12345678',
            'timezone' => 'Asia/Jakarta',
            'ticket_padding_digits' => 3,
            'printer_width' => '80mm',
            'is_active' => true,
            'created_by' => null,
        ]);

        // Create second tenant (optional)
        Tenant::create([
            'id_tenant' => Str::uuid(),
            'name' => 'RS Harapan Bunda',
            'slug' => 'rs-harapan-bunda',
            'address' => 'Jl. Harapan No. 456, Jakarta Pusat',
            'email' => 'info@harapanbunda.com',
            'phone' => '021-87654321',
            'timezone' => 'Asia/Jakarta',
            'ticket_padding_digits' => 3,
            'printer_width' => '80mm',
            'is_active' => true,
            'created_by' => null,
        ]);
    }
}
