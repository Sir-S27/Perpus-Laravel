@extends('layouts.app')
@section('title', 'Detail Transaksi')
@section('page-title', 'Detail Transaksi')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">

        {{-- Info Transaksi --}}
        <div class="card-dark mb-3">
            <div class="card-head">
                <div>
                    <div class="card-title">
                        <i class="bi bi-receipt me-2" style="color:#fbbf24"></i>
                        {{ $transaksi->transaksi_code }}
                    </div>
                    <div class="card-sub">Detail transaksi peminjaman</div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    @if($transaksi->status == 'dipinjam')
                        <span class="badge-dipinjam">Dipinjam</span>
                    @else
                        <span class="badge-tersedia">Selesai</span>
                    @endif

                    {{-- Tombol print untuk semua role --}}
                    <button onclick="printStruk()" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-printer me-1"></i> Print Struk
                    </button>

                    @if(auth()->user()->role !== 'anggota')
                    <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                    @else
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-grid-1x2-fill me-1"></i> Dashboard
                    </a>
                    @endif
                </div>
            </div>
            <div class="p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div style="font-size:11px;color:#64748b">Anggota</div>
                        <div class="td-bold">{{ $transaksi->anggota->name }}</div>
                        <div style="font-size:11px;color:#64748b">{{ $transaksi->anggota->email }}</div>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:11px;color:#64748b">Petugas</div>
                        <div class="td-bold">{{ $transaksi->petugas->name }}</div>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:11px;color:#64748b">Tanggal Pinjam</div>
                        <div class="td-bold">{{ \Carbon\Carbon::parse($transaksi->tgl_pinjam)->format('d M Y') }}</div>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:11px;color:#64748b">Tanggal Batas</div>
                        @php $batas = \Carbon\Carbon::parse($transaksi->tgl_batas) @endphp
                        <div class="td-bold" style="color: {{ $transaksi->status == 'dipinjam' && $batas->isPast() ? '#f87171' : '#cbd5e1' }}">
                            {{ $batas->format('d M Y') }}
                            @if($transaksi->status == 'dipinjam' && $batas->isPast())
                                <span style="font-size:11px">(Terlambat {{ $batas->diffInDays(now()) }} hari)</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Detail Buku --}}
        <div class="card-dark">
            <div class="card-head">
                <div class="card-title">
                    <i class="bi bi-journals me-2" style="color:#34d399"></i>Daftar Buku
                </div>
            </div>

            {{-- Form pengembalian hanya untuk admin & petugas --}}
            @if($transaksi->status == 'dipinjam' && auth()->user()->role !== 'anggota')
            <form action="{{ route('transaksi.kembali', $transaksi) }}" method="POST">
                @csrf
            @endif

                <div class="table-responsive">
                    <table class="table table-dark-custom mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Judul Buku</th>
                                <th>Status</th>
                                @if($transaksi->status == 'dipinjam' && auth()->user()->role !== 'anggota')
                                    <th>Kondisi Kembali</th>
                                    <th>
                                        <input type="checkbox" id="checkAll"> Pilih
                                    </th>
                                @else
                                    <th>Tgl Kembali</th>
                                    <th>Denda</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaksi->detailTransaksi as $d)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <div class="td-bold">{{ $d->buku->judul }}</div>
                                    <div style="font-size:11px;color:#64748b">{{ $d->buku->pengarang }}</div>
                                </td>
                                <td>
                                    @if($d->status_buku == 'dipinjam')
                                        <span class="badge-dipinjam">Dipinjam</span>
                                    @elseif($d->status_buku == 'kembali')
                                        <span class="badge-tersedia">Kembali</span>
                                    @elseif($d->status_buku == 'rusak')
                                        <span class="badge-rusak">Rusak</span>
                                    @else
                                        <span class="badge-hilang">Hilang</span>
                                    @endif
                                </td>

                                @if($transaksi->status == 'dipinjam' && auth()->user()->role !== 'anggota')
                                    {{-- Admin & Petugas: bisa proses pengembalian --}}
                                    @if($d->status_buku == 'dipinjam')
                                    <td>
                                        <select name="status_buku[{{ $d->id }}]" class="form-select form-select-sm">
                                            <option value="kembali">Kembali</option>
                                            <option value="rusak">Rusak</option>
                                            <option value="hilang">Hilang</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="checkbox" name="detail_ids[]" value="{{ $d->id }}" class="check-item">
                                    </td>
                                    @else
                                    <td colspan="2" style="color:#475569;font-size:12px;">Sudah dikembalikan</td>
                                    @endif
                                @else
                                    {{-- Anggota: hanya lihat info --}}
                                    <td>{{ $d->tgl_kembali ? \Carbon\Carbon::parse($d->tgl_kembali)->format('d M Y') : '-' }}</td>
                                    <td>{{ $d->total_denda ? 'Rp ' . number_format($d->total_denda, 0, ',', '.') : '-' }}</td>
                                @endif
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($transaksi->status == 'dipinjam' && auth()->user()->role !== 'anggota')
                <div class="p-3 d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary btn-sm"
                        onclick="return confirm('Proses pengembalian buku yang dipilih?')">
                        <i class="bi bi-check-lg me-1"></i> Proses Pengembalian
                    </button>
                </div>
            </form>
            @endif
        </div>

    </div>
