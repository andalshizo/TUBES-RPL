<?php $__env->startSection('title', 'Botol - BRZYLE Perfume'); ?>
<?php $__env->startSection('page_title', 'Ukuran Botol'); ?>
<?php $__env->startSection('search_placeholder', 'Cari ukuran botol...'); ?>

<?php $__env->startSection('content'); ?>
<div style="margin-bottom:24px;">
    <div style="font-size:24px; font-weight:600;">Koleksi Botol</div>
    <div style="color:var(--text-muted); font-size:14px;">Pilih ukuran botol yang dipakai untuk item yang akan ditambahkan ke keranjang.</div>
</div>

<div style="display:flex; gap:8px; margin-bottom:24px; flex-wrap:wrap;">
    <?php $__currentLoopData = [null => 'Semua', 'tersedia' => 'Tersedia', 'habis' => 'Habis']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('kasir.botol.index', array_filter(['search' => $search, 'status' => $val]))); ?>"
           style="padding:8px 20px; border-radius:9999px; font-size:13px; font-weight:600;
                  background:<?php echo e($status === $val ? 'var(--maroon)' : '#fff'); ?>;
                  color:<?php echo e($status === $val ? '#fff' : 'var(--text-muted)'); ?>;
                  border:1px solid <?php echo e($status === $val ? 'var(--maroon)' : 'var(--border)'); ?>;">
            <?php echo e($label); ?>

        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap:20px;">
    <?php $__empty_1 = true; $__currentLoopData = $botolList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php $aktif = $botolAktifId === $b->id_botol; ?>
        <div class="card" style="overflow:hidden; <?php echo e($aktif ? 'outline: 2px solid var(--maroon);' : ''); ?>">
            <div style="height:140px; background:linear-gradient(135deg, #F3F4F5, #E1E3E4); display:flex; align-items:center; justify-content:center; position:relative; border:1px solid var(--pink); overflow:hidden;">
                <?php if($b->foto): ?>
                    <img src="<?php echo e($b->foto_url); ?>" alt="Botol <?php echo e($b->ukuran_botol); ?>" style="width:100%; height:100%; object-fit:cover; display:block;">
                <?php else: ?>
                    <span style="font-size:32px; font-weight:700; color:var(--text-muted); opacity:0.5;"><?php echo e($b->ukuran_botol); ?></span>
                <?php endif; ?>
                <?php if($aktif): ?>
                    <span style="position:absolute; top:10px; right:10px; background:var(--maroon); color:#fff; font-size:10px; font-weight:700; padding:4px 10px; border-radius:9999px;">DIPILIH</span>
                <?php endif; ?>
            </div>
            <div style="padding:16px;">
                <div style="font-size:16px; font-weight:600; margin-bottom:4px;">Botol <?php echo e($b->ukuran_botol); ?></div>
                <div style="font-size:12px; color:var(--text-muted); margin-bottom:10px;">
                    <?php if($b->stok_botol > 0): ?>
                        Stok tersedia: <?php echo e($b->stok_botol); ?>

                    <?php else: ?>
                        <span style="color:#b3261e;">Stok habis</span>
                    <?php endif; ?>
                </div>
                <div style="font-size:17px; font-weight:700; color:var(--maroon); margin-bottom:12px;">
                    +Rp <?php echo e(number_format($b->harga_botol, 0, ',', '.')); ?>

                </div>

                <?php if($b->stok_botol > 0): ?>
                    <form method="POST" action="<?php echo e(route('kasir.botol.pilih', $b)); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="<?php echo e($aktif ? 'btn-outline' : 'btn-primary'); ?>" style="width:100%;">
                            <?php echo e($aktif ? 'Sedang Dipilih' : '+ Tambah ke Keranjang'); ?>

                        </button>
                    </form>
                <?php else: ?>
                    <button disabled style="width:100%; padding:10px; background:#E7E8E9; color:var(--text-muted); border:none; border-radius:8px; font-weight:600; font-size:14px;">
                        Stok Habis
                    </button>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p style="grid-column: 1 / -1; color:var(--text-muted); text-align:center; padding:40px 0;">Tidak ada botol ditemukan.</p>
    <?php endif; ?>
</div>

<div style="margin-top:24px;"><?php echo e($botolList->links()); ?></div>

<a href="<?php echo e(route('kasir.produk.index')); ?>" class="btn-primary" style="display:inline-block; margin-top:24px;">Lanjut Pilih Parfum &rarr;</a>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.kasir', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pos-parfum-1.2\resources\views/kasir/botol/index.blade.php ENDPATH**/ ?>