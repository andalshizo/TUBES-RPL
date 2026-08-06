@extends('layouts.kasir')

@section('title', 'Keranjang - BRZYLE Perfume')
@section('page_title', 'Keranjang Belanja')

@section('content')
<div style="margin-bottom:24px;">
    <div style="font-size:24px; font-weight:600;">Keranjang Belanja</div>
    <div style="color:var(--text-muted); font-size:14px;">
        Terdapat {{ $keranjang->count() }} item dalam keranjang kamu.
    </div>
</div>

@if ($keranjang->isEmpty())
    <div class="card" style="padding:48px; text-align:center;">
        <div style="font-size:16px; font-weight:600; margin-bottom:8px;">Keranjang masih kosong</div>
        <div style="color:var(--text-muted); font-size:14px; margin-bottom:20px;">Cari parfum dan tambahkan ke keranjang untuk memulai transaksi.</div>
        <a href="{{ route('kasir.produk.index') }}" class="btn-primary" style="display:inline-block;">Pilih Parfum</a>
    </div>
@else
    <div style="display:grid; grid-template-columns: 2fr 1fr; gap:20px; align-items:start;">
        {{-- Kolom kiri: daftar item --}}
        <div style="display:flex; flex-direction:column; gap:16px;">
            @foreach ($keranjang as $item)
                <div class="card" style="padding:20px; display:flex; align-items:center; gap:16px;">
                    <div style="width:72px; height:72px; border-radius:8px; background:var(--pink-tint); flex-shrink:0; display:flex; align-items:center; justify-content:center;">
                        <span style="font-size:22px; font-weight:700; color:var(--maroon); opacity:0.6;">
                            {{ $item->parfum ? strtoupper(substr($item->parfum->nama_parfum, 0, 1)) : 'B' }}
                        </span>
                    </div>
                    <div style="flex:1; min-width:0;">
                        @if ($item->parfum)
                            <div style="font-size:16px; font-weight:600;">{{ $item->parfum->nama_parfum }}</div>
                            <div style="font-size:13px; color:var(--text-muted);">{{ $item->botol->ukuran_botol }} &middot; {{ $item->jumlah_barang }} pcs</div>
                        @else
                            <div style="font-size:16px; font-weight:600;">Botol {{ $item->botol->ukuran_botol }}</div>
                            <div style="font-size:13px; color:var(--text-muted);">Tanpa parfum &middot; {{ $item->jumlah_barang }} pcs</div>
                        @endif
                    </div>
                    <div style="text-align:right; flex-shrink:0;">
                        <div style="font-size:16px; font-weight:700; color:var(--maroon);">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                        <form method="POST" action="{{ route('kasir.keranjang.destroy', $item) }}"
                              id="hapus-form-{{ $item->id }}" style="margin-top:4px; display:inline;">
                            @csrf @method('DELETE')
                            <button type="button"
                                    class="btn-hapus-item"
                                    data-form-id="hapus-form-{{ $item->id }}"
                                    data-nama-item="{{ $item->parfum ? $item->parfum->nama_parfum : 'Botol ' . $item->botol->ukuran_botol }}"
                                    style="background:none; border:none; color:#b3261e; font-size:13px; cursor:pointer; padding:0;">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach

            <a href="{{ route('kasir.produk.index') }}" style="color:var(--maroon); font-weight:600; font-size:14px;">+ Tambah item lain</a>
        </div>

        {{-- Kolom kanan: ringkasan & checkout --}}
        <div class="card" style="padding:24px; position:sticky; top:96px;">
            <div style="font-size:20px; font-weight:600; margin-bottom:16px;">Ringkasan Pesanan</div>

            <div style="display:flex; justify-content:space-between; font-size:14px; color:var(--text-muted); margin-bottom:12px;">
                <span>Subtotal</span>
                <span style="font-weight:600; color:var(--text);">Rp {{ number_format($totalKeranjang, 0, ',', '.') }}</span>
            </div>
            <div style="border-top:1px solid var(--border); margin:12px 0;"></div>
            <div style="display:flex; justify-content:space-between; font-size:16px; font-weight:700; margin-bottom:20px;">
                <span>Total</span>
                <span style="color:var(--maroon);">Rp {{ number_format($totalKeranjang, 0, ',', '.') }}</span>
            </div>

            <form method="POST" action="{{ route('kasir.order.store') }}" id="checkoutForm">
                @csrf
                <div style="margin-bottom:14px;">
                    <label style="display:block; font-size:12px; font-weight:600; letter-spacing:0.6px; text-transform:uppercase; color:var(--text-muted); margin-bottom:6px;">Nama Pelanggan</label>
                    <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" placeholder="Kosongkan untuk walk-in"
                        style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px; font-size:14px;">
                    @error('nama_pelanggan') <div style="color:#b3261e; font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
                </div>
                <div style="margin-bottom:14px;">
                    <label style="display:block; font-size:12px; font-weight:600; letter-spacing:0.6px; text-transform:uppercase; color:var(--text-muted); margin-bottom:6px;">No. Telepon</label>
                    <input type="text" name="no_telepon" value="{{ old('no_telepon') }}" placeholder="08xxxxxxxxxx"
                        style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px; font-size:14px;">
                    @error('no_telepon') <div style="color:#b3261e; font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
                </div>
                <div style="margin-bottom:20px;">
                    <label style="display:block; font-size:12px; font-weight:600; letter-spacing:0.6px; text-transform:uppercase; color:var(--text-muted); margin-bottom:6px;">Alamat</label>
                    <textarea name="alamat" rows="2" placeholder="Opsional"
                        style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px; font-size:14px; resize:vertical; font-family:inherit;">{{ old('alamat') }}</textarea>
                    @error('alamat') <div style="color:#b3261e; font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
                </div>

                <div style="margin-bottom:20px;">
                    <label style="display:block; font-size:12px; font-weight:600; letter-spacing:0.6px; text-transform:uppercase; color:var(--text-muted); margin-bottom:8px;">Metode Pembayaran</label>
                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:8px;">
                        @foreach (['tunai' => 'Tunai', 'debit' => 'Debit', 'qris' => 'QRIS', 'transfer_bank' => 'Transfer Bank'] as $val => $label)
                            <label style="border:1px solid var(--border); border-radius:8px; padding:12px; text-align:center; font-size:13px; font-weight:600; cursor:pointer; display:block;">
                                <input type="radio" name="metode_pembayaran" value="{{ $val }}" {{ $loop->first ? 'checked' : '' }} style="margin-right:6px;" class="metode-pembayaran-input">
                                {{ $label }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <button type="button" id="checkoutBtn" class="btn-primary" style="width:100%; padding:14px;">
                    Proses Order & Cetak Struk
                </button>
            </form>
        </div>
    </div>

    {{-- Popup QRIS --}}
    <div id="qrisModal" style="display:none; position:fixed; inset:0; background:rgba(25,28,29,0.5); z-index:50; align-items:center; justify-content:center; padding:20px;">
        <div class="card" style="max-width:360px; width:100%; padding:28px; text-align:center;">
            <div style="font-size:18px; font-weight:700; margin-bottom:16px;">Scan QRIS untuk Membayar</div>
            <img src="{{ asset('img/qris.jpeg') }}" alt="QRIS" style="width:220px; height:220px; object-fit:contain; border-radius:12px; margin:0 auto 16px; display:block;">
            <div style="font-size:14px; color:var(--text-soft); font-weight:600; margin-bottom:20px;">
                Cetak Struk jika pembayaran selesai
            </div>
            <button type="button" onclick="document.getElementById('checkoutForm').submit()" class="btn-primary" style="width:100%; padding:12px; margin-bottom:10px;">
                Proses Order & Cetak Struk
            </button>
            <button type="button" onclick="document.getElementById('qrisModal').style.display='none'" style="width:100%; padding:10px; background:none; border:none; color:var(--text-muted); font-size:13px; cursor:pointer;">
                Batal
            </button>
        </div>
    </div>

    {{-- Popup Transfer Bank --}}
    <div id="transferModal" style="display:none; position:fixed; inset:0; background:rgba(25,28,29,0.5); z-index:50; align-items:center; justify-content:center; padding:20px;">
        <div class="card" style="max-width:360px; width:100%; padding:28px; text-align:center;">
            <div style="font-size:18px; font-weight:700; margin-bottom:16px;">Transfer ke Rekening Berikut</div>
            <div style="background:var(--pink-tint); border-radius:12px; padding:20px; margin-bottom:16px;">
                <div style="font-size:12px; font-weight:600; letter-spacing:0.6px; text-transform:uppercase; color:var(--text-muted); margin-bottom:6px;">
                    Nomor Rekening
                </div>
                <div style="font-size:24px; font-weight:700; color:var(--maroon); letter-spacing:1px;">
                    1885242004
                </div>
            </div>
            <div style="font-size:14px; color:var(--text-soft); font-weight:600; margin-bottom:20px;">
                Cetak Struk jika pembayaran selesai
            </div>
            <button type="button" onclick="document.getElementById('checkoutForm').submit()" class="btn-primary" style="width:100%; padding:12px; margin-bottom:10px;">
                Proses Order & Cetak Struk
            </button>
            <button type="button" onclick="document.getElementById('transferModal').style.display='none'" style="width:100%; padding:10px; background:none; border:none; color:var(--text-muted); font-size:13px; cursor:pointer;">
                Batal
            </button>
        </div>
    </div>

    {{-- Popup Konfirmasi Hapus Item --}}
    <div id="hapusItemModal" style="display:none; position:fixed; inset:0; background:rgba(25,28,29,0.5); z-index:60; align-items:center; justify-content:center; padding:20px;">
        <div class="card" style="max-width:360px; width:100%; padding:0; overflow:hidden; text-align:center;">
            <div style="background:#FDECEA; padding:24px; display:flex; flex-direction:column; align-items:center; gap:10px;">
                <div style="width:56px; height:56px; border-radius:50%; background:#fff; display:flex; align-items:center; justify-content:center;">
                    <svg viewBox="0 0 24 24" fill="none" style="width:28px; height:28px; stroke:#b3261e; stroke-width:2;">
                        <path d="M3 6h18"/>
                        <path d="M8 6V4a2 2 0 012-2h4a2 2 0 012 2v2"/>
                        <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>
                        <path d="M10 11v6M14 11v6"/>
                    </svg>
                </div>
                <div style="font-size:17px; font-weight:700; color:#b3261e;">Hapus Item?</div>
            </div>
            <div style="padding:24px;">
                <p id="hapusItemMessage" style="color:var(--text-soft); font-size:14px; line-height:1.6; margin-bottom:24px;">
                    Yakin ingin menghapus item ini dari keranjang?
                </p>
                <div style="display:flex; gap:10px;">
                    <button type="button" id="hapusItemCancel"
                            style="flex:1; padding:12px; border-radius:8px; border:1px solid var(--border); background:#fff; color:var(--text); font-size:14px; font-weight:600; cursor:pointer;">
                        Batal
                    </button>
                    <button type="button" id="hapusItemConfirm"
                            style="flex:1; padding:12px; border-radius:8px; border:none; background:#b3261e; color:#fff; font-size:14px; font-weight:600; cursor:pointer;">
                        Ya, Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('checkoutBtn').addEventListener('click', function () {
            var selected = document.querySelector('.metode-pembayaran-input:checked');
            if (selected && selected.value === 'qris') {
                document.getElementById('qrisModal').style.display = 'flex';
            } else if (selected && selected.value === 'transfer_bank') {
                document.getElementById('transferModal').style.display = 'flex';
            } else {
                document.getElementById('checkoutForm').submit();
            }
        });

        // ================================
        // Popup konfirmasi hapus item keranjang
        // ================================
        (function () {
            var hapusModal = document.getElementById('hapusItemModal');
            var hapusMessage = document.getElementById('hapusItemMessage');
            var btnCancel = document.getElementById('hapusItemCancel');
            var btnConfirm = document.getElementById('hapusItemConfirm');
            var targetFormId = null;

            document.querySelectorAll('.btn-hapus-item').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    targetFormId = btn.getAttribute('data-form-id');
                    var namaItem = btn.getAttribute('data-nama-item');
                    hapusMessage.textContent = 'Yakin ingin menghapus "' + namaItem + '" dari keranjang?';
                    hapusModal.style.display = 'flex';
                });
            });

            btnCancel.addEventListener('click', function () {
                hapusModal.style.display = 'none';
                targetFormId = null;
            });

            btnConfirm.addEventListener('click', function () {
                if (targetFormId) {
                    document.getElementById(targetFormId).submit();
                }
            });

            // Klik di luar modal untuk menutup
            hapusModal.addEventListener('click', function (e) {
                if (e.target === hapusModal) {
                    hapusModal.style.display = 'none';
                    targetFormId = null;
                }
            });

            // Tombol ESC untuk menutup
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    hapusModal.style.display = 'none';
                    targetFormId = null;
                }
            });
        })();
    </script>
@endif
@endsection