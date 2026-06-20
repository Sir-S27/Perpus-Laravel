<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\DetailTransaksi;

class Book extends Model
{
    use HasFactory;

    protected $table = 'books';

    protected $fillable = [
        'id_buku',
        'judul',
        'jenis_koleksi',
        'media',
        'pengarang',
        'penerbit',
        'tahun',
        'cetakan',
        'edisi',
        'status',
        'cover',
        'user_id',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'jenis_koleksi');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class, 'id_buku');
    }
}
