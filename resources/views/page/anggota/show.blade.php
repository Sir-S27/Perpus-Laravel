@extends('layouts.app')

@section('title', 'Detail Anggota')
@section('page-title', 'Detail Anggota')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-dark mb-3">
            <div class="card-head">
                <div class="d-flex align-items-center gap-3">
                    @if($anggota->detailUser?->foto)
                        <img src="{{ asset('storage/' . $anggota->detailUser->foto) }}"
                             style="width:50px;height:50px;border-radius:50%;object-fit:cover;border:2px solid #1d4ed8;">
                    @else
                        <div style="width:50px;height:50px;border-radius:50%;background:#1d4ed8;display:flex;align-items:center;justify-content:center;font-size:16px;font-weight:600;color:#fff;">
                            {{ strtoupper(substr($anggota->name, 0, 2)) }}
                        </div>
                    @endif
                    <div>
                        <div class="card-title">{{ $anggota->name }}</div>
                        <div class="card-sub">{{ $anggota->email }}</div>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    @if(auth()->user()->role == 'admin')
                        <a href="{{ route('anggota.edit', $anggota) }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-pencil me-1"></i> Edit
                        </a>
                    @endif
                    <a href="{{ route('anggota.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div style="font-size:11px;color:#64748b">Tempat Lahir</div>
                        <div class="td-bold">{{ $anggota->detailUser->tempat_lahir ?? '-' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:11px;color:#64748b">Tanggal Lahir</div>
                        <div class="td-bold">{{ $anggota->detailUser->tgl_lahir ?? '-' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:11px;color:#64748b">Jenis Kelamin</div>
                        <div class="td-bold">
                            {{ ($anggota->detailUser->jenis_kelamin ?? '') == 'L' ? 'Laki-laki' : (($anggota->detailUser->jenis_kelamin ?? '') == 'P' ? 'Perempuan' : '-') }}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:11px;color:#64748b">Jenis Anggota</div>
                        <div class="td-bold">{{ $anggota->detailUser->jenis_anggota ?? '-' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:11px;color:#64748b">Status</div>
                        <div class="mt-1">
                            @if(($anggota->detailUser->status ?? 'aktif') == 'aktif')
                                <span class="badge-tersedia">Aktif</span>
                            @else
                                <span class="badge-rusak">Nonaktif</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:11px;color:#64748b">Jumlah Pinjam</div>
                        <div class="td-bold">{{ $anggota->detailUser->jml_pinjam ?? 0 }} buku</div>
                    </div>
                    <div class="col-12">
                        <div style="font-size:11px;color:#64748b">Alamat</div>
                        <div class="td-bold">{{ $anggota->detailUser->alamat ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Riwayat Transaksi --}}
        <div class="card-dark">
            <div class="card-head">
                <div class="card-title"><i class="bi bi-clock-history me-2" style="color:#fbbf24"></i>Riwayat Peminjaman</div>
            </div>
            <div class="table-responsive">
                <table class="table table-dark-custom mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Kode</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Batas</th>
                            <th>Buku</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($anggota->transaksiAsAnggota as $t)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><span class="td-bold">{{ $t->transaksi_code }}</span></td>
                            <td>{{ \Carbon\Carbon::parse($t->tgl_pinjam)->format('d M Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($t->tgl_batas)->format('d M Y') }}</td>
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
                            <td colspan="7" class="text-center py-4" style="color:#475569">
                                <i class="bi bi-inbox d-block mb-1"></i> Belum ada riwayat peminjaman
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection