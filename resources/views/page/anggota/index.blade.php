@extends('layouts.app')

@section('title', 'Data Anggota')
@section('page-title', 'Data Anggota')

@section('content')
<div class="card-dark">
    <div class="card-head">
        <div>
            <div class="card-title"><i class="bi bi-people-fill me-2" style="color:#fb923c"></i>Data Anggota</div>
            <div class="card-sub">Daftar seluruh anggota perpustakaan</div>
        </div>
        @if(auth()->user()->role == 'admin')
        <a href="{{ route('anggota.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Anggota
        </a>
        @endif
    </div>

    {{-- Filter --}}
    <div class="p-3 border-bottom" style="border-color:#1e293b!important">
        <form method="GET" class="row g-2">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control form-control-sm"
                    placeholder="Cari nama atau email..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm w-100">
                    <i class="bi bi-search me-1"></i> Cari
                </button>
                <a href="{{ route('anggota.index') }}" class="btn btn-outline-secondary btn-sm w-100">Reset</a>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-dark-custom mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Anggota</th>
                    <th>Jenis</th>
                    <th>Jml Pinjam</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($anggotas as $a)
                <tr>
                    <td>{{ $loop->iteration + ($anggotas->currentPage() - 1) * $anggotas->perPage() }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            @if($a->detailUser?->foto)
                            <img src="{{ asset('storage/' . $a->detailUser->foto) }}"
                                style="width:34px;height:34px;border-radius:50%;object-fit:cover;border:2px solid #1d4ed8;">
                            @else
                            <div style="width:34px;height:34px;border-radius:50%;background:#1d4ed8;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:600;color:#fff;flex-shrink:0;">
                                {{ strtoupper(substr($a->name, 0, 2)) }}
                            </div>
                            @endif
                            <div>
                                <div class="td-bold">{{ $a->name }}</div>
                                <div style="font-size:11px;color:#64748b">{{ $a->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td>{{ $a->detailUser->jenis_anggota ?? '-' }}</td>
                    <td>
                        <span style="background:#1e3a5f;color:#60a5fa;padding:2px 10px;border-radius:20px;font-size:11px;">
                            {{ $a->detailUser->jml_pinjam ?? 0 }} buku
                        </span>
                    </td>
                    <td>
                        @if(($a->detailUser->status ?? 'aktif') == 'aktif')
                        <span class="badge-tersedia">Aktif</span>
                        @else
                        <span class="badge-rusak">Nonaktif</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('anggota.show', $a) }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if(auth()->user()->role == 'admin')
                            <a href="{{ route('anggota.edit', $a) }}" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('anggota.destroy', $a) }}"
                                onsubmit="return confirm('Hapus anggota ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4" style="color:#475569">
                        <i class="bi bi-people fs-3 d-block mb-2"></i>
                        Belum ada anggota
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($anggotas->hasPages())
    <div class="p-3 d-flex justify-content-end">
        {{ $anggotas->links() }}
    </div>
    @endif
</div>
@endsection