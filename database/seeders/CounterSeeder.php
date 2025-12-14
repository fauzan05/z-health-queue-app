<?php

namespace Database\Seeders;

use App\Models\Counter;
use App\Models\CounterService;
use App\Models\Service;
use App\Models\Tenant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CounterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tenants = Tenant::all();

        foreach ($tenants as $tenant) {
            // Get services for this tenant
            $services = Service::where('id_tenant', $tenant->id_tenant)->get();
            
            // Counter 1 - Pendaftaran
            $counter1 = Counter::create([
                'id_counter' => Str::uuid(),
                'id_tenant' => $tenant->id_tenant,
                'name' => 'Loket 1 - Pendaftaran',
                'is_active' => true,
                'created_by' => null,
            ]);
            
            // Assign Pendaftaran service (A)
            $registrationService = $services->where('letter_code', 'A')->first();
            if ($registrationService) {
                CounterService::create([
                    'id_counter_service' => Str::uuid(),
                    'id_counter' => $counter1->id_counter,
                    'id_service' => $registrationService->id_service,
                    'created_by' => null,
                ]);
            }

            // Counter 2 - Poli Umum
            $counter2 = Counter::create([
                'id_counter' => Str::uuid(),
                'id_tenant' => $tenant->id_tenant,
                'name' => 'Loket 2 - Poli Umum',
                'is_active' => true,
                'created_by' => null,
            ]);
            
            // Assign Poli Umum service (B)
            $poliUmumService = $services->where('letter_code', 'B')->first();
            if ($poliUmumService) {
                CounterService::create([
                    'id_counter_service' => Str::uuid(),
                    'id_counter' => $counter2->id_counter,
                    'id_service' => $poliUmumService->id_service,
                    'created_by' => null,
                ]);
            }

            // Counter 3 - Poli Gigi
            $counter3 = Counter::create([
                'id_counter' => Str::uuid(),
                'id_tenant' => $tenant->id_tenant,
                'name' => 'Loket 3 - Poli Gigi',
                'is_active' => true,
                'created_by' => null,
            ]);
            
            // Assign Poli Gigi service (C)
            $poliGigiService = $services->where('letter_code', 'C')->first();
            if ($poliGigiService) {
                CounterService::create([
                    'id_counter_service' => Str::uuid(),
                    'id_counter' => $counter3->id_counter,
                    'id_service' => $poliGigiService->id_service,
                    'created_by' => null,
                ]);
            }

            // Counter 4 - Farmasi
            $counter4 = Counter::create([
                'id_counter' => Str::uuid(),
                'id_tenant' => $tenant->id_tenant,
                'name' => 'Loket 4 - Farmasi',
                'is_active' => true,
                'created_by' => null,
            ]);
            
            // Assign Farmasi service (D)
            $farmasiService = $services->where('letter_code', 'D')->first();
            if ($farmasiService) {
                CounterService::create([
                    'id_counter_service' => Str::uuid(),
                    'id_counter' => $counter4->id_counter,
                    'id_service' => $farmasiService->id_service,
                    'created_by' => null,
                ]);
            }

            // Counter 5 - Laboratorium
            $counter5 = Counter::create([
                'id_counter' => Str::uuid(),
                'id_tenant' => $tenant->id_tenant,
                'name' => 'Loket 5 - Laboratorium',
                'is_active' => true,
                'created_by' => null,
            ]);
            
            // Assign Laboratorium service (E)
            $labService = $services->where('letter_code', 'E')->first();
            if ($labService) {
                CounterService::create([
                    'id_counter_service' => Str::uuid(),
                    'id_counter' => $counter5->id_counter,
                    'id_service' => $labService->id_service,
                    'created_by' => null,
                ]);
            }
        }
    }
}
