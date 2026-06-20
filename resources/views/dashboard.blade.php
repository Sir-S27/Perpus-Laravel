@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="mb-3">
    <h5 style="color:#e2e8f0;font-weight:500;">Selamat datang, {{ auth()->user()->name }} 👋</h5>
    <p style="color:#475569;font-size:12.5px;">Berikut ringkasan perpustakaan hari ini</p>
</div>

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="stat-label">Total Buku</span>
                <div class="stat-ic" style="background:#1e3a5f;">
                    <i class="bi bi-journals" style="color:#60a5fa;"></i>
                </div>
            </div>
            <div class="stat-val">{{ $totalBuku }}</div>
            <small style="color:#475569;font-size:10.5px;">Koleksi perpustakaan</small>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="stat-label">Kategori</span>
                <div class="stat-ic" style="background:#1e1b4b;">
                    <i class="bi bi-tags-fill" style="color:#818cf8;"></i>
                </div>
            </div>
            <div class="stat-val">{{ $totalKategori }}</div>
            <small style="color:#475569;font-size:10.5px;">Jenis koleksi</small>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="stat-label">Tersedia</span>
                <div class="stat-ic" style="background:#052e16;">
                    <i class="bi bi-check-circle-fill" style="color:#34d399;"></i>
                </div>
            </div>
            <div class="stat-val">{{ $bukuTersedia }}</div>
            <small style="color:#34d399;font-size:10.5px;">Siap dipinjam</small>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="stat-label">Dipinjam</span>
                <div class="stat-ic" style="background:#1c1917;">
                    <i class="bi bi-person-check-fill" style="color:#fbbf24;"></i>
                </div>
            </div>
            <div class="stat-val">{{ $bukuDipinjam }}</div>
            <small style="color:#fbbf24;font-size:10.5px;">Sedang dipinjam</small>
        </div>
    </div>
</div>

{{-- Buku Terbaru --}}
<div class="card-dark">
    <div class="card-head">
        <div>
            <div class="card-title">Buku Terbaru</div>
            <div class="card-sub">Koleksi terbaru perpustakaan</div>
        </div>
        <a href="{{ route('buku.index') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-eye me-1"></i> Lihat Semua
        </a>
    </div>
    <div class="p-3">
        <div class="d-flex flex-wrap gap-3">
            @forelse($recentBuku as $buku)
            <div class="buku-card">
                @if($buku->cover)
                    <img src="{{ $buku->cover }}" alt="{{ $buku->judul }}" class="buku-cover"
                         onerror="this.parentElement.innerHTML='<div class=\'buku-cover-placeholder\' style=\'background:linear-gradient(135deg,#1e293b,#0f172a);\'><i class=\'bi bi-book-half\'></i><span>Tidak ada cover</span></div>'">
                @else
                    <div class="buku-cover-placeholder"
                         style="background:linear-gradient(135deg,#1e293b,#0f172a);">
                        <i class="bi bi-book-half"></i>
                        <span>Tidak ada cover</span>
                    </div>
                @endif
                <div class="buku-body">
                    <div class="buku-judul" title="{{ $buku->judul }}">{{ $buku->judul }}</div>
                    <div class="buku-author">{{ $buku->pengarang }}</div>
                    <span class="badge-{{ $buku->status }}">{{ ucfirst($buku->status) }}</span>
                </div>
            </div>
            @empty
            <div class="w-100 text-center py-5" style="color:#334155;">
                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                Belum ada data buku
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection