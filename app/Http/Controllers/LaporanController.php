<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $mulai = $request->query('mulai', now()->startOfMonth()->toDateString());
        $selesai = $request->query('selesai', now()->toDateString());

        $baseQuery = Transaksi::whereDate('tanggal_transaksi', '>=', $mulai)
            ->whereDate('tanggal_transaksi', '<=', $selesai)
            ->where('status_transaksi', 'selesai');

        $totalPenjualan = (clone $baseQuery)->sum('total_harga');
        $jumlahTransaksi = (clone $baseQuery)->count();
        $rataRata = $jumlahTransaksi > 0 ? $totalPenjualan / $jumlahTransaksi : 0;

        $penjualanHarian = (clone $baseQuery)
            ->selectRaw('DATE(tanggal_transaksi) as tanggal, SUM(total_harga) as total')
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        $produkTerlaris = DetailTransaksi::query()
            ->join('transaksi', 'transaksi.id_transaksi', '=', 'detail_transaksi.id_transaksi')
            ->join('parfum', 'parfum.id_parfum', '=', 'detail_transaksi.id_parfum')
            ->whereDate('transaksi.tanggal_transaksi', '>=', $mulai)
            ->whereDate('transaksi.tanggal_transaksi', '<=', $selesai)
            ->where('transaksi.status_transaksi', 'selesai')
            ->selectRaw('parfum.nama_parfum, SUM(detail_transaksi.jumlah) as total_terjual, SUM(detail_transaksi.subtotal) as total_pendapatan')
            ->groupBy('parfum.id_parfum', 'parfum.nama_parfum')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        return view('admin.laporan.index', compact(
            'mulai', 'selesai', 'totalPenjualan', 'jumlahTransaksi', 'rataRata', 'penjualanHarian', 'produkTerlaris'
        ));
    }
}
