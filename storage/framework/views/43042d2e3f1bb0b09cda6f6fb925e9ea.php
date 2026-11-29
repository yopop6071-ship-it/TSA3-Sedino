<!DOCTYPE html>
<html>
<head>
    <title><?php echo $__env->yieldContent('title'); ?></title>
</head>
<body>
    <a href="<?php echo e(route('welcome')); ?>">Welcome</a>
    <a href="<?php echo e(route('tasks')); ?>">Tasks</a>
    <a href="<?php echo e(route('profile')); ?>">Profile</a>
    <a href="<?php echo e(route('about')); ?>">About</a>
    <hr>

    <?php echo $__env->yieldContent('content'); ?>
</body>
</html>
<?php /**PATH C:\Users\Acer\Desktop\laravel_sedino\tsa1-tasks-laravel\tsa1-tasks-laravel\resources\views/layouts/app.blade.php ENDPATH**/ ?>