<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Perpus Digital')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-w: 220px;
            --topbar-h: 52px;
            --bg-dark: #0f172a;
            --bg-card: #1e293b;
            --border: #1e293b;
            --text-main: #e2e8f0;
            --text-muted: #64748b;
            --blue: #1d4ed8;
            --blue-light: #3b82f6;
        }

        * {
            font-family: 'Plus Jakarta Sans', sans-serif;
            box-sizing: border-box;
        }

        body {
            background: var(--bg-dark);
            color: var(--text-main);
            margin: 0;
        }

        /* Sidebar */
        #sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--bg-dark);
            border-right: 1px solid #1e293b;
            display: flex;
            flex-direction: column;
            z-index: 1040;
        }

        .sb-brand {
            padding: 14px 16px;
            border-bottom: 1px solid #1e293b;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sb-logo {
            width: 34px;
            height: 34px;
            background: var(--blue);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sb-logo i {
            color: #fff;
            font-size: 17px;
        }

        .sb-name {
            color: #f1f5f9;
            font-size: 13px;
            font-weight: 600;
        }

        .sb-sub {
            color: var(--text-muted);
            font-size: 10px;
        }

        .sb-nav {
            flex: 1;
            overflow-y: auto;
            padding: 8px 0;
        }

        .sb-label {
            padding: 10px 16px 4px;
            font-size: 9px;
            font-weight: 600;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: #334155;
        }

        .sb-link {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 8px 16px;
            font-size: 12.5px;
            color: var(--text-muted);
            text-decoration: none;
            transition: all .15s;
        }

        .sb-link i {
            font-size: 15px;
            width: 16px;
            text-align: center;
        }

        .sb-link:hover {
            color: #94a3b8;
            background: rgba(255, 255, 255, .03);
        }

        .sb-link.active {
            color: #60a5fa;
            background: #1e3a5f;
            border-right: 2px solid var(--blue-light);
        }

        .sb-footer {
            padding: 12px 16px;
            border-top: 1px solid #1e293b;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sb-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--blue);
            flex-shrink: 0;
        }

        .sb-avatar-init {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--blue);
            border: 2px solid #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            flex-shrink: 0;
        }

        .sb-uname {
            color: #cbd5e1;
            font-size: 11.5px;
            font-weight: 500;
        }

        .sb-urole {
            color: var(--text-muted);
            font-size: 9.5px;
        }

        /* Topbar */
        #topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-w);
            right: 0;
            height: var(--topbar-h);
            background: var(--bg-dark);
            border-bottom: 1px solid #1e293b;
            display: flex;
            align-items: center;
            padding: 0 20px;
            gap: 10px;
            z-index: 1030;
        }

        .topbar-title {
            font-size: 14px;
            font-weight: 500;
            color: var(--text-main);
        }

        .topbar-right {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .user-chip {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--bg-card);
            border: 1px solid #263548;
            padding: 4px 12px 4px 5px;
            border-radius: 20px;
        }

        .chip-avatar {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            overflow: hidden;
            background: var(--blue);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .chip-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .chip-avatar span {
            color: #fff;
            font-size: 9px;
            font-weight: 600;
        }

        .chip-name {
            font-size: 11.5px;
            color: #94a3b8;
        }

        /* Main */
        #main {
            margin-left: var(--sidebar-w);
            margin-top: var(--topbar-h);
            padding: 20px;
            min-height: calc(100vh - var(--topbar-h));
        }

        /* Cards */
        .card-dark {
            background: var(--bg-card);
            border: 1px solid #263548;
            border-radius: 12px;
        }

        .card-head {
            padding: 12px 16px;
            border-bottom: 1px solid #1e293b;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-title {
            font-size: 13px;
            font-weight: 500;
            color: var(--text-main);
        }

        .card-sub {
            font-size: 10.5px;
            color: var(--text-muted);
        }

        /* Stat */
        .stat-card {
            background: var(--bg-card);
            border: 1px solid #263548;
            border-radius: 12px;
            padding: 14px 16px;
        }

        .stat-label {
            font-size: 11px;
            color: var(--text-muted);
        }

        .stat-val {
            font-size: 26px;
            font-weight: 500;
            color: var(--text-main);
            margin: 4px 0 2px;
        }

        .stat-ic {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-ic i {
            font-size: 15px;
        }

        /* Buku card */
        .buku-card {
            background: var(--bg-dark);
            border: 1px solid #1e293b;
            border-radius: 10px;
            overflow: hidden;
            transition: border-color .2s;
            width: 180px;
        }

        .buku-card:hover {
            border-color: var(--blue-light);
        }

        .buku-cover {
            width: 180px;
            height: 250px;
            object-fit: cover;
            object-position: center center;
        }

        .buku-cover-placeholder {
            width: 180px;
            height: 250px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .buku-cover-placeholder i {
            font-size: 30px;
            color: #334155;
        }

        .buku-cover-placeholder span {
            font-size: 10px;
            color: #334155;
        }

        .buku-body {
            padding: 10px 12px;
        }

        .buku-judul {
            font-size: 12px;
            font-weight: 500;
            color: #cbd5e1;
            margin-bottom: 3px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .buku-author {
            font-size: 10.5px;
            color: var(--text-muted);
            margin-bottom: 6px;
        }

        /* Badge */
        .badge-tersedia {
            background: #052e16;
            color: #34d399;
            border: 1px solid #065f46;
            font-size: 10px;
            padding: 2px 8px;
            border-radius: 20px;
        }

        .badge-dipinjam {
            background: #1c1917;
            color: #fbbf24;
            border: 1px solid #44403c;
            font-size: 10px;
            padding: 2px 8px;
            border-radius: 20px;
        }

        .badge-rusak {
            background: #450a0a;
            color: #f87171;
            border: 1px solid #7f1d1d;
            font-size: 10px;
            padding: 2px 8px;
            border-radius: 20px;
        }

        .badge-hilang {
            background: #2e1065;
            color: #c084fc;
            border: 1px solid #4c1d95;
            font-size: 10px;
            padding: 2px 8px;
            border-radius: 20px;
        }

        .badge-cat {
            background: #1e1b4b;
            color: #818cf8;
            border: 1px solid #312e81;
            font-size: 10px;
            padding: 2px 8px;
            border-radius: 20px;
        }

        /* Table */
        .table-dark-custom {
            color: var(--text-main);
        }

        .table-dark-custom thead tr {
            background: #162032;
        }

        .table-dark-custom th {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #334155;
            border-color: #1e293b;
            padding: 10px 14px;
        }

        .table-dark-custom td {
            font-size: 12.5px;
            color: #94a3b8;
            border-color: #1a2840;
            padding: 10px 14px;
            vertical-align: middle;
        }

        .table-dark-custom tbody tr:hover td {
            background: rgba(255, 255, 255, .02);
        }

        .td-bold {
            color: #cbd5e1 !important;
            font-weight: 500;
        }

        /* Form */
        .form-control,
        .form-select {
            background: var(--bg-dark) !important;
            border: 1px solid #334155 !important;
            color: var(--text-main) !important;
            border-radius: 8px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--blue-light) !important;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, .15) !important;
        }

        .form-control::placeholder {
            color: #475569 !important;
        }

        .form-label {
            color: #94a3b8;
            font-size: 12.5px;
            font-weight: 500;
        }

        /* Button */
        .btn-primary {
            background: var(--blue);
            border-color: var(--blue);
            font-size: 13px;
        }

        .btn-primary:hover {
            background: #1e40af;
            border-color: #1e40af;
        }

        .btn-outline-secondary {
            border-color: #334155;
            color: #94a3b8;
            font-size: 13px;
        }

        .btn-outline-secondary:hover {
            background: var(--bg-card);
            color: var(--text-main);
        }

        .btn-outline-danger {
            border-color: #7f1d1d;
            color: #f87171;
            font-size: 12px;
        }

        .btn-outline-primary {
            border-color: #1e3a5f;
            color: #60a5fa;
            font-size: 12px;
        }

        /* Alert */
        .alert-success {
            background: #052e16;
            border-color: #065f46;
            color: #34d399;
        }

        .alert-danger {
            background: #450a0a;
            border-color: #7f1d1d;
            color: #f87171;
        }

        /* Pagination */
        .pagination {
            gap: 4px;
        }

        .page-link {
            background: var(--bg-card) !important;
            border-color: #1e293b !important;
            color: #94a3b8 !important;
            border-radius: 6px !important;
            font-size: 12px;
        }

        .page-item.active .page-link {
            background: var(--blue) !important;
            border-color: var(--blue) !important;
            color: #fff !important;
        }

        @media (max-width: 768px) {
            #sidebar {
                transform: translateX(-100%);
            }

            #sidebar.show {
                transform: translateX(0);
            }

            #topbar,
            #main {
                left: 0;
                margin-left: 0;
            }
        }
    </style>
    @stack('styles')
