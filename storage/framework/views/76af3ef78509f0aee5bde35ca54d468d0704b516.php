<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e(config('app.name', 'Hello Transport Bridge')); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/bridge.css')); ?>">
    <style>
        .form-error-box{
            margin: 0 0 16px;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid rgba(248,113,113,.35);
            background: rgba(248,113,113,.12);
            color: #ffd9d9;
            font-weight: 600;
        }
    </style>
</head>
<body data-open-modal="<?php echo e(session('open_modal')); ?>">
    <?php echo $__env->yieldContent('content'); ?>
    <script src="<?php echo e(asset('assets/js/bridge.js')); ?>"></script>
</body>
</html>
<?php /**PATH C:\laragon\www\bridge-site\resources\views/layouts/app.blade.php ENDPATH**/ ?>