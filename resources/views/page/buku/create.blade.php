@extends('layouts.app')
@section('title', 'Tambah Buku')
@section('page-title', 'Tambah Buku')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-dark">
            <div class="card-head">
                <div class="card-title"><i class="bi bi-plus-circle me-2"></i>Form Tambah Buku</div>
            </div>
            <div class="p-4">
                <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Kode Buku <span class="text-danger">*</span></label>
                            <input type="text" name="id_buku"
                                class="form-control @error('id_buku') is-invalid @enderror"
                                value="{{ old('id_buku', $newId) }}">
                            @error('id_buku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Judul Buku <span class="text-danger">*</span></label>
                            <input type="text" name="judul"
                                class="form-control @error('judul') is-invalid @enderror"
                                value="{{ old('judul') }}" placeholder="Judul buku...">
                            @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Pengarang <span class="text-danger">*</span></label>
                            <input type="text" name="pengarang"
                                class="form-control @error('pengarang') is-invalid @enderror"
                                value="{{ old('pengarang') }}" placeholder="Nama pengarang...">
                            @error('pengarang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Penerbit <span class="text-danger">*</span></label>
                            <input type="text" name="penerbit"
                                class="form-control @error('penerbit') is-invalid @enderror"
                                value="{{ old('penerbit') }}" placeholder="Nama penerbit...">
                            @error('penerbit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tahun <span class="text-danger">*</span></label>
                            <input type="number" name="tahun"
                                class="form-control @error('tahun') is-invalid @enderror"
                                value="{{ old('tahun', date('Y')) }}">
                            @error('tahun')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Cetakan</label>
                            <input type="number" name="cetakan" class="form-control"
                                value="{{ old('cetakan', 1) }}" min="1">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Edisi</label>
                            <input type="number" name="edisi" class="form-control"
                                value="{{ old('edisi', 1) }}" min="1">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kategori</label>
                            <select name="jenis_koleksi" class="form-select">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategoris as $k)
                                <option value="{{ $k->id }}"
                                    {{ old('jenis_koleksi') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kategori }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror">
                                <option value="tersedia" {{ old('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                <option value="dipinjam" {{ old('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                                <option value="rusak" {{ old('status') == 'rusak'    ? 'selected' : '' }}>Rusak</option>
                                <option value="hilang" {{ old('status') == 'hilang'   ? 'selected' : '' }}>Hilang</option>
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Media</label>
                            <input type="text" name="media" class="form-control"
                                value="{{ old('media') }}" placeholder="Contoh: Cetak, Digital...">
                        </div>

                        {{-- Cover URL --}}
                        <div class="col-md-6">
                            <label class="form-label">Cover Buku (URL)</label>
                            <input type="url" name="cover" id="coverUrl"
                                class="form-control @error('cover') is-invalid @enderror"
                                value="{{ old('cover') }}"
                                placeholder="https://example.com/cover.jpg"
                                oninput="previewCover(this.value)">
                            <small style="color:#475569;font-size:10.5px;">Paste link gambar cover buku</small>
                            @error('cover')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div id="coverPreview" class="mt-2" style="display:none;">
                                <img id="previewImg" src=""
                                    style="width:120px;height:160px;object-fit:cover;border-radius:8px;border:1px solid #334155;">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Simpan
                        </button>
                        <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewCover(url) {
    const preview = document.getElementById('coverPreview');
    const img = document.getElementById('previewImg');
    if (url) {
        img.src = url;
        preview.style.display = 'block';
        img.onerror = () => preview.style.display = 'none';
    } else {
        preview.style.display = 'none';
    }
}
</script>
@endpush