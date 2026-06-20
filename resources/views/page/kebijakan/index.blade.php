@extends('layouts.app')
@section('title', 'Kebijakan')
@section('page-title', 'Kebijakan Peminjaman')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 style="color:#e2e8f0;font-weight:500;">Kebijakan Peminjaman</h5>
        <p style="color:#475569;font-size:12px;margin:0;">Atur aturan peminjaman buku</p>
    </div>
    @if(!$kebijakan && auth()->user()->role == 'admin')
        <a href="{{ route('kebijakan.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kebijakan
        </a>
    @endif
</div>

@if($kebijakan)
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card-dark">
            <div class="card-head">
                <div class="card-title"><i class="bi bi-gear-fill me-2"></i>Kebijakan Saat Ini</div>
                @if(auth()->user()->role == 'admin')
                    <a href="{{ route('kebijakan.edit', $kebijakan) }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-pencil-fill me-1"></i> Edit
                    </a>
                @endif
            </div>
            <div class="p-4">
                <div class="row g-3">
                    <div class="col-12">
                        <div style="background:#0f172a;border:1px solid #263548;border-radius:10px;padding:16px;">
                            <div style="font-size:11px;color:#475569;margin-bottom:4px;">Maksimal Waktu Peminjaman</div>
                            <div style="font-size:28px;font-weight:500;color:#60a5fa;">
                                {{ $kebijakan->max_waktu_peminjaman }}
                                <span style="font-size:14px;color:#475569;">hari</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div style="background:#0f172a;border:1px solid #263548;border-radius:10px;padding:16px;">
                            <div style="font-size:11px;color:#475569;margin-bottom:4px;">Maksimal Jumlah Buku</div>
                            <div style="font-size:28px;font-weight:500;color:#818cf8;">
                                {{ $kebijakan->max_jml_buku }}
                                <span style="font-size:14px;color:#475569;">buku</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div style="background:#0f172a;border:1px solid #263548;border-radius:10px;padding:16px;">
                            <div style="font-size:11px;color:#475569;margin-bottom:4px;">Denda Per Hari (Keterlambatan)</div>
                            <div style="font-size:28px;font-weight:500;color:#fbbf24;">
                                Rp {{ number_format($kebijakan->denda, 0, ',', '.') }}
                                <span style="font-size:14px;color:#475569;">/ hari</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@else
<div class="text-center py-5" style="color:#334155;">
    <i class="bi bi-gear fs-1 d-block mb-3"></i>
    <p>Belum ada kebijakan{{ auth()->user()->role == 'admin' ? ', silahkan tambahkan!' : '.' }}</p>
    @if(auth()->user()->role == 'admin')
        <a href="{{ route('kebijakan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Sekarang
        </a>
    @endif
</div>
@endif
@endsection