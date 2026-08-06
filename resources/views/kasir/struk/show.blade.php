@extends('layouts.app')

@section('title', 'Struk Transaksi')


@section('content')
<div class="navbar" style="print-color-adjust: exact;background:#E97FA1;">
    <span style="color:#7C2848; font-weight:bold;" >BRZYLE Perfume</span>
    <div style="display:flex; gap:10px;">
        <a href="{{ route('kasir.produk.index') }}"
   style="
        display:inline-block;
        padding:5px 5px;
        background:#7C2848;
        color:rgb(255, 255, 255);
        text-decoration:none;
        border-radius:5px;
        font-size:14px;
   ">
    Transaksi Baru
</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" style="background:#7C2848; color:#ffffff;">Logout</button>
        </form>
    </div>
</div>

<div class="container" style="max-width:420px;">

    @if (session('status'))
        <div style="background:#eaf6ec; color:#1e7a34; padding:10px 14px; border-radius:6px; margin-bottom:16px; font-size:14px;">
            {{ session('status') }}
        </div>
    @endif

    <div class="card" id="struk-print" style="font-family: 'Courier New', monospace; font-size:13px;">
        <div style="text-align:center; margin-bottom:14px;">
            <div style="font-weight:700; font-size:16px;">BRZYLE PERFUME</div>
            <div>Struk Transaksi #{{ $transaksi->id_transaksi }}</div>
            <div>{{ $transaksi->tanggal_transaksi }}</div>
        </div>

        <div style="border-top:1px dashed #999; margin:10px 0;"></div>

        <div>Kasir&nbsp;&nbsp;: {{ $transaksi->kasir->nama_kasir }}</div>
        <div>Pelanggan: {{ $transaksi->pelanggan->nama_pelanggan ?? 'Walk-in' }}</div>
        @if ($transaksi->pelanggan?->no_telepon)
            <div>No. HP&nbsp;&nbsp;&nbsp;: {{ $transaksi->pelanggan->no_telepon }}</div>
        @endif
        @if ($transaksi->pelanggan?->alamat)
            <div>Alamat&nbsp;&nbsp;: {{ $transaksi->pelanggan->alamat }}</div>
        @endif

        <div style="border-top:1px dashed #999; margin:10px 0;"></div>

        @foreach ($transaksi->detailTransaksi as $d)
            <div style="display:flex; justify-content:space-between;">
                <span>{{ $d->parfum->nama_parfum }} ({{ $d->botol->ukuran_botol }})</span>
            </div>
            <div style="display:flex; justify-content:space-between; color:#555;">
                <span>{{ $d->jumlah }} x Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</span>
                <span>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</span>
            </div>
        @endforeach

        <div style="border-top:1px dashed #999; margin:10px 0;"></div>

        <div style="display:flex; justify-content:space-between; font-weight:700;">
            <span>TOTAL</span>
            <span>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
        </div>
        @php
    $paymentMethods = [
        "tunai" => "TUNAI",
        "debit" => "DEBIT", 
        "qris" => "QRIS",
        "transfer_bank" => "TRANSFER BANK"
    ];
@endphp
        <div style="display:flex; justify-content:space-between; margin-top:4px;">
        @php
            $paymentMethods = [
                "tunai" => "TUNAI",
                "debit" => "DEBIT",
                "qris" => "QRIS",
                "transfer_bank" => "TRANSFER BANK"
            ];
        @endphp
            <span>Metode Bayar</span>
            <span>{{ $paymentMethods[$transaksi->metode_pembayaran] ?? strtoupper($transaksi->metode_pembayaran) }}</span>
        </div>

        <div style="text-align:center; margin-top:16px; color:#6b6a63;">Terima kasih!</div>
    </div>

    <button onclick="window.print()"
        style="width:100%; margin-top:16px; padding:11px; background:#7C2848; color:#fff; border:none; border-radius:6px; cursor:pointer;">
        Cetak Struk
    </button>
</div>

<style>
    @media print {
        .navbar, button { display: none !important; }
        .container { margin: 0 !important; }
    }
</style>
@endsection


