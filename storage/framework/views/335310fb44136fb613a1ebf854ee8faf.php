<?php $__env->startSection('title', 'Edit Botol'); ?>
<?php $__env->startSection('page_title', 'Edit Botol'); ?>

<?php $__env->startSection('content'); ?>
<div class="card" style="max-width:480px; padding:28px;">
    <div style="font-size:20px; font-weight:600; margin-bottom:20px;">Edit Botol</div>
    <form method="POST" action="<?php echo e(route('admin.botol.update', $botol)); ?>" enctype="multipart/form-data">
        <?php echo $__env->make('admin.botol._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pos-parfum-1.2\resources\views/admin/botol/edit.blade.php ENDPATH**/ ?>