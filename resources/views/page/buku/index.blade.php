@extends('layouts.app')
@section('title', 'Data Buku')
@section('page-title', 'Master Buku')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 style="color:#e2e8f0;font-weight:500;">Daftar Buku</h5>
        <p style="color:#475569;font-size:12px;margin:0;">Kelola koleksi buku perpustakaan</p>
    </div>
    @if(auth()->user()->role == 'admin')
        <a href="{{ route('buku.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Buku
        </a>
    @endif
</div>

{{-- Filter --}}
<div class="card-dark mb-4">
    <div class="p-3">
        <form method="GET" action="{{ route('buku.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Cari judul, pengarang, kode..."
                       value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="kategori" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $k)
                        <option value="{{ $k->id }}" {{ request('kategori') == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="rusak"    {{ request('status') == 'rusak'    ? 'selected' : '' }}>Rusak</option>
                    <option value="hilang"   {{ request('status') == 'hilang'   ? 'selected' : '' }}>Hilang</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm w-100">
                    <i class="bi bi-search"></i> Cari
                </button>
                @if(request()->hasAny(['search','kategori','status']))
                <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-x-lg"></i>
                </a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Grid Buku --}}
<div class="d-flex flex-wrap gap-3">
    @forelse($bukus as $buku)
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
            <div class="d-flex align-items-center justify-content-between mt-2">
                <span class="badge-{{ $buku->status }}">{{ ucfirst($buku->status) }}</span>
                @if(auth()->user()->role == 'admin')
                    <div class="d-flex gap-1">
                        <a href="{{ route('buku.edit', $buku) }}"
                           class="btn btn-outline-primary btn-sm py-0 px-2">
                            <i class="bi bi-pencil-fill" style="font-size:10px;"></i>
                        </a>
                        <form action="{{ route('buku.destroy', $buku) }}" method="POST"
                              onsubmit="return confirm('Yakin hapus buku ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm py-0 px-2">
                                <i class="bi bi-trash-fill" style="font-size:10px;"></i>
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="w-100">
        <div class="card-dark text-center py-5" style="color:#334155;">
            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
            Belum ada data buku
        </div>
    </div>
    @endforelse
</div>

@if($bukus->hasPages())
<div class="mt-4">{{ $bukus->links() }}</div>
@endif
@endsection