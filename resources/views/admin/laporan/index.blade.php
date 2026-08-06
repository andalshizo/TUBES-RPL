@extends('layouts.admin')

@section('title', 'Laporan Penjualan')
@section('page_title', 'Laporan Penjualan')

@section('content')
<div style="margin-bottom:24px;">
    <div style="font-size:24px; font-weight:600;">Laporan Penjualan</div>
    <div style="color:var(--text-muted); font-size:14px;">Ringkasan dan tren penjualan toko.</div>
</div>

<form method="GET" action="{{ route('admin.laporan.index') }}"
      style="display:flex; gap:10px; align-items:end; margin-bottom:24px;">
    <div class="field" style="margin-bottom:0;">
        <label>Dari Tanggal</label>
        <input type="date" name="mulai" value="{{ $mulai }}">
    </div>
    <div class="field" style="margin-bottom:0;">
        <label>Sampai Tanggal</label>
        <input type="date" name="selesai" value="{{ $selesai }}">
    </div>
    <button type="submit" class="btn-primary">Terapkan</button>
</form>

<div style="display:grid; grid-template-columns: repeat(3, 1fr); gap:16px; margin-bottom:24px;">
    <div class="card" style="padding:20px;">
        <div style="font-size:12px; color:var(--text-muted); margin-bottom:6px;">Total Penjualan</div>
        <div style="font-size:22px; font-weight:700; color:var(--maroon);">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</div>
    </div>
    <div class="card" style="padding:20px;">
        <div style="font-size:12px; color:var(--text-muted); margin-bottom:6px;">Jumlah Transaksi</div>
        <div style="font-size:22px; font-weight:700; color:var(--maroon);">{{ $jumlahTransaksi }}</div>
    </div>
    <div class="card" style="padding:20px;">
        <div style="font-size:12px; color:var(--text-muted); margin-bottom:6px;">Rata-rata / Transaksi</div>
        <div style="font-size:22px; font-weight:700; color:var(--maroon);">Rp {{ number_format($rataRata, 0, ',', '.') }}</div>
    </div>
</div>

<div class="card" style="padding:24px; margin-bottom:24px;">
    <div style="font-size:16px; font-weight:600; margin-bottom:16px;">Tren Penjualan Harian</div>
    @if ($penjualanHarian->isEmpty())
        <p style="color:var(--text-muted); font-size:14px;">Tidak ada data penjualan pada rentang ini.</p>
    @else
        @php $maxTotal = $penjualanHarian->max('total') ?: 1; @endphp
        <div style="display:flex; align-items:end; gap:6px; height:160px; padding-top:10px;">
            @foreach ($penjualanHarian as $h)
                <div style="flex:1; display:flex; flex-direction:column; align-items:center; justify-content:flex-end; height:100%;">
                    <div title="Rp {{ number_format($h->total, 0, ',', '.') }}"
                         style="width:100%; background:var(--maroon); border-radius:4px 4px 0 0; height:{{ max(4, ($h->total / $maxTotal) * 130) }}px;">
                    </div>
                    <div style="font-size:10px; color:var(--text-muted); margin-top:6px; writing-mode:vertical-rl; text-orientation:mixed;">
                        {{ \Carbon\Carbon::parse($h->tanggal)->format('d/m') }}
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<div class="card" style="padding:0; overflow:hidden;">
    <div style="padding:20px 20px 0; font-size:16px; font-weight:600;">5 Parfum Terlaris</div>
    <table style="margin-top:12px;">
        <thead>
            <tr>
                <th>Parfum</th>
                <th>Terjual (unit)</th>
                <th>Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($produkTerlaris as $p)
                <tr>
                    <td>{{ $p->nama_parfum }}</td>
                    <td>{{ $p->total_terjual }}</td>
                    <td>Rp {{ number_format($p->total_pendapatan, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="3" style="text-align:center; color:var(--text-muted); padding:32px;">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
