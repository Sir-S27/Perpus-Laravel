@extends('layouts.app')
@section('title', 'Laporan')
@section('page-title', 'Laporan Peminjaman')

@section('content')

{{-- Filter Bulan & Tahun --}}
<div class="card-dark mb-4">
    <div class="p-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Bulan</label>
                <select name="bulan" class="form-select form-select-sm">
                    @foreach(range(1,12) as $b)
                        <option value="{{ $b }}" {{ $bulan == $b ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($b)->translatedFormat('F') }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tahun</label>
                <select name="tahun" class="form-select form-select-sm">
                    @foreach($tahunList as $t)
                        <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100">
                    <i class="bi bi-search me-1"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="stat-label">Total Transaksi</div>
                <div class="stat-ic" style="background:#1e3a5f">
                    <i class="bi bi-arrow-left-right" style="color:#60a5fa"></i>
                </div>
            </div>
            <div class="stat-val">{{ $totalTransaksi }}</div>
            <div style="font-size:11px;color:#475569">Bulan ini</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="stat-label">Sedang Dipinjam</div>
                <div class="stat-ic" style="background:#1c1917">
                    <i class="bi bi-book" style="color:#fbbf24"></i>
                </div>
            </div>
            <div class="stat-val">{{ $totalDipinjam }}</div>
            <div style="font-size:11px;color:#475569">Belum dikembalikan</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="stat-label">Selesai</div>
                <div class="stat-ic" style="background:#052e16">
                    <i class="bi bi-check-circle" style="color:#34d399"></i>
                </div>
            </div>
            <div class="stat-val">{{ $totalSelesai }}</div>
            <div style="font-size:11px;color:#475569">Sudah dikembalikan</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="stat-label">Total Denda</div>
                <div class="stat-ic" style="background:#450a0a">
                    <i class="bi bi-cash" style="color:#f87171"></i>
                </div>
            </div>
            <div class="stat-val" style="font-size:18px">Rp {{ number_format($totalDenda, 0, ',', '.') }}</div>
            <div style="font-size:11px;color:#475569">Bulan ini</div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Tabel Transaksi --}}
    <div class="col-lg-8">
        <div class="card-dark">
            <div class="card-head">
                <div class="card-title"><i class="bi bi-list-ul me-2" style="color:#60a5fa"></i>Daftar Transaksi</div>
            </div>
            <div class="table-responsive">
                <table class="table table-dark-custom mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Kode</th>
                            <th>Anggota</th>
                            <th>Buku</th>
                            <th>Tgl Batas</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksi as $t)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><span class="td-bold">{{ $t->transaksi_code }}</span></td>
                            <td>{{ $t->anggota->name }}</td>
                            <td>
                                <span style="background:#1e3a5f;color:#60a5fa;padding:2px 10px;border-radius:20px;font-size:11px;">
                                    {{ $t->detailTransaksi->count() }} buku
                                </span>
                            </td>
                            <td>
                                @php $batas = \Carbon\Carbon::parse($t->tgl_batas) @endphp
                                <span style="color: {{ $t->status == 'dipinjam' && $batas->isPast() ? '#f87171' : '#94a3b8' }}">
                                    {{ $batas->format('d M Y') }}
                                </span>
                            </td>
                            <td>
                                @if($t->status == 'dipinjam')
                                    <span class="badge-dipinjam">Dipinjam</span>
                                @else
                                    <span class="badge-tersedia">Selesai</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4" style="color:#475569">
                                <i class="bi bi-inbox d-block mb-1"></i> Tidak ada transaksi bulan ini
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Buku Terpopuler --}}
    <div class="col-lg-4">
        <div class="card-dark">
            <div class="card-head">
                <div class="card-title"><i class="bi bi-trophy me-2" style="color:#fbbf24"></i>Buku Terpopuler</div>
            </div>
            <div class="p-3">
                @forelse($bukuTerpopuler as $i => $buku)
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div style="width:28px;height:28px;border-radius:50%;background:{{ ['#1e3a5f','#1e1b4b','#052e16','#1c1917','#450a0a'][$i] }};display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:600;color:{{ ['#60a5fa','#818cf8','#34d399','#fbbf24','#f87171'][$i] }};flex-shrink:0;">
                        {{ $i + 1 }}
                    </div>
                    <div style="flex:1;min-width:0">
                        <div class="td-bold" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $buku->judul }}</div>
                        <div style="font-size:11px;color:#64748b">{{ $buku->detail_transaksi_count }} kali dipinjam</div>
                    </div>
                </div>
                @empty
                <div class="text-center py-3" style="color:#475569;font-size:13px">
                    <i class="bi bi-inbox d-block mb-1"></i> Belum ada data
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection