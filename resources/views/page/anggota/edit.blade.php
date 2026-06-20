@extends('layouts.app')

@section('title', 'Edit Anggota')
@section('page-title', 'Edit Anggota')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card-dark">
            <div class="card-head">
                <div>
                    <div class="card-title"><i class="bi bi-pencil-square me-2" style="color:#fb923c"></i>Edit Anggota</div>
                    <div class="card-sub">Perbarui data anggota</div>
                </div>
            </div>
            <div class="p-4">
                <form action="{{ route('anggota.update', $anggota) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $anggota->name) }}">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $anggota->email) }}">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" class="form-control"
                                   value="{{ old('tempat_lahir', $anggota->detailUser->tempat_lahir ?? '') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" name="tgl_lahir" class="form-control"
                                   value="{{ old('tgl_lahir', $anggota->detailUser->tgl_lahir ?? '') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select">
                                <option value="">-- Pilih --</option>
                                <option value="L" {{ old('jenis_kelamin', $anggota->detailUser->jenis_kelamin ?? '') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin', $anggota->detailUser->jenis_kelamin ?? '') == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jenis Anggota</label>
                            <select name="jenis_anggota" class="form-select">
                                <option value="">-- Pilih --</option>
                                <option value="Pelajar" {{ old('jenis_anggota', $anggota->detailUser->jenis_anggota ?? '') == 'Pelajar' ? 'selected' : '' }}>Pelajar</option>
                                <option value="Mahasiswa" {{ old('jenis_anggota', $anggota->detailUser->jenis_anggota ?? '') == 'Mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                                <option value="Umum" {{ old('jenis_anggota', $anggota->detailUser->jenis_anggota ?? '') == 'Umum' ? 'selected' : '' }}>Umum</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="aktif" {{ old('status', $anggota->detailUser->status ?? 'aktif') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="nonaktif" {{ old('status', $anggota->detailUser->status ?? '') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $anggota->detailUser->alamat ?? '') }}</textarea>
                        </div>
                        <div class="col-12 mb-4">
                            <label class="form-label">Foto</label>
                            @if($anggota->detailUser?->foto)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $anggota->detailUser->foto) }}"
                                         style="width:60px;height:60px;border-radius:50%;object-fit:cover;border:2px solid #1d4ed8;">
                                </div>
                            @endif
                            <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror">
                            @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('anggota.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection