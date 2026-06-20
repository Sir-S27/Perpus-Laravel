@extends('layouts.app')
@section('title', 'Kategori')
@section('page-title', 'Master Kategori')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 style="color:#e2e8f0;font-weight:500;">Daftar Kategori</h5>
        <p style="color:#475569;font-size:12px;margin:0;">Kelola kategori koleksi buku</p>
    </div>
    @if(auth()->user()->role == 'admin')
    <a href="{{ route('kategori.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
    </a>
    @endif
</div>

<div class="card-dark">
    <div class="table-responsive">
        <table class="table table-dark-custom mb-0">
            <thead>
                <tr>
                    <th style="width:50px;">#</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th class="text-center">Jumlah Buku</th>
                    @if(auth()->user()->role == 'admin')
                    <th class="text-center">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($kategoris as $k)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:32px;height:32px;background:#1e1b4b;border-radius:7px;display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-tag-fill" style="color:#818cf8;font-size:13px;"></i>
                            </div>
                            <span class="td-bold">
                                <a href="{{ route('kategori.show', $k) }}"
                                    style="color:#cbd5e1;text-decoration:none;">
                                    {{ $k->nama_kategori }}
                                </a>
                            </span>
                        </div>
                    </td>
                    <td>{{ Str::limit($k->deskripsi, 60) ?: '—' }}</td>
                    <td class="text-center">
                        <span class="badge-cat">{{ $k->books_count }} buku</span>
                    </td>
                    @if(auth()->user()->role == 'admin')
                    <td class="text-center">
                        <a href="{{ route('kategori.edit', $k) }}"
                            class="btn btn-outline-primary btn-sm me-1">
                            <i class="bi bi-pencil-fill"></i>
                        </a>
                        <form action="{{ route('kategori.destroy', $k) }}"
                            method="POST" class="d-inline"
                            onsubmit="return confirm('Yakin hapus kategori ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-trash-fill"></i>
                            </button>
                        </form>
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="{{ auth()->user()->role == 'admin' ? 5 : 4 }}" class="text-center py-5" style="color:#334155;">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                        Belum ada data kategori
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($kategoris->hasPages())
    <div class="p-3">{{ $kategoris->links() }}</div>
    @endif
</div>
@endsection