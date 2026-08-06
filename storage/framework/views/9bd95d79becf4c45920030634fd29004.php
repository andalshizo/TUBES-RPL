<?php $__env->startSection('title', 'Dashboard Admin'); ?>
<?php $__env->startSection('page_title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $totalParfum = \App\Models\Parfum::count();
    $totalBotol = \App\Models\Botol::count();
    $transaksiHariIni = \App\Models\Transaksi::whereDate('tanggal_transaksi', today())->count();
    $omsetHariIni = \App\Models\Transaksi::whereDate('tanggal_transaksi', today())->sum('total_harga');
?>

<div style="margin-bottom:4px; font-size:24px; font-weight:600;">Selamat datang, <?php echo e(auth('admin')->user()->nama_admin); ?></div>
<div style="color:var(--text-muted); font-size:14px; margin-bottom:32px;">Berikut ringkasan toko hari ini.</div>

<div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:16px; margin-bottom:32px;">
    <div class="card" style="padding:20px;">
        <div style="font-size:12px; color:var(--text-muted); margin-bottom:6px;">Transaksi Hari Ini</div>
        <div style="font-size:24px; font-weight:700; color:var(--maroon);"><?php echo e($transaksiHariIni); ?></div>
    </div>
    <div class="card" style="padding:20px;">
        <div style="font-size:12px; color:var(--text-muted); margin-bottom:6px;">Omset Hari Ini</div>
        <div style="font-size:24px; font-weight:700; color:var(--maroon);">Rp <?php echo e(number_format($omsetHariIni, 0, ',', '.')); ?></div>
    </div>
    <div class="card" style="padding:20px;">
        <div style="font-size:12px; color:var(--text-muted); margin-bottom:6px;">Jenis Parfum</div>
        <div style="font-size:24px; font-weight:700; color:var(--maroon);"><?php echo e($totalParfum); ?></div>
    </div>
    <div class="card" style="padding:20px;">
        <div style="font-size:12px; color:var(--text-muted); margin-bottom:6px;">Jenis Botol</div>
        <div style="font-size:24px; font-weight:700; color:var(--maroon);"><?php echo e($totalBotol); ?></div>
    </div>
</div>

<div style="font-size:20px; font-weight:600; margin-bottom:16px;">Menu Cepat</div>
<div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:16px;">
    <a href="<?php echo e(route('admin.parfum.index')); ?>" class="card" style="padding:24px; display:flex; flex-direction:column; gap:8px;">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#9A3F5F" stroke-width="2"><path d="M20 7H4a1 1 0 00-1 1v11a2 2 0 002 2h14a2 2 0 002-2V8a1 1 0 00-1-1z"/><path d="M16 7V5a4 4 0 00-8 0v2"/></svg>
        <div style="font-weight:600;">Kelola Stok Parfum</div>
        <div style="font-size:13px; color:var(--text-muted);">Tambah / edit / hapus parfum</div>
    </a>
    <a href="<?php echo e(route('admin.botol.index')); ?>" class="card" style="padding:24px; display:flex; flex-direction:column; gap:8px;">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#9A3F5F" stroke-width="2"><path d="M10 2h4M9 22h6a1 1 0 001-1v-8.34a4 4 0 00-1-2.64L14 8V4h1V2H9v2h1v4l-1 2.02a4 4 0 00-1 2.64V21a1 1 0 001 1z"/></svg>
        <div style="font-weight:600;">Kelola Stok Botol</div>
        <div style="font-size:13px; color:var(--text-muted);">Tambah / edit / hapus botol</div>
    </a>
    <a href="<?php echo e(route('admin.riwayat.index')); ?>" class="card" style="padding:24px; display:flex; flex-direction:column; gap:8px;">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#9A3F5F" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6"/><path d="M9 15h6M9 11h6M9 19h3"/></svg>
        <div style="font-weight:600;">Riwayat Transaksi</div>
        <div style="font-size:13px; color:var(--text-muted);">Semua transaksi kasir</div>
    </a>
    <a href="<?php echo e(route('admin.laporan.index')); ?>" class="card" style="padding:24px; display:flex; flex-direction:column; gap:8px;">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#9A3F5F" stroke-width="2"><path d="M3 3v18h18"/><path d="M18 17V9M13 17V5M8 17v-3"/></svg>
        <div style="font-weight:600;">Laporan Penjualan</div>
        <div style="font-size:13px; color:var(--text-muted);">Ringkasan & tren penjualan</div>
    </a>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pos-parfum-1.1\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>