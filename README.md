<div align="center">

# 🏥 Z Health Queue

### Modern Real-time Queue Management System

*Sistem antrian berbasis web modern untuk rumah sakit, klinik, dan instansi layanan publik dengan **Real-time Updates**, **Voice Announcement**, dan **Multi-Tenant Architecture***

<br>

[![Status](https://img.shields.io/badge/Status-In%20Development-yellow?style=for-the-badge)](https://github.com/fauzan05/z-health-queue-app)
[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![Vue.js](https://img.shields.io/badge/Vue.js-3.x-4FC08D?style=for-the-badge&logo=vue.js&logoColor=white)](https://vuejs.org)
[![License](https://img.shields.io/badge/License-MIT-blue?style=for-the-badge)](LICENSE)

[Demo](#) • [Documentation](#) • [Report Bug](https://github.com/fauzan05/z-health-queue-app/issues) • [Request Feature](https://github.com/fauzan05/z-health-queue-app/issues)

</div>

---

## ✨ Key Features

<table>
<tr>
<td width="50%">

### 🚀 Core Features
- ⚡ **Real-time Updates** via Laravel Reverb (WebSocket)
- 🏢 **Multi-Tenant SaaS** Architecture
- 📧 **Email Verification** dengan kode 6 digit
- 🗣️ **Voice Announcement** (Text-to-Speech)
- 📱 **QR Code Check-in** untuk pasien

</td>
<td width="50%">

### 🎯 Advanced Features
- 🖨️ **Thermal Print Ready** (58mm/80mm)
- 📺 **Multiple Display Modes** (Kiosk, TV, Dashboard)
- 🔐 **Secure Data Isolation** per tenant
- 🌐 **Multi-language Support** (Coming Soon)

</td>
</tr>
</table>

---

## 🛠️ Tech Stack

<div align="center">

| Category | Technology |
|----------|-----------|
| **Backend** | ![Laravel](https://img.shields.io/badge/Laravel_12-FF2D20?style=flat&logo=laravel&logoColor=white) ![PHP](https://img.shields.io/badge/PHP_8.2+-777BB4?style=flat&logo=php&logoColor=white) |
| **Frontend** | ![Vue.js](https://img.shields.io/badge/Vue.js_3-4FC08D?style=flat&logo=vue.js&logoColor=white) ![Inertia](https://img.shields.io/badge/Inertia.js-9553E9?style=flat&logo=inertia&logoColor=white) |
| **UI Framework** | ![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-06B6D4?style=flat&logo=tailwind-css&logoColor=white) ![Shadcn](https://img.shields.io/badge/Shadcn--vue-000000?style=flat&logo=shadcnui&logoColor=white) |
| **Broadcasting** | ![Reverb](https://img.shields.io/badge/Laravel_Reverb-FF2D20?style=flat&logo=laravel&logoColor=white) WebSocket |
| **Database** | ![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat&logo=mysql&logoColor=white) |
| **Build Tool** | ![Vite](https://img.shields.io/badge/Vite_6-646CFF?style=flat&logo=vite&logoColor=white) |
| **State Management** | ![Pinia](https://img.shields.io/badge/Pinia-FFD859?style=flat&logo=pinia&logoColor=black) (Optional) |

</div>

---

## 📋 Prerequisites

Pastikan environment development Anda sudah memiliki:

```
✓ PHP >= 8.2
✓ Composer
✓ Node.js >= 18.x & NPM
✓ MySQL >= 8.0
```

---

## 🚀 Quick Start

### 1️⃣ Clone Repository

```bash
git clone https://github.com/fauzan05/z-health-queue-app.git
cd z-health-queue-app
```

### 2️⃣ Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install --legacy-peer-deps
```

> **💡 Note:** Flag `--legacy-peer-deps` digunakan untuk menghindari konflik peer dependencies pada Vite plugins.

### 3️⃣ Environment Configuration

```bash
# Copy environment file
cp .env.example .env
```

Edit file `.env` dan sesuaikan konfigurasi berikut:

```env
APP_NAME="Z Health Queue"
APP_URL=http://localhost:8000

# Database Configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=z_health_queue_db
DB_USERNAME=root
DB_PASSWORD=

# Laravel Reverb (WebSocket)
BROADCAST_CONNECTION=reverb
REVERB_APP_ID=my-app-id
REVERB_APP_KEY=my-app-key
REVERB_APP_SECRET=my-app-secret
REVERB_HOST=localhost
REVERB_PORT=8080
REVERB_SCHEME=http

# Frontend WebSocket (harus sama dengan backend)
VITE_REVERB_APP_KEY="${REVERB_APP_KEY}"
VITE_REVERB_HOST="${REVERB_HOST}"
VITE_REVERB_PORT="${REVERB_PORT}"
VITE_REVERB_SCHEME="${REVERB_SCHEME}"

# Drivers (No Redis Required)
CACHE_STORE=file
QUEUE_CONNECTION=sync
SESSION_DRIVER=file

# Mail Configuration (Required for Email Verification)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-gmail-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

> **📧 Email Setup:** Untuk Gmail, aktifkan 2-Factor Authentication dan generate App Password di Google Account Settings. Gunakan App Password sebagai `MAIL_PASSWORD`.

### 4️⃣ Generate Key & Run Migrations

```bash
php artisan key:generate
php artisan migrate --seed
```

### 5️⃣ Run Development Servers

Jalankan **3 terminal** secara bersamaan:

<table>
<tr>
<td width="33%">

**Terminal 1**
```bash
# Laravel Backend
php artisan serve
```

</td>
<td width="33%">

**Terminal 2**
```bash
# Frontend (Vite)
npm run dev
```

</td>
<td width="33%">

**Terminal 3**
```bash
# WebSocket Server
php artisan reverb:start
```

</td>
</tr>
</table>

🎉 **Aplikasi siap diakses di:** [http://localhost:8000](http://localhost:8000)

---

## 🐛 Troubleshooting

### ❌ Error: "Ziggy error: route 'xxx' is not in the route list"

Jika Anda mendapatkan error ini di browser console, artinya **route cache** belum ter-update setelah perubahan route.

**Solusi:**

```bash
# Clear all cache
php artisan optimize:clear

# Generate Ziggy routes
php artisan ziggy:generate

# Restart Vite dev server
# Press Ctrl+C di terminal npm run dev, lalu jalankan lagi:
npm run dev
```

**Atau hard reload browser:**
- **Mac:** `Cmd + Shift + R`
- **Windows/Linux:** `Ctrl + Shift + R`

> **💡 Tip:** Setiap kali menambah/mengubah route di `routes/web.php`, jalankan `php artisan ziggy:generate` untuk update route list di frontend.

---

## 🔐 Registration & Email Verification

Sistem menggunakan **SaaS Multi-Tenant** dengan verifikasi email otomatis:

### Alur Registrasi:
1. **User Register** → Isi nama klinik, nama admin, email, password
2. **Sistem Otomatis:**
   - Membuat **Tenant** baru (data klinik)
   - Membuat **Role Admin** untuk tenant
   - Membuat **User** sebagai admin tenant
   - Generate & kirim **kode verifikasi 6 digit** ke email
3. **Verifikasi Email** → Masukkan kode yang diterima (berlaku 10 menit)
4. **Login** → Setelah verifikasi berhasil, user bisa login

### Fitur Keamanan:
- ✅ User yang belum verifikasi email **tidak bisa login**
- ✅ Kode verifikasi expire dalam 10 menit
- ✅ Fitur resend code jika email tidak diterima
- ✅ Fitur **Forgot Password** dengan reset link via email
- ✅ Data tenant terisolasi (multi-tenant)

---

## 🎯 Queue Flow System

Sistem antrian Z Health Queue dirancang dengan **2 tipe alur layanan** untuk mengakomodasi berbagai kebutuhan klinik/rumah sakit.

### 📌 Konsep Dasar

<table>
<tr>
<td width="50%">

#### 🎫 **Ticket (Tiket)**
- Identitas pasien yang **TETAP** dari awal hingga akhir
- Berisi nomor antrian (contoh: `PG-001`, `B-042`)
- Menyimpan **target_service_id** (tujuan akhir layanan)
- Tidak berubah meskipun pasien berpindah antar layanan

</td>
<td width="50%">

#### 📝 **Queue Entry (Entri Antrian)**
- Posisi pasien saat ini dalam antrian
- Satu ticket bisa memiliki **lebih dari 1 queue entry**
- Menyimpan **id_service** (layanan saat ini)
- Berubah ketika pasien dipindahkan (transferred)

</td>
</tr>
</table>

---

### 🔄 Tipe Alur Layanan

#### **1️⃣ Alur Langsung (Direct Flow)**

Pasien langsung masuk ke antrian layanan yang dipilih.

```mermaid
graph LR
    A[Pasien Ambil Tiket] --> B[Antrian Poli Umum]
    B --> C[Dilayani Dokter]
    C --> D[Selesai]
    
    style A fill:#4CAF50
    style D fill:#2196F3
```

**Contoh:** Pasien klik **"Poli Umum"** → Langsung antri di Poli Umum.

| Tahap | Ticket | Queue Entry | Status |
|-------|--------|-------------|--------|
| Ambil Tiket | `B-001` (target: Poli Umum) | id_service: Poli Umum | `waiting` |
| Dipanggil | `B-001` | id_service: Poli Umum | `serving` |
| Selesai | `B-001` | id_service: Poli Umum | `completed` ✅ |

---

#### **2️⃣ Alur Via Pendaftaran (Via Registration Flow)**

Pasien harus melalui **Pendaftaran** dulu sebelum ke layanan tujuan.

```mermaid
graph LR
    A[Pasien Ambil Tiket<br/>Poli Gigi] --> B[Antrian Pendaftaran]
    B --> C[Dilayani Pendaftaran]
    C --> D[Transfer Otomatis]
    D --> E[Antrian Poli Gigi]
    E --> F[Dilayani Dokter Gigi]
    F --> G[Selesai]
    
    style A fill:#4CAF50
    style D fill:#FF9800
    style G fill:#2196F3
```

**Contoh:** Pasien klik **"Poli Gigi"** → Antri di Pendaftaran dulu → Otomatis pindah ke Poli Gigi.

| Tahap | Ticket | Queue Entry #1 | Queue Entry #2 | Status |
|-------|--------|----------------|----------------|--------|
| Ambil Tiket | `PG-001`<br/>(target: Poli Gigi) | id_service: **Pendaftaran** | - | `waiting` |
| Dipanggil Pendaftaran | `PG-001` | id_service: Pendaftaran | - | `serving` |
| Selesai Pendaftaran | `PG-001` | id_service: Pendaftaran | id_service: **Poli Gigi** | `transferred` → `waiting` |
| Dipanggil Poli Gigi | `PG-001` | - | id_service: Poli Gigi | `serving` |
| Selesai Poli Gigi | `PG-001` | - | id_service: Poli Gigi | `completed` ✅ |

---

### 🎬 Skenario Lengkap: Pasien Via Pendaftaran

#### **Jam 08:00 - Pasien Ambil Tiket**

1. Pasien datang ke **Kiosk** dan klik layanan **"Poli Gigi"**
2. Sistem:
   - ✅ Cek: Poli Gigi memiliki `flow_type = 'via_registration'`
   - ✅ Buat **Ticket**: `PG-001` dengan `target_service_id = Poli Gigi`
   - ✅ Buat **Queue Entry**: `id_service = Pendaftaran`, `status = waiting`
   - ✅ Print tiket fisik dengan nomor **PG-001**

**Database:**
```sql
-- tickets table
ticket_code: PG-001
target_service_id: uuid-poli-gigi

-- queue_entries table (Entry #1)
id_ticket: uuid-ticket-pg001
id_service: uuid-pendaftaran
status: waiting
```

---

#### **Jam 08:05 - Operator Pendaftaran Memanggil**

3. **Operator Pendaftaran** melihat di dashboard:
   ```
   Antrian Menunggu:
   ┌──────────────────────────┐
   │ PG-001                  │ ← Operator lihat nomor ini
   │ Tujuan: Poli Gigi       │ ← Info tujuan akhir
   │ Menunggu 5 menit        │
   └──────────────────────────┘
   ```

4. Operator klik **"Panggil Berikutnya"**
5. Sistem update: `status = serving`, `called_at = now()`, `served_at = now()`
6. Display monitor menampilkan: **"Nomor PG-001, silakan ke Loket Pendaftaran"**
7. Voice announcement: *"Nomor PG nol nol satu, silakan ke Loket Pendaftaran"*

---

#### **Jam 08:10 - Selesai Pendaftaran → Transfer Otomatis**

8. Operator Pendaftaran selesai layani pasien, lalu klik **"Panggil Antrian [Next]"** (misal: PG-002)
9. **Muncul konfirmasi:** *"Yakin menyelesaikan antrian PG-001 dan memanggil antrian PG-002?"*
10. Operator klik **OK**
11. **Sistem otomatis deteksi:** Ini layanan pendaftaran & target berbeda!
12. **Transfer Otomatis:**
    - ✅ Update Queue Entry #1: `status = transferred`, `completed_at = now()`, clear `id_counter` & `id_user`
    - ✅ Buat Queue Entry #2: `id_service = Poli Gigi`, `status = waiting`
    - ✅ Panggil antrian berikutnya (PG-002) di Pendaftaran

**Database:**
```sql
-- queue_entries table
-- Entry #1 (Pendaftaran)
id_service: uuid-pendaftaran
status: transferred
completed_at: 2025-12-14 08:10:00

-- Entry #2 (Poli Gigi) ← BARU DIBUAT OTOMATIS
id_ticket: uuid-ticket-pg001  ← Masih ticket yang sama!
id_service: uuid-poli-gigi
status: waiting
created_at: 2025-12-14 08:10:00
```

---

#### **Jam 08:15 - Operator Poli Gigi Memanggil**

13. **Operator Poli Gigi** melihat di dashboard:
    ```
    Antrian Menunggu:
    ┌──────────────────────────┐
    │ PG-001                  │ ← NOMOR TETAP SAMA!
    │ Poli Gigi               │
    │ Menunggu 5 menit        │
    └──────────────────────────┘
    ```

14. Operator klik **"Panggil Antrian PG-001"** (tombol menampilkan nomor antrian berikutnya)
15. Display monitor: **"Nomor PG-001, silakan ke Loket Poli Gigi"**
16. Voice: *"Nomor PG nol nol satu, silakan ke Loket Poli Gigi"*

---

#### **Jam 08:30 - Selesai Pemeriksaan**

17. Operator Poli Gigi selesai layani pasien, lalu klik **"Panggil Antrian [Next]"** (misal: PG-005)
18. **Muncul konfirmasi:** *"Yakin menyelesaikan antrian PG-001 dan memanggil antrian PG-005?"*
19. Operator klik **OK**
20. **Sistem otomatis deteksi:** Ini bukan pendaftaran, ini layanan akhir!
21. Update: `status = completed`, `completed_at = now()`
22. Panggil antrian berikutnya (PG-005)
23. ✅ **Proses selesai!**

---

### 📊 Status Queue Entry

| Status | Keterangan | Kapan Digunakan |
|--------|-----------|-----------------||
| `waiting` | Menunggu dipanggil | Default saat queue entry dibuat |
| `called` | Sudah dipanggil tapi belum dilayani | (Optional) Untuk tracking |
| `serving` | Sedang dilayani | Operator klik "Panggil Antrian {Next}" |
| `completed` | Selesai dilayani (layanan akhir) | Otomatis saat operator klik "Panggil Antrian {Next}" di layanan final (setelah konfirmasi) |
| `transferred` | Ditransfer ke layanan lain | Otomatis saat operator klik "Panggil Antrian {Next}" di Pendaftaran (setelah konfirmasi) |
| `skipped` | Dilewati sementara | Operator klik "Lewati" |

---

### 🔧 Konfigurasi Layanan

#### **Membuat Layanan Pendaftaran**
```
Nama: Pendaftaran
Kode: A
☑️ Ini adalah layanan Pendaftaran
```

#### **Membuat Layanan dengan Alur Langsung**
```
Nama: Poli Umum
Kode: B
Tipe Alur: ⚪ Langsung
☑️ Tampilkan di layar kiosk
```

#### **Membuat Layanan dengan Alur Via Pendaftaran**
```
Nama: Poli Gigi
Kode: PG
Tipe Alur: ⚪ Via Pendaftaran
☑️ Tampilkan di layar kiosk
```

---

### 💡 Keunggulan Sistem

<table>
<tr>
<td width="33%">

#### ✅ **Nomor Tetap**
Pasien tidak bingung karena nomor tiket **tidak berubah** dari awal sampai selesai

</td>
<td width="33%">

#### ✅ **Tracking Lengkap**
Sistem mencatat waktu di setiap layanan untuk analisis dan laporan

</td>
<td width="33%">

#### ✅ **Fleksibel**
Bisa handle berbagai flow: langsung, via pendaftaran, multi-layanan

</td>
</tr>
</table>

---

## 📂 Project Structure

```
z-health-queue-app/
├── app/
│   ├── Models/              # Eloquent Models (Store, Queue, Counter)
│   ├── Http/Controllers/    # Controllers & API Endpoints
│   └── Providers/           # Service Providers
├── routes/
│   ├── web.php             # Web Routes (Inertia)
│   └── channels.php        # WebSocket Channel Authorization
├── resources/
│   ├── js/
│   │   ├── Pages/          # Vue Pages (Inertia)
│   │   ├── Components/ui/  # Shadcn-vue Components
│   │   └── Layouts/        # Layout Templates
│   └── views/              # Blade Templates
├── database/
│   ├── migrations/         # Database Schema
│   └── seeders/           # Data Seeders
└── public/                # Public Assets
```

---

## 🛣️ Roadmap

<table>
<tr>
<td width="50%">

### ✅ Completed
- [x] Multi-tenant SaaS Architecture
- [x] Email Verification System (6-digit code)
- [x] Automatic Tenant & Admin Creation
- [x] Basic Queue System (Take & Call)
- [x] Voice Announcement (TTS)
- [x] Real-time Broadcasting

</td>
<td width="50%">

### 🔜 Coming Soon
- [ ] WhatsApp Notification Integration
- [ ] Analytics & Reporting Dashboard
- [ ] Thermal Printer Integration
- [ ] Mobile App (Flutter)

</td>
</tr>
</table>

---

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

1. Fork the Project
2. Create your Feature Branch (`git checkout -b feature/AmazingFeature`)
3. Commit your Changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the Branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

---

## 📄 License

This project is licensed under the **MIT License** - see the [LICENSE](LICENSE) file for details.

---

<div align="center">

### 💙 Developed with passion by

**Fauzan Nur Hidayat**

[![GitHub](https://img.shields.io/badge/GitHub-fauzan05-181717?style=for-the-badge&logo=github)](https://github.com/fauzan05)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-Connect-0A66C2?style=for-the-badge&logo=linkedin)](https://linkedin.com)
[![Email](https://img.shields.io/badge/Email-Contact-EA4335?style=for-the-badge&logo=gmail&logoColor=white)](mailto:your.email@example.com)

---

⭐ **Star this repo if you find it helpful!** ⭐

</div>
