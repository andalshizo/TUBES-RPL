

<?php $__env->startSection('title', 'Struk Transaksi'); ?>


<?php $__env->startSection('content'); ?>
<div class="navbar" style="print-color-adjust: exact;background:#E97FA1;">
    <span style="color:#7C2848; font-weight:bold;" >BRZYLE Perfume</span>
    <div style="display:flex; gap:10px;">
        <a href="<?php echo e(route('kasir.produk.index')); ?>"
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
        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" style="background:#7C2848; color:#ffffff;">Logout</button>
        </form>
    </div>
</div>

<div class="container" style="max-width:420px;">

    <?php if(session('status')): ?>
        <div style="background:#eaf6ec; color:#1e7a34; padding:10px 14px; border-radius:6px; margin-bottom:16px; font-size:14px;">
            <?php echo e(session('status')); ?>

        </div>
    <?php endif; ?>

    <div class="card" id="struk-print" style="font-family: 'Courier New', monospace; font-size:13px;">
        <div style="text-align:center; margin-bottom:14px;">
            <div style="font-weight:700; font-size:16px;">BRZYLE PERFUME</div>
            <div>Struk Transaksi #<?php echo e($transaksi->id_transaksi); ?></div>
            <div><?php echo e($transaksi->tanggal_transaksi); ?></div>
        </div>

        <div style="border-top:1px dashed #999; margin:10px 0;"></div>

        <div>Kasir&nbsp;&nbsp;: <?php echo e($transaksi->kasir->nama_kasir); ?></div>
        <div>Pelanggan: <?php echo e($transaksi->pelanggan->nama_pelanggan ?? 'Walk-in'); ?></div>
        <?php if($transaksi->pelanggan?->no_telepon): ?>
            <div>No. HP&nbsp;&nbsp;&nbsp;: <?php echo e($transaksi->pelanggan->no_telepon); ?></div>
        <?php endif; ?>
        <?php if($transaksi->pelanggan?->alamat): ?>
            <div>Alamat&nbsp;&nbsp;: <?php echo e($transaksi->pelanggan->alamat); ?></div>
        <?php endif; ?>

        <div style="border-top:1px dashed #999; margin:10px 0;"></div>

        <?php $__currentLoopData = $transaksi->detailTransaksi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div style="display:flex; justify-content:space-between;">
                <span><?php echo e($d->parfum->nama_parfum); ?> (<?php echo e($d->botol->ukuran_botol); ?>)</span>
            </div>
            <div style="display:flex; justify-content:space-between; color:#555;">
                <span><?php echo e($d->jumlah); ?> x Rp <?php echo e(number_format($d->harga_satuan, 0, ',', '.')); ?></span>
                <span>Rp <?php echo e(number_format($d->subtotal, 0, ',', '.')); ?></span>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <div style="border-top:1px dashed #999; margin:10px 0;"></div>

        <div style="display:flex; justify-content:space-between; font-weight:700;">
            <span>TOTAL</span>
            <span>Rp <?php echo e(number_format($transaksi->total_harga, 0, ',', '.')); ?></span>
        </div>
        <?php
    $paymentMethods = [
        "tunai" => "TUNAI",
        "debit" => "DEBIT", 
        "qris" => "QRIS",
        "transfer_bank" => "TRANSFER BANK"
    ];
?>
        <div style="display:flex; justify-content:space-between; margin-top:4px;">
        <?php
            $paymentMethods = [
                "tunai" => "TUNAI",
                "debit" => "DEBIT",
                "qris" => "QRIS",
                "transfer_bank" => "TRANSFER BANK"
            ];
        ?>
            <span>Metode Bayar</span>
            <span><?php echo e($paymentMethods[$transaksi->metode_pembayaran] ?? strtoupper($transaksi->metode_pembayaran)); ?></span>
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
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pos-parfum-1.2\resources\views/kasir/struk/show.blade.php ENDPATH**/ ?>