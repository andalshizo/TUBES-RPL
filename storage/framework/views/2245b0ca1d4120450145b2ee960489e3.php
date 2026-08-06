<?php $__env->startSection('title', 'Laporan Penjualan'); ?>
<?php $__env->startSection('page_title', 'Laporan Penjualan'); ?>

<?php $__env->startSection('content'); ?>
<div style="margin-bottom:24px;">
    <div style="font-size:24px; font-weight:600;">Laporan Penjualan</div>
    <div style="color:var(--text-muted); font-size:14px;">Ringkasan dan tren penjualan toko.</div>
</div>

<form method="GET" action="<?php echo e(route('admin.laporan.index')); ?>"
      style="display:flex; gap:10px; align-items:end; margin-bottom:24px;">
    <div class="field" style="margin-bottom:0;">
        <label>Dari Tanggal</label>
        <input type="date" name="mulai" value="<?php echo e($mulai); ?>">
    </div>
    <div class="field" style="margin-bottom:0;">
        <label>Sampai Tanggal</label>
        <input type="date" name="selesai" value="<?php echo e($selesai); ?>">
    </div>
    <button type="submit" class="btn-primary">Terapkan</button>
</form>

<div style="display:grid; grid-template-columns: repeat(3, 1fr); gap:16px; margin-bottom:24px;">
    <div class="card" style="padding:20px;">
        <div style="font-size:12px; color:var(--text-muted); margin-bottom:6px;">Total Penjualan</div>
        <div style="font-size:22px; font-weight:700; color:var(--maroon);">Rp <?php echo e(number_format($totalPenjualan, 0, ',', '.')); ?></div>
    </div>
    <div class="card" style="padding:20px;">
        <div style="font-size:12px; color:var(--text-muted); margin-bottom:6px;">Jumlah Transaksi</div>
        <div style="font-size:22px; font-weight:700; color:var(--maroon);"><?php echo e($jumlahTransaksi); ?></div>
    </div>
    <div class="card" style="padding:20px;">
        <div style="font-size:12px; color:var(--text-muted); margin-bottom:6px;">Rata-rata / Transaksi</div>
        <div style="font-size:22px; font-weight:700; color:var(--maroon);">Rp <?php echo e(number_format($rataRata, 0, ',', '.')); ?></div>
    </div>
</div>

<div class="card" style="padding:24px; margin-bottom:24px;">
    <div style="font-size:16px; font-weight:600; margin-bottom:16px;">Tren Penjualan Harian</div>
    <?php if($penjualanHarian->isEmpty()): ?>
        <p style="color:var(--text-muted); font-size:14px;">Tidak ada data penjualan pada rentang ini.</p>
    <?php else: ?>
        <?php $maxTotal = $penjualanHarian->max('total') ?: 1; ?>
        <div style="display:flex; align-items:end; gap:6px; height:160px; padding-top:10px;">
            <?php $__currentLoopData = $penjualanHarian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div style="flex:1; display:flex; flex-direction:column; align-items:center; justify-content:flex-end; height:100%;">
                    <div title="Rp <?php echo e(number_format($h->total, 0, ',', '.')); ?>"
                         style="width:100%; background:var(--maroon); border-radius:4px 4px 0 0; height:<?php echo e(max(4, ($h->total / $maxTotal) * 130)); ?>px;">
                    </div>
                    <div style="font-size:10px; color:var(--text-muted); margin-top:6px; writing-mode:vertical-rl; text-orientation:mixed;">
                        <?php echo e(\Carbon\Carbon::parse($h->tanggal)->format('d/m')); ?>

                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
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
            <?php $__empty_1 = true; $__currentLoopData = $produkTerlaris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($p->nama_parfum); ?></td>
                    <td><?php echo e($p->total_terjual); ?></td>
                    <td>Rp <?php echo e(number_format($p->total_pendapatan, 0, ',', '.')); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="3" style="text-align:center; color:var(--text-muted); padding:32px;">Belum ada data.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pos-parfum-1.1\resources\views/admin/laporan/index.blade.php ENDPATH**/ ?>