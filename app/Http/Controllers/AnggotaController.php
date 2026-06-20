<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\DetailUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('detailUser')->where('role', 'anggota');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->whereHas('detailUser', function ($q) use ($request) {
                $q->where('status', $request->status);
            });
        }

        $anggotas = $query->latest()->paginate(10)->withQueryString();
        return view('page.anggota.index', compact('anggotas'));
    }

    public function create()
    {
        return view('page.anggota.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:100',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|min:8|confirmed',
            'tempat_lahir'  => 'nullable|string',
            'tgl_lahir'     => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'alamat'        => 'nullable|string',
            'jenis_anggota' => 'nullable|string',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'anggota',
        ]);

        $foto = null;
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('photos', 'public');
        }

        DetailUser::create([
            'user_id'       => $user->id,
            'tempat_lahir'  => $request->tempat_lahir,
            'tgl_lahir'     => $request->tgl_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat'        => $request->alamat,
            'jenis_anggota' => $request->jenis_anggota,
            'status'        => 'aktif',
            'jml_pinjam'    => 0,
            'foto'          => $foto,
        ]);

        return redirect()->route('anggota.index')
            ->with('success', 'Anggota berhasil ditambahkan!');
    }

    public function show(User $anggota)
    {
        $anggota->load('detailUser', 'transaksiAsAnggota.detailTransaksi.buku');
        return view('page.anggota.show', compact('anggota'));
    }

    public function edit(User $anggota)
    {
        $anggota->load('detailUser');
        return view('page.anggota.edit', compact('anggota'));
    }

    public function update(Request $request, User $anggota)
    {
        $request->validate([
            'name'          => 'required|string|max:100',
            'email'         => 'required|email|unique:users,email,' . $anggota->id,
            'tempat_lahir'  => 'nullable|string',
            'tgl_lahir'     => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'alamat'        => 'nullable|string',
            'jenis_anggota' => 'nullable|string',
            'status'        => 'required|in:aktif,nonaktif',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $anggota->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        $detail = $anggota->detailUser ?? new DetailUser(['user_id' => $anggota->id]);

        if ($request->hasFile('foto')) {
            if ($detail->foto) Storage::disk('public')->delete($detail->foto);
            $detail->foto = $request->file('foto')->store('photos', 'public');
        }

        $detail->fill([
            'tempat_lahir'  => $request->tempat_lahir,
            'tgl_lahir'     => $request->tgl_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat'        => $request->alamat,
            'jenis_anggota' => $request->jenis_anggota,
            'status'        => $request->status,
        ])->save();

        return redirect()->route('anggota.index')
            ->with('success', 'Data anggota berhasil diperbarui!');
    }

    public function destroy(User $anggota)
    {
        if ($anggota->detailUser?->foto) {
            Storage::disk('public')->delete($anggota->detailUser->foto);
        }
        $anggota->delete();
        return redirect()->route('anggota.index')
            ->with('success', 'Anggota berhasil dihapus!');
    }
}