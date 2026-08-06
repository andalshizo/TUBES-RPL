<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $mulai = $request->query('mulai');
        $selesai = $request->query('selesai');
        $status = $request->query('status');
        $search = $request->query('search');

        $riwayat = Transaksi::with(['kasir', 'pelanggan'])
            ->when($mulai, fn ($q) => $q->whereDate('tanggal_transaksi', '>=', $mulai))
            ->when($selesai, fn ($q) => $q->whereDate('tanggal_transaksi', '<=', $selesai))
            ->when($status, fn ($q) => $q->where('status_transaksi', $status))
            ->when($search, function ($q, $search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('id_transaksi', 'like', '%' . $search . '%')
                        ->orWhereHas('kasir', function ($k) use ($search) {
                            $k->where('nama_kasir', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('pelanggan', function ($p) use ($search) {
                            $p->where('nama_pelanggan', 'like', '%' . $search . '%');
                        });
                });
            })
            ->orderByDesc('tanggal_transaksi')
            ->paginate(15)
            ->withQueryString();

        return view('admin.riwayat.index', compact('riwayat', 'mulai', 'selesai', 'status', 'search'));
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load(['detailTransaksi.parfum', 'detailTransaksi.botol', 'kasir', 'pelanggan', 'struk']);

        return view('admin.riwayat.show', compact('transaksi'));
    }
}