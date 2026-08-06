@extends('layouts.admin')

@section('title', 'Kelola Stok Botol')
@section('page_title', 'Kelola Stok Botol')
@section('search_placeholder', 'Cari ukuran botol...')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
    <div>
        <div style="font-size:24px; font-weight:600;">Stok Botol</div>
        <div style="color:var(--text-muted); font-size:14px;">
            @if ($search)
                Menampilkan hasil pencarian untuk "<strong>{{ $search }}</strong>" ({{ $botol->total() }} ditemukan).
            @else
                Kelola ukuran dan stok botol.
            @endif
        </div>
    </div>
    <a href="{{ route('admin.botol.create') }}" class="btn-primary">+ Tambah Botol</a>
</div>

<div class="card" style="padding:0; overflow:hidden;">
    <table>
        <thead>
            <tr>
                <th>Foto</th>
                <th>Ukuran Botol</th>
                <th>Harga Botol</th>
                <th>Stok</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($botol as $item)
                <tr>
                    <td>
                        <div style="width:44px; height:44px; border-radius:8px; overflow:hidden; border:1px solid var(--pink);
                                    background:linear-gradient(135deg, #F3F4F5, #E1E3E4);
                                    display:flex; align-items:center; justify-content:center;">
                            @if ($item->foto)
                                <img src="{{ $item->foto_url }}" alt="Botol {{ $item->ukuran_botol }}" style="width:100%; height:100%; object-fit:cover;">
                            @else
                                <span style="font-size:11px; font-weight:700; color:var(--text-muted); opacity:0.6;">{{ $item->ukuran_botol }}</span>
                            @endif
                        </div>
                    </td>
                    <td style="font-weight:600;">{{ $item->ukuran_botol }}</td>
                    <td>Rp {{ number_format($item->harga_botol, 0, ',', '.') }}</td>
                    <td>{{ $item->stok_botol }}</td>
                    <td style="white-space:nowrap;">
                        <a href="{{ route('admin.botol.edit', $item) }}" style="color:var(--maroon); font-weight:600; margin-right:12px;">Edit</a>
                        <form method="POST" action="{{ route('admin.botol.destroy', $item) }}"
                              id="hapus-form-{{ $item->getKey() }}" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="button"
                                    class="btn-hapus-botol"
                                    data-form-id="hapus-form-{{ $item->getKey() }}"
                                    data-nama-item="{{ $item->ukuran_botol }}"
                                    style="background:none; border:none; color:#b3261e; cursor:pointer; padding:0; font-weight:600;">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center; color:var(--text-muted); padding:32px;">
                        @if ($search)
                            Tidak ada botol yang cocok dengan "<strong>{{ $search }}</strong>".
                            <div style="margin-top:8px;">
                                <a href="{{ route('admin.botol.index') }}" style="color:var(--maroon); font-weight:600;">Reset pencarian</a>
                            </div>
                        @else
                            Belum ada data botol.
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:16px;">{{ $botol->links() }}</div>

{{-- Popup Sukses (menampilkan pesan dari session status, mis. tambah/edit/hapus) --}}
<div id="botolStatusModal" style="display:none; position:fixed; inset:0; background:rgba(25,28,29,0.5); z-index:60; align-items:center; justify-content:center; padding:20px;">
    <div class="card" style="max-width:360px; width:100%; padding:0; overflow:hidden; text-align:center;">
        <div style="background:#E8F5E9; padding:24px; display:flex; flex-direction:column; align-items:center; gap:10px;">
            <div style="width:56px; height:56px; border-radius:50%; background:#fff; display:flex; align-items:center; justify-content:center;">
                <svg viewBox="0 0 24 24" fill="none" style="width:28px; height:28px; stroke:#4CAF50; stroke-width:2;">
                    <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"/>
                    <path d="M9 12L11 14L15 10"/>
                </svg>
            </div>
            <div style="font-size:17px; font-weight:700; color:#1e7a34;">Berhasil</div>
        </div>
        <div style="padding:24px;">
            <p id="botolStatusMessage" style="color:var(--text-soft); font-size:14px; line-height:1.6; margin-bottom:20px;"></p>
            <button type="button" id="botolStatusClose"
                    style="width:100%; padding:12px; border-radius:8px; border:none; background:var(--maroon); color:#fff; font-size:14px; font-weight:600; cursor:pointer;">
                OK
            </button>
        </div>
    </div>
</div>

{{-- Popup Konfirmasi Hapus Botol --}}
<div id="hapusBotolModal" style="display:none; position:fixed; inset:0; background:rgba(25,28,29,0.5); z-index:60; align-items:center; justify-content:center; padding:20px;">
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
            <div style="font-size:17px; font-weight:700; color:#b3261e;">Hapus Botol?</div>
        </div>
        <div style="padding:24px;">
            <p id="hapusBotolMessage" style="color:var(--text-soft); font-size:14px; line-height:1.6; margin-bottom:24px;">
                Apakah anda yakin hapus item ini?
            </p>
            <div style="display:flex; gap:10px;">
                <button type="button" id="hapusBotolCancel"
                        style="flex:1; padding:12px; border-radius:8px; border:1px solid var(--border); background:#fff; color:var(--text); font-size:14px; font-weight:600; cursor:pointer;">
                    Batal
                </button>
                <button type="button" id="hapusBotolConfirm"
                        style="flex:1; padding:12px; border-radius:8px; border:none; background:#b3261e; color:#fff; font-size:14px; font-weight:600; cursor:pointer;">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // ================================
        // Popup sukses dari session status
        // ================================
        @if (session('status'))
            (function () {
                var statusModal = document.getElementById('botolStatusModal');
                var statusMessage = document.getElementById('botolStatusMessage');
                var statusClose = document.getElementById('botolStatusClose');

                statusMessage.textContent = @json(session('status'));
                statusModal.style.display = 'flex';

                function closeStatusModal() {
                    statusModal.style.display = 'none';
                }

                statusClose.addEventListener('click', closeStatusModal);
                statusModal.addEventListener('click', function (e) {
                    if (e.target === statusModal) closeStatusModal();
                });

                setTimeout(closeStatusModal, 4000);
            })();
        @endif

        // ================================
        // Popup konfirmasi hapus botol
        // ================================
        (function () {
            var hapusModal = document.getElementById('hapusBotolModal');
            var hapusMessage = document.getElementById('hapusBotolMessage');
            var btnCancel = document.getElementById('hapusBotolCancel');
            var btnConfirm = document.getElementById('hapusBotolConfirm');
            var targetFormId = null;

            document.querySelectorAll('.btn-hapus-botol').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    targetFormId = btn.getAttribute('data-form-id');
                    var namaItem = btn.getAttribute('data-nama-item');
                    hapusMessage.textContent = 'Apakah anda yakin hapus "' + namaItem + '"?';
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

            hapusModal.addEventListener('click', function (e) {
                if (e.target === hapusModal) {
                    hapusModal.style.display = 'none';
                    targetFormId = null;
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    hapusModal.style.display = 'none';
                    targetFormId = null;
                }
            });
        })();
    });
</script>
@endsection