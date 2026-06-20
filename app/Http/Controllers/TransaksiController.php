<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\DetailTransaksi;
use App\Models\Kebijakan;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with(['anggota', 'petugas', 'detailTransaksi.buku']);

        if ($request->filled('search')) {
            $query->where('transaksi_code', 'like', '%' . $request->search . '%')
                  ->orWhereHas('anggota', fn($q) => $q->where('name', 'like', '%' . $request->search . '%'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $transaksi = $query->latest()->paginate(10)->withQueryString();
        return view('page.transaksi.index', compact('transaksi'));
    }

    public function create()
    {
        $kebijakan = Kebijakan::first();
        if (!$kebijakan) {
            return redirect()->route('kebijakan.index')
                ->with('error', 'Harap atur kebijakan peminjaman terlebih dahulu!');
        }
        $anggotas = User::where('role', 'anggota')
            ->whereHas('detailUser', fn($q) => $q->where('status', 'aktif'))
            ->get();
        $bukus = Book::where('status', 'tersedia')->get();
        return view('page.transaksi.create', compact('kebijakan', 'anggotas', 'bukus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_anggota' => 'required|exists:users,id',
            'buku_ids'   => 'required|array|min:1',
            'buku_ids.*' => 'exists:books,id',
        ]);

        $kebijakan = Kebijakan::first();

        // cek max buku
        if (count($request->buku_ids) > $kebijakan->max_jml_buku) {
            return back()->with('error', "Maksimal peminjaman {$kebijakan->max_jml_buku} buku!");
        }

        $kode = 'TRX-' . strtoupper(Str::random(8));
        $tglPinjam = now();
        $tglBatas  = now()->addDays($kebijakan->max_waktu_peminjaman);

        $transaksi = Transaksi::create([
            'transaksi_code' => $kode,
            'id_anggota'     => $request->id_anggota,
            'id_petugas'     => $request->user()->id,
            'tgl_pinjam'     => $tglPinjam,
            'tgl_batas'      => $tglBatas,
            'id_kebijakan'   => $kebijakan->id,
            'status'         => 'dipinjam',
        ]);

        foreach ($request->buku_ids as $bukuId) {
            DetailTransaksi::create([
                'transaksi_code' => $kode,
                'id_buku'        => $bukuId,
                'status_buku'    => 'dipinjam',
            ]);
            Book::find($bukuId)->update(['status' => 'dipinjam']);
        }

        // update jml_pinjam anggota
        $anggota = User::find($request->id_anggota);
        $anggota->detailUser->increment('jml_pinjam');

        return redirect()->route('transaksi.index')
            ->with('success', "Transaksi {$kode} berhasil dibuat!");
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load(['anggota.detailUser', 'petugas', 'kebijakan', 'detailTransaksi.buku']);
        return view('page.transaksi.show', compact('transaksi'));
    }

    public function kembali(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'detail_ids'   => 'required|array',
            'status_buku.*'=> 'required|in:kembali,rusak,hilang',
        ]);

        $transaksi->load(['detailTransaksi', 'kebijakan']);
        $denda = $transaksi->hitungDenda();
        $dendaPerBuku = count($request->detail_ids) > 0 ? $denda / count($request->detail_ids) : 0;

        foreach ($request->detail_ids as $detailId) {
            $detail = DetailTransaksi::find($detailId);
            if ($detail) {
                $statusBuku = $request->status_buku[$detailId] ?? 'kembali';
                $detail->update([
                    'tgl_kembali'  => now(),
                    'total_denda'  => $dendaPerBuku,
                    'status_buku'  => $statusBuku,
                ]);
                Book::find($detail->id_buku)->update([
                    'status' => $statusBuku === 'kembali' ? 'tersedia' : $statusBuku,
                ]);
            }
        }

        // cek apakah semua buku sudah dikembalikan
        $allReturned = $transaksi->detailTransaksi()
            ->where('status_buku', 'dipinjam')->count() === 0;

        if ($allReturned) {
            $transaksi->update(['status' => 'selesai']);
        }

        return redirect()->route('transaksi.show', $transaksi)
            ->with('success', 'Pengembalian berhasil dicatat!');
    }
}