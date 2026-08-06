<?php echo csrf_field(); ?>
<?php if(isset($botol)): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

<div class="field">
    <label>Ukuran Botol</label>
    <input type="text" name="ukuran_botol" value="<?php echo e(old('ukuran_botol', $botol->ukuran_botol ?? '')); ?>" placeholder="mis. 30ml" required>
    <?php $__errorArgs = ['ukuran_botol'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="field-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<div class="field">
    <label>Harga Botol (Rp)</label>
    <input type="number" step="0.01" min="0" name="harga_botol" value="<?php echo e(old('harga_botol', $botol->harga_botol ?? '')); ?>" required>
    <?php $__errorArgs = ['harga_botol'];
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
    <input type="number" min="0" name="stok_botol" value="<?php echo e(old('stok_botol', $botol->stok_botol ?? 0)); ?>" required>
    <?php $__errorArgs = ['stok_botol'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="field-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<button type="submit" class="btn-primary">Simpan</button>
<a href="<?php echo e(route('admin.botol.index')); ?>" style="margin-left:12px; font-size:14px; color:var(--text-muted);">Batal</a>
<?php /**PATH C:\laragon\www\pos-parfum-1.1\resources\views/admin/botol/_form.blade.php ENDPATH**/ ?>