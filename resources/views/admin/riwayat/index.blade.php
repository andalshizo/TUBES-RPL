@extends('layouts.admin')

@section('title', 'Riwayat Transaksi')
@section('page_title', 'Riwayat Transaksi')
@section('search_placeholder', 'Cari ID, kasir, atau pelanggan...')

@section('content')
<div style="margin-bottom:24px;">
    <div style="font-size:24px; font-weight:600;">Riwayat Transaksi</div>
    <div style="color:var(--text-muted); font-size:14px;">
        @if ($search)
            Menampilkan hasil pencarian untuk "<strong>{{ $search }}</strong>" ({{ $riwayat->total() }} ditemukan).
        @else
            Semua transaksi yang diproses kasir.
        @endif
    </div>
</div>

<form method="GET" action="{{ route('admin.riwayat.index') }}"
      style="display:flex; gap:10px; align-items:end; margin-bottom:20px; flex-wrap:wrap;">
    <input type="hidden" name="search" value="{{ $search }}">
    <div class="field" style="margin-bottom:0;">
        <label>Dari Tanggal</label>
        <input type="date" name="mulai" value="{{ $mulai }}">
    </div>
    <div class="field" style="margin-bottom:0;">
        <label>Sampai Tanggal</label>
        <input type="date" name="selesai" value="{{ $selesai }}">
    </div>
    <div class="field" style="margin-bottom:0;">
        <label>Status</label>
        <select name="status">
            <option value="">Semua</option>
            <option value="selesai" @selected($status === 'selesai')>Selesai</option>
            <option value="diproses" @selected($status === 'diproses')>Diproses</option>
            <option value="dibatalkan" @selected($status === 'dibatalkan')>Dibatalkan</option>
        </select>
    </div>
    <button type="submit" class="btn-primary">Filter</button>
    @if ($mulai || $selesai || $status || $search)
        <a href="{{ route('admin.riwayat.index') }}" style="color:var(--text-muted); font-size:14px;">Reset</a>
    @endif
    <a href="{{ route('admin.laporan.index') }}" style="margin-left:auto; color:var(--maroon); font-weight:600; font-size:14px;">Lihat Laporan Penjualan &rarr;</a>
</form>

<div class="card" style="padding:0; overflow:hidden;">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Kasir</th>
                <th>Pelanggan</th>
                <th>Total</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($riwayat as $t)
                <tr>
                    <td style="font-weight:700; color:var(--maroon);">#{{ $t->id_transaksi }}</td>
                    <td>{{ \Carbon\Carbon::parse($t->tanggal_transaksi)->format('d M Y H:i') }}</td>
                    <td>{{ $t->kasir->nama_kasir }}</td>
                    <td>{{ $t->pelanggan->nama_pelanggan ?? 'Walk-in' }}</td>
                    <td>Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                    <td style="text-transform:capitalize;">{{ $t->status_transaksi }}</td>
                    <td><a href="{{ route('admin.riwayat.show', $t) }}" style="color:var(--maroon); font-weight:600;">Detail</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center; color:var(--text-muted); padding:32px;">
                        @if ($search || $mulai || $selesai || $status)
                            Tidak ada transaksi yang cocok dengan filter/pencarian ini.
                            <div style="margin-top:8px;">
                                <a href="{{ route('admin.riwayat.index') }}" style="color:var(--maroon); font-weight:600;">Reset pencarian & filter</a>
                            </div>
                        @else
                            Belum ada transaksi.
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:16px;">{{ $riwayat->links() }}</div>
@endsection