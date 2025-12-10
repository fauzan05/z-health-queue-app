-- Migration Script for Multi-Tenant Queue Management System

CREATE TABLE `tenants` (
  `id_tenant` char(36) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL UNIQUE, -- subdomain
  `address` text NULL,
  `timezone` varchar(50) DEFAULT 'Asia/Jakarta', -- Penting untuk reset nomor jam 00:00 lokal
  `ticket_padding_digits` tinyint DEFAULT 3, -- Jumlah digit nomor tiket, misal 3 -> 001, 4 -> 0001
  -- Konfigurasi Kiosk & Printer
  `printer_width` enum('58mm', '80mm') DEFAULT '80mm',
  `is_active` boolean DEFAULT true,

  -- Audit Trail
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL,
  `created_by` char(36) NULL,
  `updated_by` char(36) NULL,
  `deleted_at` timestamp NULL,
  
  PRIMARY KEY (`id_tenant`)
) ENGINE=InnoDB;

-- Role-Based Access Control (RBAC)
CREATE TABLE `roles` (
  `id_role` char(36) NOT NULL,
  `id_tenant` char(36) NULL, -- NULL = Global Role (Superadmin SaaS), UUID = Role Custom Tenant
  `name` varchar(50) NOT NULL, 
  `slug` varchar(50) NOT NULL, 

  -- Audit Trail
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL,
  `created_by` char(36) NULL,
  `updated_by` char(36) NULL,
  `deleted_at` timestamp NULL,
  
  PRIMARY KEY (`id_role`),
  INDEX (`id_tenant`)
) ENGINE=InnoDB;

CREATE TABLE `users` (
  `id_user` char(36) NOT NULL,
  `id_tenant` char(36) NULL, -- Staff milik tenant mana
  `id_role` char(36) NOT NULL, -- Relasi ke roles
  
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) NULL,
  `email_verified_at` timestamp NULL,
  -- Audit Trail
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL,
  `created_by` char(36) NULL,
  `updated_by` char(36) NULL,
  `deleted_at` timestamp NULL,
  
  PRIMARY KEY (`id_user`),
  INDEX (`id_tenant`),
  FOREIGN KEY (`id_role`) REFERENCES `roles`(`id_role`)
) ENGINE=InnoDB;

CREATE TABLE `services` (
  `id_service` char(36) NOT NULL,
  `id_tenant` char(36) NOT NULL,
  
  `name` varchar(100) NOT NULL, -- Contoh: "Poli Gigi", "Pendaftaran"
  `letter_code` char(3) NOT NULL, -- Contoh: "PG", "ADM"
  
  -- LOGIC INTERCEPT:
  -- 'direct': Klik tombol -> Masuk antrian service ini.
  -- 'via_registration': Klik tombol -> Tiket service ini -> Tapi masuk antrian Pendaftaran dulu.
  `flow_type` enum('direct', 'via_registration') DEFAULT 'direct',
  
  `is_kiosk_visible` boolean DEFAULT true, -- Tampil di layar ambil tiket?
  
  -- Audit Trail
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL,
  `created_by` char(36) NULL,
  `updated_by` char(36) NULL,
  `deleted_at` timestamp NULL,
  
  PRIMARY KEY (`id_service`),
  INDEX (`id_tenant`)
) ENGINE=InnoDB;

-- Loket / Meja Pelayanan
CREATE TABLE `counters` (
  `id_counter` char(36) NOT NULL,
  `id_tenant` char(36) NOT NULL,
  `name` varchar(100) NOT NULL, -- "Loket 1", "Meja Dokter A"
  `is_active` boolean DEFAULT true,
  
  -- Audit Trail
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL,
  `created_by` char(36) NULL,
  `updated_by` char(36) NULL,
  `deleted_at` timestamp NULL,
  
  PRIMARY KEY (`id_counter`),
  INDEX (`id_tenant`)
) ENGINE=InnoDB;

-- Untuk setting loket melayani service apa saja
CREATE TABLE `counter_services` (
  `id_counter_service` char(36) NOT NULL,
  `id_counter` char(36) NOT NULL,
  `id_service` char(36) NOT NULL,
  
  -- Audit Trail
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL,
  `created_by` char(36) NULL,
  `updated_by` char(36) NULL,
  `deleted_at` timestamp NULL,
  
  PRIMARY KEY (`id_counter_service`),
  UNIQUE KEY `unique_counter_service` (`id_counter`, `id_service`)
) ENGINE=InnoDB;

-- Sesi Petugas di Loket (ON DUTY / OFF DUTY)
CREATE TABLE `counter_sessions` (
  `id_counter_session` char(36) NOT NULL,
  `id_tenant` char(36) NOT NULL,
  `id_counter` char(36) NOT NULL,
  `id_user` char(36) NOT NULL,
  
  `opened_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `closed_at` timestamp NULL, -- Kalau NULL berarti sedang ON DUTY
  
  -- Audit Trail
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL,
  `created_by` char(36) NULL,
  `updated_by` char(36) NULL,
  `deleted_at` timestamp NULL,
  
  PRIMARY KEY (`id_counter_session`)
) ENGINE=InnoDB;

CREATE TABLE `tickets` (
  `id_ticket` char(36) NOT NULL,
  `id_tenant` char(36) NOT NULL,
  
  -- Reset Harian
  `transaction_date` date NOT NULL, 
  `ticket_number` int NOT NULL, -- 001
  `ticket_code` varchar(20) NOT NULL, -- "PG-001" (Kode Abadi Kunjungan Ini)
  
  -- LOGIC INTERCEPT (Tujuan Akhir):
  -- Jika 'via_registration', simpan ID Poli Gigi disini.
  -- Jika 'direct', simpan ID service yang sama disini.
  `target_service_id` char(36) NOT NULL, 
  
  -- Data Pasien (Opsional)
  `customer_name` varchar(100) NULL,
  `customer_phone` varchar(20) NULL,
  
  -- Audit Trail
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL,
  `created_by` char(36) NULL, -- Bisa NULL (Kiosk)
  `updated_by` char(36) NULL,
  `deleted_at` timestamp NULL,
  
  PRIMARY KEY (`id_ticket`),
  -- Index sakti untuk performa reset nomor harian:
  INDEX (`id_tenant`, `transaction_date`, `target_service_id`, `ticket_number`)
) ENGINE=InnoDB;

CREATE TABLE `queue_entries` (
  `id_queue_entry` char(36) NOT NULL,
  `id_ticket` char(36) NOT NULL, -- Membawa nomor PG-001
  `id_service` char(36) NOT NULL, -- Posisi sekarang (misal: Pendaftaran)
  
  -- Siapa yang melayani (diisi saat status 'serving')
  `id_counter` char(36) NULL,
  `id_user` char(36) NULL, 
  
  -- Status Flow
  `status` enum('waiting', 'called', 'serving', 'completed', 'skipped', 'transferred') DEFAULT 'waiting',
  `priority` tinyint DEFAULT 0,
  
  -- Timestamps Analitik
  `check_in_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `called_at` timestamp NULL,
  `served_at` timestamp NULL,
  `completed_at` timestamp NULL,
  
  -- Audit Trail
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL,
  `created_by` char(36) NULL,
  `updated_by` char(36) NULL,
  `deleted_at` timestamp NULL,
  
  PRIMARY KEY (`id_queue_entry`),
  FOREIGN KEY (`id_ticket`) REFERENCES `tickets`(`id_ticket`) ON DELETE CASCADE,
  -- Index dashboard: Tampilkan antrian waiting di service tertentu urut waktu
  INDEX (`id_service`, `status`, `check_in_at`)
) ENGINE=InnoDB;