<?php

namespace App\Http\Controllers;

use App\Models\Parfum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ParfumController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $parfum = Parfum::when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_parfum', 'like', '%' . $search . '%')
                      ->orWhere('kategori_aroma', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('nama_parfum')
            ->paginate(10)
            ->withQueryString();

        return view('admin.parfum.index', compact('parfum', 'search'));
    }

    public function create()
    {
        return view('admin.parfum.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_parfum' => ['required', 'string', 'max:100'],
            'kategori_aroma' => ['nullable', 'string', 'max:50'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok_parfum' => ['required', 'integer', 'min:0'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('parfum', 'public');
        }

        $data['id_admin'] = Auth::guard('admin')->id();

        Parfum::create($data);

        return redirect()->route('admin.parfum.index')
            ->with('status', '"' . $data['nama_parfum'] . '" berhasil ditambahkan.');
    }

    public function edit(Parfum $parfum)
    {
        return view('admin.parfum.edit', compact('parfum'));
    }

    public function update(Request $request, Parfum $parfum)
    {
        $data = $request->validate([
            'nama_parfum' => ['required', 'string', 'max:100'],
            'kategori_aroma' => ['nullable', 'string', 'max:50'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok_parfum' => ['required', 'integer', 'min:0'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_foto' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('foto')) {
            if ($parfum->foto) {
                Storage::disk('public')->delete($parfum->foto);
            }
            $data['foto'] = $request->file('foto')->store('parfum', 'public');
        } elseif ($request->boolean('hapus_foto')) {
            if ($parfum->foto) {
                Storage::disk('public')->delete($parfum->foto);
            }
            $data['foto'] = null;
        }

        unset($data['hapus_foto']);

        $parfum->update($data);

        return redirect()->route('admin.parfum.index')
            ->with('status', 'Parfum telah diperbarui.');
    }

    public function destroy(Parfum $parfum)
    {
        // Dicegah kalau parfum masih dipakai di transaksi (FK RESTRICT di database).
        $nama = $parfum->nama_parfum;

        try {
            $fotoLama = $parfum->foto;
            $parfum->delete();
            if ($fotoLama) {
                Storage::disk('public')->delete($fotoLama);
            }
            return redirect()->route('admin.parfum.index')
                ->with('status', 'Berhasil menghapus "' . $nama . '".');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('admin.parfum.index')
                ->with('error', 'Parfum tidak bisa dihapus karena masih memiliki riwayat transaksi.');
        }
    }
}