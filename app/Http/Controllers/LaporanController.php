<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->bulan ?? now()->month;
        $tahun = $request->tahun ?? now()->year;

        $totalTransaksi  = Transaksi::whereMonth('tgl_pinjam', $bulan)
                            ->whereYear('tgl_pinjam', $tahun)->count();
        $totalDipinjam   = Transaksi::where('status', 'dipinjam')->count();
        $totalSelesai    = Transaksi::where('status', 'selesai')
                            ->whereMonth('tgl_pinjam', $bulan)
                            ->whereYear('tgl_pinjam', $tahun)->count();
        $totalDenda      = DetailTransaksi::whereHas('transaksi', function ($q) use ($bulan, $tahun) {
                            $q->whereMonth('tgl_pinjam', $bulan)->whereYear('tgl_pinjam', $tahun);
                           })->sum('total_denda');

        $transaksi = Transaksi::with(['anggota', 'detailTransaksi.buku'])
                        ->whereMonth('tgl_pinjam', $bulan)
                        ->whereYear('tgl_pinjam', $tahun)
                        ->latest()->get();

        $bukuTerpopuler = Book::withCount('detailTransaksi')
                            ->orderByDesc('detail_transaksi_count')
                            ->take(5)->get();

        $tahunList = range(now()->year, now()->year - 4);

        return view('page.laporan.index', compact(
            'totalTransaksi',
            'totalDipinjam',
            'totalSelesai',
            'totalDenda',
            'transaksi',
            'bukuTerpopuler',
            'bulan',
            'tahun',
            'tahunList'
        ));
    }
}