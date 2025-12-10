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
        Schema::create('tickets', function (Blueprint $table) {
            $table->uuid('id_ticket')->primary();
            $table->uuid('id_tenant');
            
            // Reset Harian
            $table->date('transaction_date');
            $table->integer('ticket_number'); // 001
            $table->string('ticket_code', 20); // "PG-001" (Kode Abadi Kunjungan Ini)
            
            // LOGIC INTERCEPT (Tujuan Akhir):
            // Jika 'via_registration', simpan ID Poli Gigi disini.
            // Jika 'direct', simpan ID service yang sama disini.
            $table->uuid('target_service_id');
            
            // Data Pasien (Opsional)
            $table->string('customer_name', 100)->nullable();
            $table->string('customer_phone', 20)->nullable();
            
            // Audit Trail
            $table->timestamps();
            $table->uuid('created_by')->nullable(); // Bisa NULL (Kiosk)
            $table->uuid('updated_by')->nullable();
            $table->softDeletes();
            
            // Index sakti untuk performa reset nomor harian
            $table->index(['id_tenant', 'transaction_date', 'target_service_id', 'ticket_number'], 'idx_tickets_daily_reset');
        });

        Schema::create('queue_entries', function (Blueprint $table) {
            $table->uuid('id_queue_entry')->primary();
            $table->uuid('id_ticket'); // Membawa nomor PG-001
            $table->uuid('id_service'); // Posisi sekarang (misal: Pendaftaran)
            
            // Siapa yang melayani (diisi saat status 'serving')
            $table->uuid('id_counter')->nullable();
            $table->uuid('id_user')->nullable();
            
            // Status Flow
            $table->enum('status', ['waiting', 'called', 'serving', 'completed', 'skipped', 'transferred'])->default('waiting');
            $table->tinyInteger('priority')->default(0);
            
            // Timestamps Analitik
            $table->timestamp('check_in_at')->useCurrent();
            $table->timestamp('called_at')->nullable();
            $table->timestamp('served_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            
            // Audit Trail
            $table->timestamps();
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->softDeletes();
            
            $table->foreign('id_ticket')->references('id_ticket')->on('tickets')->onDelete('cascade');
            
            // Index dashboard: Tampilkan antrian waiting di service tertentu urut waktu
            $table->index(['id_service', 'status', 'check_in_at'], 'idx_queue_entries_dashboard');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('queue_entries');
        Schema::dropIfExists('tickets');
    }
};
