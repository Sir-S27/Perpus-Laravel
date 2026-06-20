<?php

namespace App\Http\Controllers;

use App\Models\Kebijakan;
use Illuminate\Http\Request;

class KebijakanController extends Controller
{
    public function index()
    {
        $kebijakan = Kebijakan::first();
        return view('page.kebijakan.index', compact('kebijakan'));
    }

    public function create()
    {
        if (Kebijakan::count() > 0) {
            return redirect()->route('kebijakan.index')
                ->with('error', 'Kebijakan sudah ada, silahkan edit!');
        }
        return view('page.kebijakan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'max_waktu_peminjaman' => 'required|integer|min:1',
            'max_jml_buku'         => 'required|integer|min:1',
            'denda'                => 'required|numeric|min:0',
        ]);

        Kebijakan::create($request->only('max_waktu_peminjaman', 'max_jml_buku', 'denda'));

        return redirect()->route('kebijakan.index')
            ->with('success', 'Kebijakan berhasil ditambahkan!');
    }

    public function edit(Kebijakan $kebijakan)
    {
        return view('page.kebijakan.edit', compact('kebijakan'));
    }

    public function update(Request $request, Kebijakan $kebijakan)
    {
        $request->validate([
            'max_waktu_peminjaman' => 'required|integer|min:1',
            'max_jml_buku'         => 'required|integer|min:1',
            'denda'                => 'required|numeric|min:0',
        ]);

        $kebijakan->update($request->only('max_waktu_peminjaman', 'max_jml_buku', 'denda'));

        return redirect()->route('kebijakan.index')
            ->with('success', 'Kebijakan berhasil diperbarui!');
    }
}