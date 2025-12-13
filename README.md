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
REVERB_HOST="localhost"
REVERB_PORT=8080
REVERB_SCHEME=http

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
