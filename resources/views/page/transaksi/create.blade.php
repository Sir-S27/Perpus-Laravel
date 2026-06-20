@extends('layouts.app')
@section('title', 'Tambah Transaksi')
@section('page-title', 'Tambah Transaksi')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-dark">
            <div class="card-head">
                <div>
                    <div class="card-title"><i class="bi bi-arrow-left-right me-2" style="color:#fbbf24"></i>Form Transaksi Peminjaman</div>
                    <div class="card-sub">Isi data peminjaman buku</div>
                </div>
            </div>
            <div class="p-4">
                <form action="{{ route('transaksi.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Anggota</label>
                        <select name="id_anggota" class="form-select @error('id_anggota') is-invalid @enderror">
                            <option value="">-- Pilih Anggota --</option>
                            @foreach($anggotas as $a)
                                <option value="{{ $a->id }}" {{ old('id_anggota') == $a->id ? 'selected' : '' }}>
                                    {{ $a->name }} - {{ $a->email }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_anggota') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Pilih Buku
                            <small class="text-muted">(maksimal {{ $kebijakan->max_jml_buku }} buku)</small>
                        </label>

                        {{-- Search Buku --}}
                        <input type="text" id="searchBuku" class="form-control form-control-sm mb-2"
                               placeholder="Cari judul buku...">

                        <div style="background:#0f172a;border:1px solid #334155;border-radius:8px;padding:12px;max-height:300px;overflow-y:auto;">
                            @foreach($bukus as $b)
                            <div class="form-check mb-2 buku-item"
                                 data-judul="{{ strtolower($b->judul) }}">
                                <input class="form-check-input" type="checkbox"
                                       name="buku_ids[]" value="{{ $b->id }}"
                                       id="buku_{{ $b->id }}"
                                       {{ in_array($b->id, old('buku_ids', [])) ? 'checked' : '' }}>
                                <label class="form-check-label" for="buku_{{ $b->id }}"
                                       style="color:#94a3b8;font-size:13px;">
                                    {{ $b->judul }}
                                    <span style="color:#475569;font-size:11px;">— {{ $b->pengarang }}</span>
                                </label>
                            </div>
                            @endforeach
                            @if($bukus->isEmpty())
                                <div style="color:#475569;font-size:13px;text-align:center;padding:20px 0">
                                    Tidak ada buku tersedia
                                </div>
                            @endif
                        </div>
                        @error('buku_ids') <div class="text-danger" style="font-size:12px;margin-top:4px">{{ $message }}</div> @enderror
                    </div>

                    <div class="card-dark p-3 mb-4" style="background:#0f172a">
                        <div style="font-size:11px;color:#475569;margin-bottom:8px">Info Kebijakan</div>
                        <div class="d-flex gap-4">
                            <div>
                                <div style="font-size:10px;color:#64748b">Maks. Waktu</div>
                                <div style="color:#60a5fa;font-weight:500">{{ $kebijakan->max_waktu_peminjaman }} hari</div>
                            </div>
                            <div>
                                <div style="font-size:10px;color:#64748b">Maks. Buku</div>
                                <div style="color:#818cf8;font-weight:500">{{ $kebijakan->max_jml_buku }} buku</div>
                            </div>
                            <div>
                                <div style="font-size:10px;color:#64748b">Denda/Hari</div>
                                <div style="color:#fbbf24;font-weight:500">Rp {{ number_format($kebijakan->denda, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i> Simpan Transaksi
                        </button>
                        <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Search buku realtime
    document.getElementById('searchBuku').addEventListener('input', function() {
        const keyword = this.value.toLowerCase();
        document.querySelectorAll('.buku-item').forEach(item => {
            item.style.display = item.dataset.judul.includes(keyword) ? 'block' : 'none';
        });
    });
</script>
@endpush
@endsection