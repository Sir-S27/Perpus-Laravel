<div align="center">

<!-- Animated SVG Banner -->
<svg width="800" height="200" viewBox="0 0 800 200" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <linearGradient id="bg" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" style="stop-color:#0f172a">
        <animate attributeName="stop-color" values="#0f172a;#1e1b4b;#0f172a" dur="6s" repeatCount="indefinite"/>
      </stop>
      <stop offset="50%" style="stop-color:#1e1b4b">
        <animate attributeName="stop-color" values="#1e1b4b;#0f172a;#1e1b4b" dur="6s" repeatCount="indefinite"/>
      </stop>
      <stop offset="100%" style="stop-color:#0f172a">
        <animate attributeName="stop-color" values="#0f172a;#1e1b4b;#0f172a" dur="6s" repeatCount="indefinite"/>
      </stop>
    </linearGradient>
    <linearGradient id="text-grad" x1="0%" y1="0%" x2="100%" y2="0%">
      <stop offset="0%" style="stop-color:#60a5fa"/>
      <stop offset="50%" style="stop-color:#a78bfa">
        <animate attributeName="stop-color" values="#a78bfa;#f472b6;#a78bfa" dur="3s" repeatCount="indefinite"/>
      </stop>
      <stop offset="100%" style="stop-color:#60a5fa"/>
    </linearGradient>
    <linearGradient id="line-grad" x1="0%" y1="0%" x2="100%" y2="0%">
      <stop offset="0%" style="stop-color:transparent"/>
      <stop offset="50%" style="stop-color:#6366f1"/>
      <stop offset="100%" style="stop-color:transparent"/>
    </linearGradient>
    <filter id="glow">
      <feGaussianBlur stdDeviation="3" result="coloredBlur"/>
      <feMerge>
        <feMergeNode in="coloredBlur"/>
        <feMergeNode in="SourceGraphic"/>
      </feMerge>
    </filter>
  </defs>

  <rect width="800" height="200" fill="url(#bg)" rx="16"/>

  <!-- Grid lines -->
  <line x1="0" y1="50" x2="800" y2="50" stroke="#1e293b" stroke-width="0.5" opacity="0.5"/>
  <line x1="0" y1="100" x2="800" y2="100" stroke="#1e293b" stroke-width="0.5" opacity="0.5"/>
  <line x1="0" y1="150" x2="800" y2="150" stroke="#1e293b" stroke-width="0.5" opacity="0.5"/>
  <line x1="200" y1="0" x2="200" y2="200" stroke="#1e293b" stroke-width="0.5" opacity="0.5"/>
  <line x1="400" y1="0" x2="400" y2="200" stroke="#1e293b" stroke-width="0.5" opacity="0.5"/>
  <line x1="600" y1="0" x2="600" y2="200" stroke="#1e293b" stroke-width="0.5" opacity="0.5"/>

  <!-- Floating particles -->
  <circle cx="60" cy="40" r="2.5" fill="#6366f1" filter="url(#glow)">
    <animate attributeName="opacity" values="0.2;1;0.2" dur="3s" repeatCount="indefinite"/>
    <animate attributeName="cy" values="40;30;40" dur="3s" repeatCount="indefinite"/>
  </circle>
  <circle cx="740" cy="120" r="2" fill="#818cf8" filter="url(#glow)">
    <animate attributeName="opacity" values="0.8;0.2;0.8" dur="2.5s" repeatCount="indefinite"/>
    <animate attributeName="cy" values="120;130;120" dur="2.5s" repeatCount="indefinite"/>
  </circle>
  <circle cx="120" cy="160" r="1.5" fill="#60a5fa" filter="url(#glow)">
    <animate attributeName="opacity" values="0.3;1;0.3" dur="4s" repeatCount="indefinite"/>
    <animate attributeName="cx" values="120;130;120" dur="4s" repeatCount="indefinite"/>
  </circle>
  <circle cx="680" cy="50" r="2" fill="#f472b6" filter="url(#glow)">
    <animate attributeName="opacity" values="0.5;0.1;0.5" dur="3.5s" repeatCount="indefinite"/>
    <animate attributeName="cy" values="50;40;50" dur="3.5s" repeatCount="indefinite"/>
  </circle>
  <circle cx="350" cy="170" r="1.5" fill="#a78bfa" filter="url(#glow)">
    <animate attributeName="opacity" values="0.1;0.8;0.1" dur="2.8s" repeatCount="indefinite"/>
    <animate attributeName="cx" values="350;360;350" dur="2.8s" repeatCount="indefinite"/>
  </circle>
  <circle cx="500" cy="30" r="2" fill="#34d399" filter="url(#glow)">
    <animate attributeName="opacity" values="0.4;0.9;0.4" dur="3.2s" repeatCount="indefinite"/>
    <animate attributeName="cy" values="30;20;30" dur="3.2s" repeatCount="indefinite"/>
  </circle>
  <circle cx="150" cy="80" r="1.5" fill="#fbbf24" filter="url(#glow)">
    <animate attributeName="opacity" values="0.6;0.1;0.6" dur="2.2s" repeatCount="indefinite"/>
  </circle>
  <circle cx="650" cy="170" r="2" fill="#60a5fa" filter="url(#glow)">
    <animate attributeName="opacity" values="0.2;0.7;0.2" dur="3.8s" repeatCount="indefinite"/>
    <animate attributeName="cy" values="170;160;170" dur="3.8s" repeatCount="indefinite"/>
  </circle>

  <!-- Book icon with pulse -->
  <text x="295" y="108" font-size="40" text-anchor="middle" fill="#6366f1" filter="url(#glow)">
    📚
  </text>
  <circle cx="295" cy="90" r="30" fill="none" stroke="#6366f1" stroke-width="1" opacity="0.3">
    <animate attributeName="r" values="25;35;25" dur="2s" repeatCount="indefinite"/>
    <animate attributeName="opacity" values="0.5;0;0.5" dur="2s" repeatCount="indefinite"/>
  </circle>

  <!-- Main title -->
  <text x="420" y="100" font-family="Arial, sans-serif" font-size="40" font-weight="bold"
        text-anchor="middle" fill="url(#text-grad)" filter="url(#glow)">
    Perpus Digital
  </text>

  <!-- Subtitle -->
  <text x="420" y="128" font-family="Arial, sans-serif" font-size="13"
        text-anchor="middle" fill="#94a3b8" letter-spacing="4">
    SISTEM INFORMASI PERPUSTAKAAN
  </text>
  <animate attributeName="opacity" values="0.6;1;0.6" dur="3s" repeatCount="indefinite"/>

  <!-- Animated bottom line -->
  <rect x="400" y="150" width="0" height="1.5" fill="url(#line-grad)" rx="1">
    <animate attributeName="width" values="0;400;0" dur="3s" repeatCount="indefinite"/>
    <animate attributeName="x" values="400;200;400" dur="3s" repeatCount="indefinite"/>
  </rect>

  <!-- Corner decorations -->
  <rect x="10" y="10" width="30" height="2" fill="#6366f1" rx="1">
    <animate attributeName="opacity" values="0.3;0.8;0.3" dur="2s" repeatCount="indefinite"/>
  </rect>
  <rect x="10" y="10" width="2" height="30" fill="#6366f1" rx="1">
    <animate attributeName="opacity" values="0.3;0.8;0.3" dur="2s" repeatCount="indefinite"/>
  </rect>
  <rect x="760" y="10" width="30" height="2" fill="#a78bfa" rx="1">
    <animate attributeName="opacity" values="0.8;0.3;0.8" dur="2s" repeatCount="indefinite"/>
  </rect>
  <rect x="788" y="10" width="2" height="30" fill="#a78bfa" rx="1">
    <animate attributeName="opacity" values="0.8;0.3;0.8" dur="2s" repeatCount="indefinite"/>
  </rect>
  <rect x="10" y="188" width="30" height="2" fill="#34d399" rx="1">
    <animate attributeName="opacity" values="0.5;1;0.5" dur="2.5s" repeatCount="indefinite"/>
  </rect>
  <rect x="10" y="160" width="2" height="30" fill="#34d399" rx="1">
    <animate attributeName="opacity" values="0.5;1;0.5" dur="2.5s" repeatCount="indefinite"/>
  </rect>
  <rect x="760" y="188" width="30" height="2" fill="#f472b6" rx="1">
    <animate attributeName="opacity" values="1;0.3;1" dur="2.5s" repeatCount="indefinite"/>
  </rect>
  <rect x="788" y="160" width="2" height="30" fill="#f472b6" rx="1">
    <animate attributeName="opacity" values="1;0.3;1" dur="2.5s" repeatCount="indefinite"/>
  </rect>
