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

<div class="field">
    <label>Foto Botol</label>

    <div style="display:flex; align-items:center; gap:16px; margin-bottom:10px;">
        <div id="fotoPreviewBox"
             style="width:96px; height:96px; border-radius:10px; overflow:hidden; flex-shrink:0;
                    background:linear-gradient(135deg, #F3F4F5, #E1E3E4);
                    border:2px solid var(--pink); display:flex; align-items:center; justify-content:center;">
            <?php if(! empty($botol) && $botol->foto): ?>
                <img id="fotoPreviewImg" src="<?php echo e($botol->foto_url); ?>" alt="Foto Botol <?php echo e($botol->ukuran_botol); ?>"
                     style="width:100%; height:100%; object-fit:cover; display:block;">
            <?php else: ?>
                <img id="fotoPreviewImg" src="" alt="" style="width:100%; height:100%; object-fit:cover; display:none;">
                <span id="fotoPreviewLetter" style="font-size:16px; font-weight:700; color:var(--text-muted); opacity:0.6;">
                    <?php echo e($botol->ukuran_botol ?? '?'); ?>

                </span>
            <?php endif; ?>
        </div>

        <div style="flex:1;">
            <input type="file" name="foto" accept="image/png,image/jpeg,image/webp" id="fotoInput">
            <div style="font-size:12px; color:var(--text-muted); margin-top:4px;">JPG, PNG, atau WEBP, maks 2MB. Foto akan tampil di kotak pink saat kasir memilih botol.</div>
        </div>
    </div>

    <?php if(! empty($botol) && $botol->foto): ?>
        <label style="display:flex; align-items:center; gap:6px; font-size:13px; font-weight:500; color:var(--text-soft);">
            <input type="checkbox" name="hapus_foto" value="1" style="width:auto;">
            Hapus foto saat ini
        </label>
    <?php endif; ?>

    <?php $__errorArgs = ['foto'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="field-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<script>
    (function () {
        var input = document.getElementById('fotoInput');
        var img = document.getElementById('fotoPreviewImg');
        var letter = document.getElementById('fotoPreviewLetter');
        if (! input) return;

        input.addEventListener('change', function () {
            if (! input.files || ! input.files[0]) return;
            var reader = new FileReader();
            reader.onload = function (e) {
                img.src = e.target.result;
                img.style.display = 'block';
                if (letter) letter.style.display = 'none';
            };
            reader.readAsDataURL(input.files[0]);
        });
    })();
</script>

<button type="submit" class="btn-primary">Simpan</button>
<a href="<?php echo e(route('admin.botol.index')); ?>" style="margin-left:12px; font-size:14px; color:var(--text-muted);">Batal</a>
<?php /**PATH C:\laragon\www\pos-parfum-1.2\resources\views/admin/botol/_form.blade.php ENDPATH**/ ?>