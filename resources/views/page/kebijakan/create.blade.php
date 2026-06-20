@extends('layouts.app')
@section('title', isset($kebijakan) ? 'Edit Kebijakan' : 'Tambah Kebijakan')
@section('page-title', isset($kebijakan) ? 'Edit Kebijakan' : 'Tambah Kebijakan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card-dark">
            <div class="card-head">
                <div class="card-title">
                    <i class="bi bi-gear-fill me-2"></i>
                    {{ isset($kebijakan) ? 'Form Edit Kebijakan' : 'Form Tambah Kebijakan' }}
                </div>
            </div>
            <div class="p-4">
                <form action="{{ isset($kebijakan) ? route('kebijakan.update', $kebijakan) : route('kebijakan.store') }}"
                      method="POST">
                    @csrf
                    @if(isset($kebijakan)) @method('PUT') @endif

                    <div class="mb-3">
                        <label class="form-label">Maksimal Waktu Peminjaman (hari) <span class="text-danger">*</span></label>
                        <input type="number" name="max_waktu_peminjaman"
                               class="form-control @error('max_waktu_peminjaman') is-invalid @enderror"
                               value="{{ old('max_waktu_peminjaman', $kebijakan->max_waktu_peminjaman ?? '') }}"
                               min="1" placeholder="Contoh: 7">
                        @error('max_waktu_peminjaman')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Maksimal Jumlah Buku <span class="text-danger">*</span></label>
                        <input type="number" name="max_jml_buku"
                               class="form-control @error('max_jml_buku') is-invalid @enderror"
                               value="{{ old('max_jml_buku', $kebijakan->max_jml_buku ?? '') }}"
                               min="1" placeholder="Contoh: 3">
                        @error('max_jml_buku')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Denda Per Hari (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="denda"
                               class="form-control @error('denda') is-invalid @enderror"
                               value="{{ old('denda', $kebijakan->denda ?? '') }}"
                               min="0" placeholder="Contoh: 1000">
                        @error('denda')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>
                            {{ isset($kebijakan) ? 'Perbarui' : 'Simpan' }}
                        </button>
                        <a href="{{ route('kebijakan.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection