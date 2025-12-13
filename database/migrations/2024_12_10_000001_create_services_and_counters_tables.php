<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->uuid('id_service')->primary();
            $table->uuid('id_tenant');
            
            $table->string('name', 100); // Contoh: "Poli Gigi", "Pendaftaran"
            $table->char('letter_code', 3); // Contoh: "PG", "ADM"
            
            // LOGIC INTERCEPT:
            // 'direct': Klik tombol -> Masuk antrian service ini.
            // 'via_registration': Klik tombol -> Tiket service ini -> Tapi masuk antrian Pendaftaran dulu.
            $table->string('flow_type', 20)->nullable(); // 'direct', 'via_registration'
            $table->boolean('is_active')->default(true);
            
            $table->boolean('is_kiosk_visible')->default(true); // Tampil di layar ambil tiket?
            $table->boolean('is_registration')->default(false); // Penanda layanan pendaftaran (hanya 1 per tenant)
            
            // Audit Trail
            $table->timestamps();
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->softDeletes();
            
            $table->index('id_tenant');
        });

        Schema::create('counters', function (Blueprint $table) {
            $table->uuid('id_counter')->primary();
            $table->uuid('id_tenant');
            $table->string('name', 100); // "Loket 1", "Meja Dokter A"
            $table->boolean('is_active')->default(true);
            
            // Audit Trail
            $table->timestamps();
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->softDeletes();
            
            $table->index('id_tenant');
        });

        Schema::create('counter_services', function (Blueprint $table) {
            $table->uuid('id_counter_service')->primary();
            $table->uuid('id_counter');
            $table->uuid('id_service');
            
            // Audit Trail
            $table->timestamps();
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->softDeletes();
            
            $table->unique(['id_counter', 'id_service'], 'unique_counter_service');
        });

        Schema::create('counter_sessions', function (Blueprint $table) {
            $table->uuid('id_counter_session')->primary();
            $table->uuid('id_tenant');
            $table->uuid('id_counter');
            $table->uuid('id_user');
            
            $table->timestamp('opened_at')->useCurrent();
            $table->timestamp('closed_at')->nullable(); // Kalau NULL berarti sedang ON DUTY
            
            // Audit Trail
            $table->timestamps();
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('counter_sessions');
        Schema::dropIfExists('counter_services');
        Schema::dropIfExists('counters');
        Schema::dropIfExists('services');
    }
};
