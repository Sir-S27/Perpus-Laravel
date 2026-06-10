<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with('kategori');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('pengarang', 'like', '%' . $request->search . '%')
                  ->orWhere('id_buku', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('kategori')) {
            $query->where('jenis_koleksi', $request->kategori);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bukus     = $query->latest()->paginate(12)->withQueryString();
        $kategoris = Kategori::all();

        return view('page.buku.index', compact('bukus', 'kategoris'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        $lastBook  = Book::latest()->first();
        $newId     = 'BK' . str_pad(
                        ($lastBook ? (int) substr($lastBook->id_buku, 2) + 1 : 1),
                        4, '0', STR_PAD_LEFT
                     );
        return view('page.buku.create', compact('kategoris', 'newId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_buku'       => 'required|string|unique:books,id_buku',
            'judul'         => 'required|string|max:255',
            'jenis_koleksi' => 'nullable|exists:kategoris,id',
            'pengarang'     => 'required|string|max:150',
            'penerbit'      => 'required|string|max:150',
            'tahun'         => 'required|digits:4|integer',
            'cetakan'       => 'nullable|integer|min:1',
            'edisi'         => 'nullable|integer|min:1',
            'media'         => 'nullable|string',
            'status'        => 'required|in:tersedia,dipinjam,rusak,hilang',
            'cover'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except('cover');

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        Book::create($data);

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil ditambahkan!');
    }

    public function show(Book $buku)
    {
        $buku->load('kategori');
        return view('page.buku.show', compact('buku'));
    }

    public function edit(Book $buku)
    {
        $kategoris = Kategori::all();
        return view('page.buku.edit', compact('buku', 'kategoris'));
    }

    public function update(Request $request, Book $buku)
    {
        $request->validate([
            'id_buku'       => 'required|string|unique:books,id_buku,' . $buku->id,
            'judul'         => 'required|string|max:255',
            'jenis_koleksi' => 'nullable|exists:kategoris,id',
            'pengarang'     => 'required|string|max:150',
            'penerbit'      => 'required|string|max:150',
            'tahun'         => 'required|digits:4|integer',
            'cetakan'       => 'nullable|integer|min:1',
            'edisi'         => 'nullable|integer|min:1',
            'media'         => 'nullable|string',
            'status'        => 'required|in:tersedia,dipinjam,rusak,hilang',
            'cover'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except('cover');

        if ($request->hasFile('cover')) {
            if ($buku->cover) {
                Storage::disk('public')->delete($buku->cover);
            }
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $buku->update($data);

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil diperbarui!');
    }

    public function destroy(Book $buku)
    {
        if ($buku->cover) {
            Storage::disk('public')->delete($buku->cover);
        }
        $buku->delete();

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil dihapus!');
    }
}