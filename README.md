<div align="center">

<!-- Animated SVG Banner -->
<svg width="800" height="160" viewBox="0 0 800 160" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <linearGradient id="bg" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" style="stop-color:#0f172a"/>
      <stop offset="50%" style="stop-color:#1e1b4b"/>
      <stop offset="100%" style="stop-color:#0f172a"/>
    </linearGradient>
    <linearGradient id="text-grad" x1="0%" y1="0%" x2="100%" y2="0%">
      <stop offset="0%" style="stop-color:#60a5fa"/>
      <stop offset="50%" style="stop-color:#a78bfa"/>
      <stop offset="100%" style="stop-color:#60a5fa">
        <animate attributeName="offset" values="0.5;1;0.5" dur="4s" repeatCount="indefinite"/>
      </stop>
    </linearGradient>
    <linearGradient id="line-grad" x1="0%" y1="0%" x2="100%" y2="0%">
      <stop offset="0%" style="stop-color:transparent"/>
      <stop offset="50%" style="stop-color:#6366f1"/>
      <stop offset="100%" style="stop-color:transparent"/>
    </linearGradient>
  </defs>
  <rect width="800" height="160" fill="url(#bg)" rx="16"/>
  <!-- Animated dots -->
  <circle cx="60" cy="40" r="2" fill="#6366f1" opacity="0.4">
    <animate attributeName="opacity" values="0.2;0.8;0.2" dur="3s" repeatCount="indefinite"/>
  </circle>
  <circle cx="740" cy="120" r="2" fill="#818cf8" opacity="0.4">
    <animate attributeName="opacity" values="0.8;0.2;0.8" dur="2.5s" repeatCount="indefinite"/>
  </circle>
  <circle cx="400" cy="20" r="1.5" fill="#60a5fa" opacity="0.5">
    <animate attributeName="opacity" values="0.3;1;0.3" dur="2s" repeatCount="indefinite"/>
  </circle>
  <circle cx="150" cy="130" r="1.5" fill="#a78bfa" opacity="0.4">
    <animate attributeName="opacity" values="0.5;0.1;0.5" dur="3.5s" repeatCount="indefinite"/>
  </circle>
  <circle cx="650" cy="30" r="2" fill="#818cf8" opacity="0.3">
    <animate attributeName="opacity" values="0.1;0.6;0.1" dur="2.8s" repeatCount="indefinite"/>
  </circle>
  <!-- Book icon -->
  <text x="310" y="92" font-size="36" text-anchor="middle" fill="#6366f1" opacity="0.9">📚</text>
  <!-- Main title -->
  <text x="400" y="88" font-family="Arial, sans-serif" font-size="38" font-weight="bold" text-anchor="middle" fill="url(#text-grad)">Perpus Digital</text>
  <!-- Subtitle -->
  <text x="400" y="115" font-family="Arial, sans-serif" font-size="14" text-anchor="middle" fill="#94a3b8" letter-spacing="3">SISTEM INFORMASI PERPUSTAKAAN</text>
  <!-- Bottom line animated -->
  <rect x="200" y="130" width="400" height="1" fill="url(#line-grad)" rx="1">
    <animate attributeName="width" values="0;400;0" dur="3s" repeatCount="indefinite"/>
    <animate attributeName="x" values="400;200;400" dur="3s" repeatCount="indefinite"/>
  </rect>
</svg>

<br/>

![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)

</div>

---

## 📌 Tentang Project

**Perpus Digital** adalah aplikasi sistem informasi perpustakaan berbasis web yang dibangun menggunakan **Laravel 12** dengan autentikasi **Laravel Breeze**. Aplikasi ini hadir dengan tampilan **dark mode** modern dan fitur manajemen buku serta kategori yang lengkap.

> 🎓 Dibuat sebagai tugas **Ujian Akhir Semester (UAS)** mata kuliah Web Programming  
> 🏫 Politeknik LP3I Kampus Tasikmalaya — Tahun Ajaran 2025/2026

---

## ✨ Fitur Utama

| Fitur | Keterangan |
|-------|-----------|
| 🔐 **Login & Register** | Autentikasi menggunakan Laravel Breeze |
| 👥 **Role User** | Admin, Petugas, dan Anggota |
| 📊 **Dashboard** | Statistik buku, kategori, tersedia & dipinjam |
| 🏷️ **Master Kategori** | CRUD kategori koleksi buku |
| 📖 **Master Buku** | CRUD buku lengkap dengan cover |
| 🖼️ **Upload Cover** | Upload foto cover buku |
| 👤 **Foto Profil** | Upload foto profil user |
| 🔍 **Filter & Pencarian** | Cari buku by judul, pengarang, kategori, status |
| 🌙 **Dark Mode** | Tampilan gelap elegan dengan aksen biru-ungu |

