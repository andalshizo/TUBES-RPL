<?php

namespace App\Http\Controllers;

use App\Models\Botol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BotolController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $botol = Botol::when($search, function ($query, $search) {
                $query->where('ukuran_botol', 'like', '%' . $search . '%');
            })
            ->orderBy('ukuran_botol')
            ->paginate(10)
            ->withQueryString();

        return view('admin.botol.index', compact('botol', 'search'));
    }

    public function create()
    {
        return view('admin.botol.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ukuran_botol' => ['required', 'string', 'max:20'],
            'harga_botol' => ['required', 'numeric', 'min:0'],
            'stok_botol' => ['required', 'integer', 'min:0'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('botol', 'public');
        }

        $data['id_admin'] = Auth::guard('admin')->id();

        Botol::create($data);

        return redirect()->route('admin.botol.index')
            ->with('status', '"' . $data['ukuran_botol'] . '" berhasil ditambahkan.');
    }

    public function edit(Botol $botol)
    {
        return view('admin.botol.edit', compact('botol'));
    }

    public function update(Request $request, Botol $botol)
    {
        $data = $request->validate([
            'ukuran_botol' => ['required', 'string', 'max:20'],
            'harga_botol' => ['required', 'numeric', 'min:0'],
            'stok_botol' => ['required', 'integer', 'min:0'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_foto' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('foto')) {
            if ($botol->foto) {
                Storage::disk('public')->delete($botol->foto);
            }
            $data['foto'] = $request->file('foto')->store('botol', 'public');
        } elseif ($request->boolean('hapus_foto')) {
            if ($botol->foto) {
                Storage::disk('public')->delete($botol->foto);
            }
            $data['foto'] = null;
        }

        unset($data['hapus_foto']);

        $botol->update($data);

        return redirect()->route('admin.botol.index')
            ->with('status', 'Botol telah diperbarui.');
    }

    public function destroy(Botol $botol)
    {
        $nama = $botol->ukuran_botol;

        try {
            $fotoLama = $botol->foto;
            $botol->delete();
            if ($fotoLama) {
                Storage::disk('public')->delete($fotoLama);
            }
            return redirect()->route('admin.botol.index')
                ->with('status', 'Berhasil menghapus "' . $nama . '".');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('admin.botol.index')
                ->with('error', 'Botol tidak bisa dihapus karena masih memiliki riwayat transaksi.');
        }
    }
}