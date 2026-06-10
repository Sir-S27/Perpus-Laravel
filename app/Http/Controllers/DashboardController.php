<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Kategori;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuku     = Book::count();
        $totalKategori = Kategori::count();
        $bukuTersedia  = Book::where('status', 'tersedia')->count();
        $bukuDipinjam  = Book::where('status', 'dipinjam')->count();
        $recentBuku    = Book::with('kategori')->latest()->take(8)->get();

        return view('dashboard', compact(
            'totalBuku',
            'totalKategori',
            'bukuTersedia',
            'bukuDipinjam',
            'recentBuku'
        ));
    }
}