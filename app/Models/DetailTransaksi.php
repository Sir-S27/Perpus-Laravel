<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    use HasFactory;

    protected $table = 'detail_transaksi';

    protected $fillable = [
        'transaksi_code',
        'id_buku',
        'tgl_kembali',
        'total_denda',
        'status_buku',
    ];

    protected $casts = [
        'tgl_kembali' => 'date',
    ];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_code', 'transaksi_code');
    }

    public function buku()
    {
        return $this->belongsTo(Book::class, 'id_buku');
    }
}