@extends('layouts.app')
@section('title', 'Transaksi')
@section('page-title', 'Transaksi Peminjaman')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 style="color:#e2e8f0;font-weight:500;">Daftar Transaksi</h5>
        <p style="color:#475569;font-size:12px;margin:0;">Kelola peminjaman buku</p>
    </div>
    @if(auth()->user()->role == 'admin')
        <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Transaksi
        </a>
    @endif
</div>

{{-- Filter --}}
<div class="card-dark mb-4">
    <div class="p-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Cari kode transaksi atau nama anggota..."
                       value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="selesai"  {{ request('status') == 'selesai'  ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm w-100">
                    <i class="bi bi-search me-1"></i> Cari
                </button>
                <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary btn-sm w-100">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card-dark">
    <div class="table-responsive">
        <table class="table table-dark-custom mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Kode</th>
                    <th>Anggota</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Batas</th>
                    <th>Buku</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksi as $t)
                <tr>
                    <td>{{ $loop->iteration + ($transaksi->currentPage() - 1) * $transaksi->perPage() }}</td>
                    <td><span class="td-bold">{{ $t->transaksi_code }}</span></td>
                    <td>
                        <div class="td-bold">{{ $t->anggota->name }}</div>
                        <div style="font-size:11px;color:#64748b">{{ $t->anggota->email }}</div>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($t->tgl_pinjam)->format('d M Y') }}</td>
                    <td>
                        @php $batas = \Carbon\Carbon::parse($t->tgl_batas) @endphp
                        <span style="color: {{ $t->status == 'dipinjam' && $batas->isPast() ? '#f87171' : '#94a3b8' }}">
                            {{ $batas->format('d M Y') }}
                        </span>
                    </td>
                    <td>
                        <span style="background:#1e3a5f;color:#60a5fa;padding:2px 10px;border-radius:20px;font-size:11px;">
                            {{ $t->detailTransaksi->count() }} buku
                        </span>
                    </td>
                    <td>
                        @if($t->status == 'dipinjam')
                            <span class="badge-dipinjam">Dipinjam</span>
                        @else
                            <span class="badge-tersedia">Selesai</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('transaksi.show', $t) }}" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5" style="color:#334155;">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                        Belum ada transaksi
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($transaksi->hasPages())
    <div class="p-3 d-flex justify-content-end">
        {{ $transaksi->links() }}
    </div>
    @endif
</div>
@endsection