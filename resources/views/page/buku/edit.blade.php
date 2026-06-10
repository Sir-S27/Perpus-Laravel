@extends('layouts.app')
@section('title', 'Edit Buku')
@section('page-title', 'Edit Buku')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-dark">
            <div class="card-head">
                <div class="card-title"><i class="bi bi-pencil-square me-2"></i>Form Edit Buku</div>
            </div>
            <div class="p-4">
                <form action="{{ route('buku.update', $buku) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Kode Buku <span class="text-danger">*</span></label>
                            <input type="text" name="id_buku"
                                   class="form-control @error('id_buku') is-invalid @enderror"
                                   value="{{ old('id_buku', $buku->id_buku) }}">
                            @error('id_buku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Judul Buku <span class="text-danger">*</span></label>
                            <input type="text" name="judul"
                                   class="form-control @error('judul') is-invalid @enderror"
                                   value="{{ old('judul', $buku->judul) }}">
                            @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Pengarang <span class="text-danger">*</span></label>
                            <input type="text" name="pengarang"
                                   class="form-control @error('pengarang') is-invalid @enderror"
                                   value="{{ old('pengarang', $buku->pengarang) }}">
                            @error('pengarang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Penerbit <span class="text-danger">*</span></label>
                            <input type="text" name="penerbit"
                                   class="form-control @error('penerbit') is-invalid @enderror"
                                   value="{{ old('penerbit', $buku->penerbit) }}">
                            @error('penerbit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tahun <span class="text-danger">*</span></label>
                            <input type="number" name="tahun"
                                   class="form-control @error('tahun') is-invalid @enderror"
                                   value="{{ old('tahun', $buku->tahun) }}" min="1900" max="{{ date('Y') }}">
                            @error('tahun')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Cetakan</label>
                            <input type="number" name="cetakan" class="form-control"
                                   value="{{ old('cetakan', $buku->cetakan) }}" min="1">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Edisi</label>
                            <input type="number" name="edisi" class="form-control"
                                   value="{{ old('edisi', $buku->edisi) }}" min="1">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kategori</label>
                            <select name="jenis_koleksi" class="form-select">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategoris as $k)
                                    <option value="{{ $k->id }}"
                                        {{ old('jenis_koleksi', $buku->jenis_koleksi) == $k->id ? 'selected' : '' }}>
                                        {{ $k->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror">
                                <option value="tersedia" {{ old('status', $buku->status) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                <option value="dipinjam" {{ old('status', $buku->status) == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                                <option value="rusak"    {{ old('status', $buku->status) == 'rusak'    ? 'selected' : '' }}>Rusak</option>
                                <option value="hilang"   {{ old('status', $buku->status) == 'hilang'   ? 'selected' : '' }}>Hilang</option>
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Media</label>
                            <input type="text" name="media" class="form-control"
                                   value="{{ old('media', $buku->media) }}">
                        </div>

                        {{-- Cover --}}
                        <div class="col-md-6">
                            <label class="form-label">Cover Buku</label>
                            @if($buku->cover)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $buku->cover) }}"
                                         id="previewImg"
                                         style="width:120px;height:160px;object-fit:cover;border-radius:8px;border:1px solid #334155;">
                                    <div style="font-size:10.5px;color:#475569;margin-top:4px;">Cover saat ini</div>
                                </div>
                            @else
                                <div id="coverPreview" style="display:none;margin-bottom:8px;">
                                    <img id="previewImg" src=""
                                         style="width:120px;height:160px;object-fit:cover;border-radius:8px;border:1px solid #334155;">
                                </div>
                            @endif
                            <input type="file" name="cover"
                                   class="form-control @error('cover') is-invalid @enderror"
                                   accept="image/*" onchange="previewCover(event)">
                            <small style="color:#475569;font-size:10.5px;">Kosongkan jika tidak ingin mengubah cover</small>
                            @error('cover')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Perbarui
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
function previewCover(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = e => {
            const img = document.getElementById('previewImg');
            if (img) {
                img.src = e.target.result;
                const preview = document.getElementById('coverPreview');
                if (preview) preview.style.display = 'block';
            }
        };
        reader.readAsDataURL(file);
    }
}
</script>
@endpush