</div>

{{-- Struk Print --}}
<div id="struk" style="display:none">
    <style>
        @media print {
            body * { visibility: hidden; }
            #struk, #struk * { visibility: visible; }
            #struk {
                display: block !important;
                position: fixed;
                top: 0; left: 0;
                width: 80mm;
                font-family: 'Courier New', monospace;
                font-size: 11px;
                color: #000;
                padding: 8px;
            }
        }
    </style>
    <div style="text-align:center;margin-bottom:8px;">
        <div style="font-size:14px;font-weight:bold;">PERPUS DIGITAL</div>
        <div>Library System</div>
        <div>================================</div>
    </div>
    <div style="margin-bottom:6px;">
        <div>Kode  : {{ $transaksi->transaksi_code }}</div>
        <div>Tgl   : {{ \Carbon\Carbon::parse($transaksi->tgl_pinjam)->format('d/m/Y') }}</div>
        <div>Batas : {{ \Carbon\Carbon::parse($transaksi->tgl_batas)->format('d/m/Y') }}</div>
    </div>
    <div>================================</div>
    <div style="margin-bottom:4px;">
        <div>Anggota : {{ $transaksi->anggota->name }}</div>
        <div>Petugas : {{ $transaksi->petugas->name }}</div>
    </div>
    <div>================================</div>
    <div style="margin-bottom:4px;">
        <div style="font-weight:bold;">Buku Dipinjam:</div>
        @foreach($transaksi->detailTransaksi as $i => $d)
        <div>{{ $i+1 }}. {{ $d->buku->judul }}</div>
        <div style="padding-left:12px;">{{ $d->buku->pengarang }}</div>
        @endforeach
    </div>
    <div>================================</div>
    @php
        $totalDenda = $transaksi->detailTransaksi->sum('total_denda');
        $terlambat  = \Carbon\Carbon::parse($transaksi->tgl_batas)->isPast() && $transaksi->status == 'dipinjam';
        $hariLambat = $terlambat ? \Carbon\Carbon::parse($transaksi->tgl_batas)->diffInDays(now()) : 0;
    @endphp
    @if($totalDenda > 0)
        <div>Denda : Rp {{ number_format($totalDenda, 0, ',', '.') }}</div>
    @elseif($terlambat)
        <div>Terlambat : {{ $hariLambat }} hari</div>
        <div>Est. Denda : Rp {{ number_format($hariLambat * $transaksi->kebijakan->denda, 0, ',', '.') }}</div>
    @else
        <div>Denda : -</div>
    @endif
    <div>================================</div>
    <div style="text-align:center;margin-top:6px;">
        <div>Terima kasih!</div>
        <div>Kembalikan tepat waktu</div>
        <div style="font-size:10px;margin-top:4px;">Dicetak: {{ now()->format('d/m/Y H:i') }}</div>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('checkAll')?.addEventListener('change', function() {
        document.querySelectorAll('.check-item').forEach(cb => cb.checked = this.checked);
    });
    function printStruk() {
        window.print();
    }
</script>
@endpush
@endsection