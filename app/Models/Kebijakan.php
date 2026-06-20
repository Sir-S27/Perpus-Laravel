<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kebijakan extends Model
{
    use HasFactory;

    protected $table = 'kebijakan';

    protected $fillable = [
        'max_waktu_peminjaman',
        'max_jml_buku',
        'denda',
    ];

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'id_kebijakan');
    }
}