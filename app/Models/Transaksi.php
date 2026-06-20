<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';

    protected $fillable = [
        'transaksi_code',
        'id_anggota',
        'id_petugas',
        'tgl_pinjam',
        'tgl_batas',
        'id_kebijakan',
        'status',
    ];

    public function anggota()
    {
        return $this->belongsTo(User::class, 'id_anggota');
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'id_petugas');
    }

    public function kebijakan()
    {
        return $this->belongsTo(Kebijakan::class, 'id_kebijakan');
    }

    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class, 'transaksi_code', 'transaksi_code');
    }

    public function hitungDenda()
    {
        $tglBatas = \Carbon\Carbon::parse($this->tgl_batas);
        if (now()->lessThanOrEqualTo($tglBatas)) {
            return 0;
        }
        $hariTerlambat = $tglBatas->diffInDays(now());
        return $hariTerlambat * $this->kebijakan->denda;
    }
}
