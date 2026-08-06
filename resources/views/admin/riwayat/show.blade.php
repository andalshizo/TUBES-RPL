@extends('layouts.admin')

@section('title', 'Detail Transaksi')
@section('page_title', 'Detail Transaksi')

@section('content')
<div class="card" style="max-width:600px; padding:28px;">
    <div style="font-size:20px; font-weight:600;">Transaksi #{{ $transaksi->id_transaksi }}</div>
    <p style="color:var(--text-muted); font-size:14px; margin-top:6px;">
        {{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->format('d M Y H:i') }} &middot;
        Kasir: {{ $transaksi->kasir->nama_kasir }} &middot;
        Pelanggan: {{ $transaksi->pelanggan->nama_pelanggan ?? 'Walk-in' }}
    </p>

    <table style="margin-top:20px;">
        <thead>
            <tr>
                <th>Parfum</th>
                <th>Botol</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transaksi->detailTransaksi as $d)
                <tr>
                    <td>{{ $d->parfum->nama_parfum ?? 'Botol saja' }}</td>
                    <td>{{ $d->botol->ukuran_botol }}</td>
                    <td>{{ $d->jumlah }}</td>
                    <td>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @php
        $paymentMethods = [
            'tunai' => 'TUNAI',
            'debit' => 'DEBIT',
            'qris' => 'QRIS',
            'transfer_bank' => 'TRANSFER BANK',
        ];
        $labelMetode = $paymentMethods[$transaksi->metode_pembayaran] ?? strtoupper($transaksi->metode_pembayaran);
    @endphp

    <div style="display:flex; justify-content:space-between; font-weight:700; margin-top:16px; padding-top:16px; border-top:2px solid var(--maroon);">
        <span>Total ({{ $labelMetode }})</span>
        <span style="color:var(--maroon);">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
    </div>

    <a href="{{ route('admin.riwayat.index') }}" style="display:inline-block; margin-top:20px; color:var(--maroon); font-weight:600;">&larr; Kembali ke riwayat</a>
</div>
@endsection


