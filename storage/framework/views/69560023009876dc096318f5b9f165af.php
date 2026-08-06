

<?php $__env->startSection('title', 'Detail Transaksi'); ?>
<?php $__env->startSection('page_title', 'Detail Transaksi'); ?>

<?php $__env->startSection('content'); ?>
<div class="card" style="max-width:600px; padding:28px;">
    <div style="font-size:20px; font-weight:600;">Transaksi #<?php echo e($transaksi->id_transaksi); ?></div>
    <p style="color:var(--text-muted); font-size:14px; margin-top:6px;">
        <?php echo e(\Carbon\Carbon::parse($transaksi->tanggal_transaksi)->format('d M Y H:i')); ?> &middot;
        Kasir: <?php echo e($transaksi->kasir->nama_kasir); ?> &middot;
        Pelanggan: <?php echo e($transaksi->pelanggan->nama_pelanggan ?? 'Walk-in'); ?>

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
            <?php $__currentLoopData = $transaksi->detailTransaksi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($d->parfum->nama_parfum ?? 'Botol saja'); ?></td>
                    <td><?php echo e($d->botol->ukuran_botol); ?></td>
                    <td><?php echo e($d->jumlah); ?></td>
                    <td>Rp <?php echo e(number_format($d->subtotal, 0, ',', '.')); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <?php
        $paymentMethods = [
            'tunai' => 'TUNAI',
            'debit' => 'DEBIT',
            'qris' => 'QRIS',
            'transfer_bank' => 'TRANSFER BANK',
        ];
        $labelMetode = $paymentMethods[$transaksi->metode_pembayaran] ?? strtoupper($transaksi->metode_pembayaran);
    ?>

    <div style="display:flex; justify-content:space-between; font-weight:700; margin-top:16px; padding-top:16px; border-top:2px solid var(--maroon);">
        <span>Total (<?php echo e($labelMetode); ?>)</span>
        <span style="color:var(--maroon);">Rp <?php echo e(number_format($transaksi->total_harga, 0, ',', '.')); ?></span>
    </div>

    <a href="<?php echo e(route('admin.riwayat.index')); ?>" style="display:inline-block; margin-top:20px; color:var(--maroon); font-weight:600;">&larr; Kembali ke riwayat</a>
</div>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pos-parfum-1.1\resources\views/admin/riwayat/show.blade.php ENDPATH**/ ?>