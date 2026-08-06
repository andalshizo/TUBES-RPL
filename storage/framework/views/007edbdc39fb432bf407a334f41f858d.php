<?php $__env->startSection('title', 'Transaksi - BRZYLE Perfume'); ?>
<?php $__env->startSection('page_title', 'Riwayat Transaksi'); ?>
<?php $__env->startSection('search_placeholder', 'Cari transaksi...'); ?>

<?php $__env->startSection('content'); ?>
<div style="margin-bottom:24px;">
    <div style="font-size:24px; font-weight:600;">Transaksi Saya</div>
    <div style="color:var(--text-muted); font-size:14px;">Riwayat transaksi yang kamu proses.</div>
</div>

<div class="card" style="padding:0; overflow:hidden;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <thead>
            <tr style="background:#F3F4F5; text-align:left;">
                <th style="padding:16px 24px; font-size:12px; letter-spacing:0.6px; text-transform:uppercase; color:var(--text-muted);">ID</th>
                <th style="padding:16px 24px; font-size:12px; letter-spacing:0.6px; text-transform:uppercase; color:var(--text-muted);">Tanggal</th>
                <th style="padding:16px 24px; font-size:12px; letter-spacing:0.6px; text-transform:uppercase; color:var(--text-muted);">Pelanggan</th>
                <th style="padding:16px 24px; font-size:12px; letter-spacing:0.6px; text-transform:uppercase; color:var(--text-muted);">Item</th>
                <th style="padding:16px 24px; font-size:12px; letter-spacing:0.6px; text-transform:uppercase; color:var(--text-muted); text-align:right;">Total</th>
                <th style="padding:16px 24px; font-size:12px; letter-spacing:0.6px; text-transform:uppercase; color:var(--text-muted); text-align:center;">Status</th>
                <th style="padding:16px 24px;"></th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $transaksi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr style="border-top:1px solid var(--border);">
                    <td style="padding:20px 24px; font-weight:700; color:var(--maroon);">#<?php echo e($t->id_transaksi); ?></td>
                    <td style="padding:20px 24px;">
                        <div><?php echo e(\Carbon\Carbon::parse($t->tanggal_transaksi)->format('d M Y')); ?></div>
                        <div style="font-size:11px; color:var(--text-soft);"><?php echo e(\Carbon\Carbon::parse($t->tanggal_transaksi)->format('H:i')); ?></div>
                    </td>
                    <td style="padding:20px 24px;"><?php echo e($t->pelanggan->nama_pelanggan ?? 'Walk-in'); ?></td>
                    <td style="padding:20px 24px;">
                        <?php echo e($t->detailTransaksi->first()->parfum->nama_parfum ?? '-'); ?>

                        <?php if($t->detailTransaksi->count() > 1): ?>
                            <div style="font-size:11px; color:var(--text-soft);">+<?php echo e($t->detailTransaksi->count() - 1); ?> item lainnya</div>
                        <?php endif; ?>
                    </td>
                    <td style="padding:20px 24px; text-align:right; font-weight:700;">Rp <?php echo e(number_format($t->total_harga, 0, ',', '.')); ?></td>
                    <td style="padding:20px 24px; text-align:center;">
                        <?php
                            $badgeColors = [
                                'selesai' => ['bg' => '#F0FDF4', 'border' => '#BBF7D0', 'text' => '#15803D'],
                                'diproses' => ['bg' => '#FFFBEB', 'border' => '#FDE68A', 'text' => '#B45309'],
                                'dibatalkan' => ['bg' => '#FEF2F2', 'border' => '#FECACA', 'text' => '#BA1A1A'],
                            ];
                            $c = $badgeColors[$t->status_transaksi] ?? $badgeColors['selesai'];
                        ?>
                        <span style="background:<?php echo e($c['bg']); ?>; border:1px solid <?php echo e($c['border']); ?>; color:<?php echo e($c['text']); ?>; font-size:11px; font-weight:700; padding:4px 12px; border-radius:9999px; text-transform:capitalize;">
                            <?php echo e($t->status_transaksi); ?>

                        </span>
                    </td>
                    <td style="padding:20px 24px;"><a href="<?php echo e(route('kasir.struk.show', $t)); ?>" style="color:var(--maroon); font-weight:600;">Struk</a></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" style="padding:32px; text-align:center; color:var(--text-muted);">Belum ada transaksi.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div style="margin-top:16px;"><?php echo e($transaksi->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.kasir', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pos-parfum-1.2\resources\views/kasir/transaksi/index.blade.php ENDPATH**/ ?>