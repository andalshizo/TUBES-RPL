<?php echo csrf_field(); ?>
<?php if(isset($parfum)): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

<div class="field">
    <label>Nama Parfum</label>
    <input type="text" name="nama_parfum" value="<?php echo e(old('nama_parfum', $parfum->nama_parfum ?? '')); ?>" required>
    <?php $__errorArgs = ['nama_parfum'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="field-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<div class="field">
    <label>Kategori Aroma</label>
    <input type="text" name="kategori_aroma" value="<?php echo e(old('kategori_aroma', $parfum->kategori_aroma ?? '')); ?>" placeholder="mis. Floral, Woody, Citrus">
    <?php $__errorArgs = ['kategori_aroma'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="field-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<div class="field">
    <label>Harga (Rp)</label>
    <input type="number" step="0.01" min="0" name="harga" value="<?php echo e(old('harga', $parfum->harga ?? '')); ?>" required>
    <?php $__errorArgs = ['harga'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="field-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<div class="field">
    <label>Stok</label>
    <input type="number" min="0" name="stok_parfum" value="<?php echo e(old('stok_parfum', $parfum->stok_parfum ?? 0)); ?>" required>
    <?php $__errorArgs = ['stok_parfum'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="field-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<button type="submit" class="btn-primary">Simpan</button>
<a href="<?php echo e(route('admin.parfum.index')); ?>" style="margin-left:12px; font-size:14px; color:var(--text-muted);">Batal</a>
<?php /**PATH C:\laragon\www\pos-parfum-1.1\resources\views/admin/parfum/_form.blade.php ENDPATH**/ ?>