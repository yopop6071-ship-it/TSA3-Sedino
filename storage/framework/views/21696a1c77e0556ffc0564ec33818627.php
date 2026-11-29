<?php $__env->startSection('title', 'Profile'); ?>

<?php $__env->startSection('content'); ?>
<h1>Profile</h1>

<p>Username: <?php echo e($user->username); ?></p>
<p>Full Name: <?php echo e($user->full_name); ?></p>
<p>Email: <?php echo e($user->email); ?></p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Acer\Desktop\laravel_sedino\tsa1-tasks-laravel\tsa1-tasks-laravel\resources\views/profile.blade.php ENDPATH**/ ?>