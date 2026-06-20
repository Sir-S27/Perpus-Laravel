<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpus Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: #0f172a;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Animated background */
        .bg-blob {
            position: fixed;
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.12;
            animation: float 10s ease-in-out infinite;
            z-index: 0;
        }
        .blob-1 { width: 500px; height: 500px; background: #1d4ed8; top: -150px; left: -150px; }
        .blob-2 { width: 400px; height: 400px; background: #7c3aed; bottom: -100px; right: -100px; animation-delay: 4s; }
        .blob-3 { width: 300px; height: 300px; background: #0ea5e9; top: 40%; left: 40%; animation-delay: 7s; }
        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-40px) scale(1.08); }
        }

        /* Grid */
        .bg-grid {
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(99,102,241,.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(99,102,241,.04) 1px, transparent 1px);
            background-size: 50px 50px;
            z-index: 0;
        }

        /* Navbar */
        .navbar-custom {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 100;
            padding: 16px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(15,23,42,.8);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(99,102,241,.1);
        }
        .nav-brand {
            display: flex; align-items: center; gap: 10px;
        }
        .nav-logo {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, #1d4ed8, #7c3aed);
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
        }
        .nav-logo i { color: #fff; font-size: 18px; }
        .nav-name { color: #f1f5f9; font-size: 15px; font-weight: 700; }
        .nav-links { display: flex; align-items: center; gap: 10px; }
        .btn-nav-login {
            padding: 7px 18px;
            border: 1px solid #334155;
            border-radius: 8px;
            color: #94a3b8;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            transition: all .2s;
        }
        .btn-nav-login:hover { border-color: #6366f1; color: #a5b4fc; }
        .btn-nav-register {
            padding: 7px 18px;
            background: linear-gradient(135deg, #1d4ed8, #7c3aed);
            border: none;
            border-radius: 8px;
            color: #fff;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            transition: opacity .2s;
        }
        .btn-nav-register:hover { opacity: .85; color: #fff; }

        /* Hero */
        .hero {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 100px 20px 60px;
        }
        .hero-badge {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(99,102,241,.15);
            border: 1px solid rgba(99,102,241,.3);
            border-radius: 20px;
            padding: 5px 14px;
            font-size: 12px; color: #a5b4fc;
            margin-bottom: 24px;
        }
        .hero-badge i { font-size: 13px; }
        .hero-title {
            font-size: clamp(36px, 6vw, 72px);
            font-weight: 800;
            line-height: 1.1;
            color: #f1f5f9;
            margin-bottom: 20px;
        }
        .hero-title span {
            background: linear-gradient(135deg, #60a5fa, #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hero-sub {
            font-size: clamp(14px, 2vw, 18px);
            color: #64748b;
            max-width: 560px;
            margin: 0 auto 36px;
            line-height: 1.7;
        }
        .hero-buttons { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
        .btn-hero-primary {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 13px 28px;
            background: linear-gradient(135deg, #1d4ed8, #7c3aed);
            border: none; border-radius: 10px;
            color: #fff; font-size: 14px; font-weight: 600;
            text-decoration: none;
            box-shadow: 0 4px 20px rgba(99,102,241,.35);
            transition: all .2s;
        }
        .btn-hero-primary:hover { opacity: .9; transform: translateY(-2px); color: #fff; }
        .btn-hero-secondary {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 13px 28px;
            background: transparent;
            border: 1px solid #334155; border-radius: 10px;
            color: #94a3b8; font-size: 14px; font-weight: 500;
            text-decoration: none;
            transition: all .2s;
        }
        .btn-hero-secondary:hover { border-color: #6366f1; color: #a5b4fc; }

        /* Stats */
        .stats-row {
            display: flex; justify-content: center; gap: 40px;
            margin-top: 60px; flex-wrap: wrap;
        }
        .stat-item { text-align: center; }
        .stat-num { font-size: 28px; font-weight: 700; color: #f1f5f9; }
        .stat-label { font-size: 12px; color: #475569; margin-top: 2px; }

        /* Features */
        .features {
            position: relative; z-index: 1;
            padding: 80px 20px;
            max-width: 1100px;
            margin: 0 auto;
        }
        .section-label {
            text-align: center;
            font-size: 11px; font-weight: 600;
            letter-spacing: .12em; text-transform: uppercase;
            color: #6366f1; margin-bottom: 12px;
        }
        .section-title {
            text-align: center;
            font-size: clamp(24px, 4vw, 36px);
            font-weight: 700; color: #f1f5f9;
            margin-bottom: 12px;
        }
        .section-sub {
            text-align: center;
            font-size: 14px; color: #475569;
            max-width: 500px; margin: 0 auto 50px;
        }
        .feature-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px; }
        .feature-card {
            background: rgba(30,41,59,.6);
            border: 1px solid #1e293b;
            border-radius: 14px; padding: 24px;
            transition: border-color .2s, transform .2s;
        }
        .feature-card:hover { border-color: rgba(99,102,241,.4); transform: translateY(-3px); }
        .feature-icon {
            width: 44px; height: 44px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 14px; font-size: 20px;
        }
        .feature-name { font-size: 14px; font-weight: 600; color: #e2e8f0; margin-bottom: 6px; }
        .feature-desc { font-size: 12.5px; color: #475569; line-height: 1.6; }

        /* Footer */
        .footer {
            position: relative; z-index: 1;
            text-align: center;
            padding: 30px 20px;
            border-top: 1px solid #1e293b;
            color: #334155; font-size: 12px;
        }
    </style>
</head>
<body>

<div class="bg-blob blob-1"></div>
<div class="bg-blob blob-2"></div>
<div class="bg-blob blob-3"></div>
<div class="bg-grid"></div>

{{-- Navbar --}}
<nav class="navbar-custom">
    <div class="nav-brand">
        <div class="nav-logo"><i class="bi bi-book-half"></i></div>
        <span class="nav-name">Perpus Digital</span>
    </div>
    <div class="nav-links">
        @auth
            <a href="{{ url('/dashboard') }}" class="btn-nav-register">
                <i class="bi bi-grid-1x2-fill me-1"></i> Dashboard
            </a>
        @else
            <a href="{{ route('login') }}" class="btn-nav-login">Masuk</a>
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="btn-nav-register">Daftar</a>
            @endif
        @endauth
    </div>
</nav>

{{-- Hero --}}
<section class="hero">
    <div>
        <div class="hero-badge">
            <i class="bi bi-stars"></i>
            Sistem Informasi Perpustakaan Digital
        </div>
        <h1 class="hero-title">
            Kelola Perpustakaan<br>
            <span>Lebih Mudah & Modern</span>
        </h1>
        <p class="hero-sub">
            Platform digital untuk mengelola koleksi buku, anggota, dan transaksi
            peminjaman perpustakaan secara efisien dan terorganisir.
        </p>
        <div class="hero-buttons">
            @auth
                <a href="{{ url('/dashboard') }}" class="btn-hero-primary">
                    <i class="bi bi-grid-1x2-fill"></i> Buka Dashboard
                </a>
            @else
                <a href="{{ route('register') }}" class="btn-hero-primary">
                    <i class="bi bi-person-plus-fill"></i> Mulai Sekarang
                </a>
                <a href="{{ route('login') }}" class="btn-hero-secondary">
                    <i class="bi bi-box-arrow-in-right"></i> Masuk
                </a>
            @endauth
        </div>

        <div class="stats-row">
            <div class="stat-item">
                <div class="stat-num">∞</div>
                <div class="stat-label">Koleksi Buku</div>
            </div>
            <div class="stat-item">
                <div class="stat-num" style="color:#60a5fa;">📚</div>
                <div class="stat-label">Kategori Lengkap</div>
            </div>
            <div class="stat-item">
                <div class="stat-num">24/7</div>
                <div class="stat-label">Akses Online</div>
            </div>
            <div class="stat-item">
                <div class="stat-num" style="color:#a78bfa;">⚡</div>
                <div class="stat-label">Cepat & Mudah</div>
            </div>
        </div>
    </div>
</section>

{{-- Features --}}
<section class="features">
    <div class="section-label">Fitur Unggulan</div>
    <h2 class="section-title">Semua yang Kamu Butuhkan</h2>
    <p class="section-sub">Solusi lengkap untuk pengelolaan perpustakaan modern</p>

    <div class="feature-grid">
        <div class="feature-card">
            <div class="feature-icon" style="background:#1e3a5f;">
                <i class="bi bi-shield-lock-fill" style="color:#60a5fa;"></i>
            </div>
            <div class="feature-name">Autentikasi Aman</div>
            <div class="feature-desc">Login dan register dengan sistem keamanan menggunakan Laravel Breeze yang terpercaya.</div>
        </div>
        <div class="feature-card">
            <div class="feature-icon" style="background:#1e1b4b;">
                <i class="bi bi-journals" style="color:#818cf8;"></i>
            </div>
            <div class="feature-name">Manajemen Buku</div>
            <div class="feature-desc">Tambah, edit, dan hapus koleksi buku lengkap dengan cover, kategori, dan status ketersediaan.</div>
        </div>
        <div class="feature-card">
            <div class="feature-icon" style="background:#052e16;">
                <i class="bi bi-tags-fill" style="color:#34d399;"></i>
            </div>
            <div class="feature-name">Kategori Buku</div>
            <div class="feature-desc">Organisir koleksi buku berdasarkan kategori untuk memudahkan pencarian dan pengelolaan.</div>
        </div>
        <div class="feature-card">
            <div class="feature-icon" style="background:#1c1917;">
                <i class="bi bi-people-fill" style="color:#fbbf24;"></i>
            </div>
            <div class="feature-name">Manajemen Anggota</div>
            <div class="feature-desc">Kelola data anggota perpustakaan lengkap dengan foto profil dan riwayat peminjaman.</div>
        </div>
        <div class="feature-card">
            <div class="feature-icon" style="background:#2e1065;">
                <i class="bi bi-arrow-left-right" style="color:#c084fc;"></i>
            </div>
            <div class="feature-name">Transaksi Peminjaman</div>
            <div class="feature-desc">Catat peminjaman dan pengembalian buku dengan perhitungan denda otomatis.</div>
        </div>
        <div class="feature-card">
            <div class="feature-icon" style="background:#450a0a;">
                <i class="bi bi-bar-chart-fill" style="color:#f87171;"></i>
            </div>
            <div class="feature-name">Laporan & Statistik</div>
            <div class="feature-desc">Pantau aktivitas perpustakaan melalui laporan dan statistik yang informatif.</div>
        </div>
    </div>
</section>

{{-- Footer --}}
<footer class="footer">
    <div>© 2025 Perpus Digital — Sistem Informasi Perpustakaan</div>
    <div style="margin-top:4px;">Dibuat dengan ❤️ menggunakan Laravel & Bootstrap</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>