@extends('layouts.app')
@section('title', 'Buku - ' . $kategori->nama_kategori)
@section('page-title', 'Kategori: ' . $kategori->nama_kategori)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 style="color:#e2e8f0;font-weight:500;">
            <i class="bi bi-tag-fill me-2" style="color:#818cf8"></i>{{ $kategori->nama_kategori }}
        </h5>
        <p style="color:#475569;font-size:12px;margin:0;">{{ $kategori->deskripsi ?? 'Tidak ada deskripsi' }}</p>
    </div>
    <a href="{{ route('kategori.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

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
            Belum ada buku di kategori ini
        </div>
    </div>
    @endforelse
</div>

@if($bukus->hasPages())
<div class="mt-4">{{ $bukus->links() }}</div>
@endif
@endsection