---

## 📸 Screenshot

### 🏠 Dashboard
![Dashboard](screenshots/dashboard.png)

### 🔐 Login
![Login](screenshots/login.png)

### 🏷️ Kategori
![Kategori](screenshots/kategori.png)

### 📖 Buku
![Buku](screenshots/buku.png)

---  

## 🛠️ Tech Stack

<div align="center">

| Teknologi | Versi | Kegunaan |
|-----------|-------|----------|
| **Laravel** | 12.x | Backend Framework |
| **Laravel Breeze** | 2.x | Autentikasi |
| **PHP** | 8.2 | Server-side Language |
| **MySQL** | 8.0 | Database |
| **Bootstrap** | 5.3 | CSS Framework |
| **Bootstrap Icons** | 1.11 | Icon Library |
| **Vite** | 6.x | Asset Bundler |

</div>

---

## 🗄️ Struktur Database

```
perpus_digital
├── users                 → Data user (nama, email, password, role)
├── detail_users          → Detail user (foto, alamat, jenis kelamin, dll)
├── kategoris             → Kategori buku
├── books                 → Data buku (judul, pengarang, cover, dll)
├── kebijakan             → Aturan peminjaman
├── transaksi             → Data transaksi peminjaman
└── detail_transaksi      → Detail transaksi peminjaman
```

---

## 📁 Struktur Folder

```
perpus-digital/
├── app/
│   ├── Http/Controllers/
│   │   ├── DashboardController.php
│   │   ├── KategoriController.php
│   │   └── BukuController.php
│   └── Models/
│       ├── User.php
│       ├── DetailUser.php
│       ├── Kategori.php
│       └── Book.php
├── database/
│   └── migrations/
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php       ← Layout utama (sidebar + topbar)
│       │   └── guest.blade.php     ← Layout login & register
│       ├── page/
│       │   ├── kategori/           ← Views CRUD kategori
│       │   └── buku/               ← Views CRUD buku
│       └── dashboard.blade.php
└── routes/
    └── web.php
```

---

## 🚀 Cara Instalasi

### 1. Clone Repository
```bash
git clone https://github.com/Sir-S27/perpus-digital.git
cd perpus-digital
```

### 2. Install Dependency
```bash
composer install
npm install
```

### 3. Setting Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Konfigurasi Database
Edit file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perpus_digital
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Buat Database
```sql
CREATE DATABASE perpus_digital;
```

### 6. Jalankan Migration
```bash
php artisan migrate
php artisan storage:link
```

### 7. Jalankan Aplikasi
```bash
# Terminal 1
npm run dev

# Terminal 2
php artisan serve
```

### 8. Akses Aplikasi
```
http://localhost:8000
```

---

## 👤 Ubah Role ke Admin

```bash
php artisan tinker
```
```php
App\Models\User::where('email', 'email@kamu.com')->update(['role' => 'admin']);
```

---

## 📋 Daftar Route

| Method | URL | Controller | Fungsi |
|--------|-----|------------|--------|
| GET | `/dashboard` | DashboardController | Halaman dashboard |
| GET | `/kategori` | KategoriController | Daftar kategori |
| POST | `/kategori` | KategoriController | Simpan kategori |
| PATCH | `/kategori/{id}` | KategoriController | Update kategori |
| DELETE | `/kategori/{id}` | KategoriController | Hapus kategori |
| GET | `/buku` | BukuController | Daftar buku |
| POST | `/buku` | BukuController | Simpan buku |
| PUT | `/buku/{id}` | BukuController | Update buku |
| DELETE | `/buku/{id}` | BukuController | Hapus buku |

---

## 👨‍💻 Developer

<div align="center">

<img src="https://github.com/Sir-S27.png" width="100" height="100" style="border-radius: 50%;" alt="Sigit Pramudya"/>

### Sigit Pramudya

[![GitHub](https://img.shields.io/badge/GitHub-Sir--S27-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/Sir-S27)

| | |
|--|--|
| **Mata Kuliah** | Web Programming |
| **Dosen** | Nabila Azzahra, S.Kom |
| **Kampus** | Politeknik LP3I Tasikmalaya |
| **Kelas** | TI25 |
| **Tahun** | 2025/2026 |

</div>

---

<div align="center">

⭐ Jangan lupa kasih **star** kalau project ini membantu!

![Wave](https://capsule-render.vercel.app/api?type=waving&color=gradient&customColorList=12&height=80&section=footer)

</div>