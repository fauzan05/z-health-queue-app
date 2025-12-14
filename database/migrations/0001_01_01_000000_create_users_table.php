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
        Schema::create('tenants', function (Blueprint $table) {
            $table->uuid('id_tenant')->primary();
            $table->string('name'); // Nama Klinik/RS
            $table->string('slug')->unique(); // Untuk subdomain
            $table->text('address')->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('logo_path')->nullable();
            $table->string('video_link_path')->nullable();
            $table->string('timezone', 50)->default('Asia/Jakarta'); // Penting untuk reset nomor jam 00:00 lokal
            $table->tinyInteger('ticket_padding_digits')->default(3); // Jumlah digit nomor tiket, misal 3 -> 001, 4 -> 0001
            
            // Konfigurasi Kiosk & Printer
            $table->unsignedSmallInteger('printer_width')->default(384); // Lebar printer dalam pixel (384px = 58mm, 576px = 80mm)
            $table->boolean('is_active')->default(true);
            
            // Standard Audit Columns
            $table->timestamps();
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->softDeletes();
        });

        Schema::create('roles', function (Blueprint $table) {
            $table->uuid('id_role')->primary();
            $table->uuid('id_tenant')->nullable()->index(); // NULL = Global Role (Superadmin SaaS), UUID = Role Custom Tenant
            $table->string('name', 50);
            $table->string('slug', 50);
            
            // Audit Trail Lengkap
            $table->timestamps();
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->softDeletes();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->uuid('id_user')->primary();
            $table->uuid('id_tenant')->nullable()->index(); // Staff milik tenant mana
            $table->uuid('id_role'); // Relasi ke roles
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('verification_code', 6)->nullable();
            $table->timestamp('verification_code_sent_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->softDeletes();
            
            $table->foreign('id_role')->references('id_role')->on('roles');
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignUuid('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('roles');
        Schema::dropIfExists('tenants');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
