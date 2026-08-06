<?php $__env->startSection('title', 'Riwayat Transaksi'); ?>
<?php $__env->startSection('page_title', 'Riwayat Transaksi'); ?>
<?php $__env->startSection('search_placeholder', 'Cari ID, kasir, atau pelanggan...'); ?>

<?php $__env->startSection('content'); ?>
<div style="margin-bottom:24px;">
    <div style="font-size:24px; font-weight:600;">Riwayat Transaksi</div>
    <div style="color:var(--text-muted); font-size:14px;">
        <?php if($search): ?>
            Menampilkan hasil pencarian untuk "<strong><?php echo e($search); ?></strong>" (<?php echo e($riwayat->total()); ?> ditemukan).
        <?php else: ?>
            Semua transaksi yang diproses kasir.
        <?php endif; ?>
    </div>
</div>

<form method="GET" action="<?php echo e(route('admin.riwayat.index')); ?>"
      style="display:flex; gap:10px; align-items:end; margin-bottom:20px; flex-wrap:wrap;">
    <input type="hidden" name="search" value="<?php echo e($search); ?>">
    <div class="field" style="margin-bottom:0;">
        <label>Dari Tanggal</label>
        <input type="date" name="mulai" value="<?php echo e($mulai); ?>">
    </div>
    <div class="field" style="margin-bottom:0;">
        <label>Sampai Tanggal</label>
        <input type="date" name="selesai" value="<?php echo e($selesai); ?>">
    </div>
    <div class="field" style="margin-bottom:0;">
        <label>Status</label>
        <select name="status">
            <option value="">Semua</option>
            <option value="selesai" <?php if($status === 'selesai'): echo 'selected'; endif; ?>>Selesai</option>
            <option value="diproses" <?php if($status === 'diproses'): echo 'selected'; endif; ?>>Diproses</option>
            <option value="dibatalkan" <?php if($status === 'dibatalkan'): echo 'selected'; endif; ?>>Dibatalkan</option>
        </select>
    </div>
    <button type="submit" class="btn-primary">Filter</button>
    <?php if($mulai || $selesai || $status || $search): ?>
        <a href="<?php echo e(route('admin.riwayat.index')); ?>" style="color:var(--text-muted); font-size:14px;">Reset</a>
    <?php endif; ?>
    <a href="<?php echo e(route('admin.laporan.index')); ?>" style="margin-left:auto; color:var(--maroon); font-weight:600; font-size:14px;">Lihat Laporan Penjualan &rarr;</a>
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
            <?php $__empty_1 = true; $__currentLoopData = $riwayat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td style="font-weight:700; color:var(--maroon);">#<?php echo e($t->id_transaksi); ?></td>
                    <td><?php echo e(\Carbon\Carbon::parse($t->tanggal_transaksi)->format('d M Y H:i')); ?></td>
                    <td><?php echo e($t->kasir->nama_kasir); ?></td>
                    <td><?php echo e($t->pelanggan->nama_pelanggan ?? 'Walk-in'); ?></td>
                    <td>Rp <?php echo e(number_format($t->total_harga, 0, ',', '.')); ?></td>
                    <td style="text-transform:capitalize;"><?php echo e($t->status_transaksi); ?></td>
                    <td><a href="<?php echo e(route('admin.riwayat.show', $t)); ?>" style="color:var(--maroon); font-weight:600;">Detail</a></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" style="text-align:center; color:var(--text-muted); padding:32px;">
                        <?php if($search || $mulai || $selesai || $status): ?>
                            Tidak ada transaksi yang cocok dengan filter/pencarian ini.
                            <div style="margin-top:8px;">
                                <a href="<?php echo e(route('admin.riwayat.index')); ?>" style="color:var(--maroon); font-weight:600;">Reset pencarian & filter</a>
                            </div>
                        <?php else: ?>
                            Belum ada transaksi.
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div style="margin-top:16px;"><?php echo e($riwayat->links()); ?></div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pos-parfum-1.2\resources\views/admin/riwayat/index.blade.php ENDPATH**/ ?>