</svg>

<br/>

[![Typing SVG](https://readme-typing-svg.demolab.com?font=Fira+Code&size=16&duration=3000&pause=500&color=60A5FA&center=true&vCenter=true&multiline=true&width=600&height=60&lines=🔐+Login+%26+Register+dengan+Laravel+Breeze;📖+Kelola+Buku%2C+Anggota%2C+dan+Transaksi;📊+Laporan+Bulanan+%26+Struk+Peminjaman)](https://git.io/typing-svg)

<br/>

![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)

</div>

---

## 📌 Tentang Project

**Perpus Digital** adalah aplikasi sistem informasi perpustakaan berbasis web yang dibangun menggunakan **Laravel 12** dengan autentikasi **Laravel Breeze**. Aplikasi ini hadir dengan tampilan **dark mode** modern dan fitur manajemen perpustakaan yang lengkap — mulai dari pengelolaan buku, anggota, transaksi peminjaman, hingga laporan bulanan.

> 🎓 Dibuat sebagai tugas **Ujian Akhir Semester (UAS)** mata kuliah Web Programming  
> 🏫 Politeknik LP3I Kampus Tasikmalaya — Tahun Ajaran 2025/2026

---

## ✨ Fitur Utama

<div align="center">

| Fitur | Keterangan |
|-------|-----------|
| 🔐 **Login & Register** | Autentikasi menggunakan Laravel Breeze, register otomatis jadi anggota |
| 👥 **Role User** | Admin dan Anggota dengan hak akses berbeda |
| 📊 **Dashboard** | Statistik buku, kategori, tersedia & dipinjam |
| 🏷️ **Master Kategori** | CRUD kategori, klik kategori untuk lihat buku terkait |
| 📖 **Master Buku** | CRUD buku lengkap dengan cover via URL |
| 👤 **Manajemen Anggota** | CRUD anggota, detail profil & riwayat peminjaman |
| 📋 **Kebijakan Peminjaman** | Atur batas waktu, maksimal buku, dan denda per hari |
| 🔄 **Transaksi Peminjaman** | Catat peminjaman & pengembalian dengan hitung denda otomatis |
| 🧾 **Struk Peminjaman** | Print struk thermal langsung dari browser |
| 📈 **Laporan Bulanan** | Rekap transaksi, total denda, dan buku terpopuler |
| 🔍 **Filter & Pencarian** | Cari buku by judul, pengarang, kategori, status |
| 👤 **Edit Profil** | Update data diri, foto profil, dan password |
| 🌙 **Dark Mode** | Tampilan gelap elegan dengan aksen biru-ungu |

</div>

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

### 🔄 Transaksi
![Transaksi](screenshots/transaksi.png)

### 📈 Laporan
![Laporan](screenshots/laporan.png)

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
├── detail_users          → Detail user (foto, alamat, jenis kelamin, status, jml_pinjam, dll)
├── kategoris             → Kategori buku
├── books                 → Data buku (judul, pengarang, cover URL, dll)
├── kebijakan             → Aturan peminjaman (batas waktu, max buku, denda)
├── transaksi             → Data transaksi peminjaman
└── detail_transaksi      → Detail buku per transaksi (status, denda, tgl kembali)
```

---

## 📁 Struktur Folder

```
perpus-digital/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── DashboardController.php
│   │   │   ├── KategoriController.php
│   │   │   ├── BukuController.php
│   │   │   ├── AnggotaController.php
│   │   │   ├── KebijakanController.php
│   │   │   ├── TransaksiController.php
│   │   │   ├── LaporanController.php
│   │   │   └── ProfileController.php
│   │   └── Middleware/
│   │       └── AdminMiddleware.php
│   └── Models/
│       ├── User.php
│       ├── DetailUser.php
│       ├── Kategori.php
│       ├── Book.php
│       ├── Kebijakan.php
│       ├── Transaksi.php
│       └── DetailTransaksi.php
├── database/
│   └── migrations/
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php         ← Layout utama (sidebar + topbar)
│       │   └── guest.blade.php       ← Layout login & register
│       ├── page/
│       │   ├── kategori/             ← Views CRUD kategori
│       │   ├── buku/                 ← Views CRUD buku
│       │   ├── anggota/              ← Views CRUD anggota
│       │   ├── kebijakan/            ← Views kebijakan peminjaman
│       │   ├── transaksi/            ← Views transaksi & pengembalian
│       │   ├── laporan/              ← Views laporan bulanan
│       │   └── profil/               ← Views edit profil
│       └── dashboard.blade.php
└── routes/
    ├── web.php
    └── auth.php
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

Setelah register, ubah role user menjadi admin via tinker:

```bash
php artisan tinker
```
```php
App\Models\User::where('email', 'email@kamu.com')->update(['role' => 'admin']);
```

---

## 🔑 Hak Akses

<div align="center">

| Fitur | Admin | Anggota |
|-------|:-----:|:-------:|
| Lihat buku & kategori | ✅ | ✅ |
| Tambah / Edit / Hapus buku | ✅ | ❌ |
| Tambah / Edit / Hapus kategori | ✅ | ❌ |
| Kelola anggota | ✅ | ❌ |
| Buat transaksi peminjaman | ✅ | ❌ |
| Lihat transaksi | ✅ | ✅ |
| Kelola kebijakan | ✅ | ❌ |
| Lihat laporan | ✅ | ❌ |
| Edit profil sendiri | ✅ | ✅ |

</div>

---

## 📋 Daftar Route

| Method | URL | Fungsi |
|--------|-----|--------|
| GET | `/dashboard` | Halaman dashboard |
| GET | `/kategori` | Daftar kategori |
| GET | `/kategori/{id}` | Buku per kategori |
| GET | `/buku` | Daftar buku |
| GET | `/anggota` | Daftar anggota |
| GET | `/kebijakan` | Kebijakan peminjaman |
| GET | `/transaksi` | Daftar transaksi |
| POST | `/transaksi/{id}/kembali` | Proses pengembalian |
| GET | `/laporan` | Laporan bulanan |
| GET | `/profil` | Edit profil |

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

<br/>

![Profile Views](https://komarev.com/ghpvc/?username=Sir-S27&color=6366f1&style=for-the-badge&label=Profile+Views)

</div>

---

<div align="center">

⭐ Jangan lupa kasih **star** kalau project ini membantu!

![Wave](https://capsule-render.vercel.app/api?type=waving&color=gradient&customColorList=12&height=80&section=footer)

</div>