</head>

<body>

    {{-- SIDEBAR --}}
    <nav id="sidebar">
        <div class="sb-brand">
            <div class="sb-logo"><i class="bi bi-book-half"></i></div>
            <div>
                <div class="sb-name">Perpus Digital</div>
                <div class="sb-sub">Library System</div>
            </div>
        </div>

        <div class="sb-nav">
            <div class="sb-label">Utama</div>
            <a href="{{ route('dashboard') }}"
                class="sb-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill" style="color:#60a5fa"></i> Dashboard
            </a>

            <div class="sb-label mt-2">Menu Master</div>
            <a href="{{ route('kategori.index') }}"
                class="sb-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                <i class="bi bi-tags-fill" style="color:#a78bfa"></i> Kategori
            </a>
            <a href="{{ route('buku.index') }}"
                class="sb-link {{ request()->routeIs('buku.*') ? 'active' : '' }}">
                <i class="bi bi-journals" style="color:#34d399"></i> Buku
            </a>
            <a href="{{ route('anggota.index') }}"
                class="sb-link {{ request()->routeIs('anggota.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill" style="color:#fb923c"></i> Anggota
            </a>

            <div class="sb-label mt-2">Transaksi</div>
            <a href="{{ route('transaksi.index') }}"
                class="sb-link {{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-left-right" style="color:#fbbf24"></i> Transaksi
            </a>
            <a href="{{ route('laporan.index') }}"
                class="sb-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph-fill" style="color:#38bdf8"></i> Laporan
            </a>

            <div class="sb-label mt-2">Pengaturan</div>
            <a href="{{ route('kebijakan.index') }}"
                class="sb-link {{ request()->routeIs('kebijakan.*') ? 'active' : '' }}">
                <i class="bi bi-shield-check" style="color:#f472b6"></i> Kebijakan
            </a>

            <div class="sb-label mt-2">Akun</div>
            <a href="{{ route('profil.edit') }}"
                class="sb-link {{ request()->routeIs('profil.*') ? 'active' : '' }}">
                <i class="bi bi-person-circle" style="color:#94a3b8"></i> Profil Saya
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sb-link w-100 border-0 text-start"
                    style="background:transparent;cursor:pointer;">
                    <i class="bi bi-box-arrow-left" style="color:#f87171"></i> Keluar
                </button>
            </form>
        </div>

        {{-- Foto profil di sidebar bawah --}}
        <div class="sb-footer">
            @if(auth()->user()->detailUser?->foto)
            <img src="{{ asset('storage/' . auth()->user()->detailUser->foto) }}"
                alt="foto" class="sb-avatar">
            @else
            <div class="sb-avatar-init">
                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>
            @endif
            <div>
                <div class="sb-uname">{{ auth()->user()->name }}</div>
                <div class="sb-urole">{{ ucfirst(auth()->user()->role ?? 'User') }}</div>
            </div>
        </div>
    </nav>

    {{-- TOPBAR --}}
    <header id="topbar">
        <button class="btn btn-sm d-md-none"
            onclick="document.getElementById('sidebar').classList.toggle('show')"
            style="background:transparent;border:none;color:#94a3b8;">
            <i class="bi bi-list fs-4"></i>
        </button>
        <span class="topbar-title">@yield('page-title', 'Dashboard')</span>
        <div class="topbar-right">
            <div class="user-chip">
                <div class="chip-avatar">
                    @if(auth()->user()->detailUser?->foto)
                    <img src="{{ asset('storage/' . auth()->user()->detailUser->foto) }}" alt="foto">
                    @else
                    <span>{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
                    @endif
                </div>
                <span class="chip-name">{{ auth()->user()->name }}</span>
            </div>
        </div>
    </header>

    {{-- MAIN --}}
    <main id="main">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-3">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-3">
            <i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}
            <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>