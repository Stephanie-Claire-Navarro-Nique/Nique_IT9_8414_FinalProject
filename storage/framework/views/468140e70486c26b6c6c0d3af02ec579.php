<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
    <title><?php echo $__env->yieldContent('title', 'TendeRushQ'); ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>"/>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="app-page">

<?php
    $isAdmin = Auth::guard('admin')->check();
    $isStaff = Auth::guard('staff')->check();
    $authUser = $isAdmin ? Auth::guard('admin')->user() : Auth::guard('staff')->user();
?>

<header class="site-header">
    <div class="brand">Tende<em>RushQ</em></div>
    <nav class="d-flex align-items-center gap-2 flex-wrap">
        <span class="nav-user">Hello, <strong><?php echo e($authUser->full_name); ?></strong>
            <?php if($isAdmin): ?>
                <span class="badge bg-danger ms-1" style="font-size:.65rem;">Admin</span>
            <?php else: ?>
                <span class="badge ms-1" style="font-size:.65rem;background:<?php echo e($authUser->department?->code ? '#2980b9' : '#888'); ?>;">
                    <?php echo e($authUser->department?->code ?? 'Staff'); ?>

                </span>
            <?php endif; ?>
        </span>

        <?php if($isAdmin): ?>
            <a href="<?php echo e(route('dashboard')); ?>" class="nav-btn <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                <i class="fa-solid fa-gauge-high"></i> Dashboard
            </a>
            <a href="<?php echo e(route('staff.index')); ?>" class="nav-btn <?php echo e(request()->routeIs('staff.*') && !request()->routeIs('staff.queue') ? 'active' : ''); ?>">
                <i class="fa-solid fa-users"></i> Staffs
            </a>
            <a href="<?php echo e(route('qr.index')); ?>" class="nav-btn <?php echo e(request()->routeIs('qr.*') ? 'active' : ''); ?>">
                <i class="fa-solid fa-qrcode"></i> QR Codes
            </a>
            <a href="<?php echo e(route('report.index')); ?>" class="nav-btn <?php echo e(request()->routeIs('report.*') ? 'active' : ''); ?>">
                <i class="fa-solid fa-file-lines"></i> Report
            </a>
            <a href="<?php echo e(route('profile.edit')); ?>" class="nav-btn <?php echo e(request()->routeIs('profile.*') ? 'active' : ''); ?>">
                <i class="fa-solid fa-user-shield"></i> Profile
            </a>
        <?php else: ?>
            <a href="<?php echo e(route('staff.queue')); ?>" class="nav-btn <?php echo e(request()->routeIs('staff.queue') ? 'active' : ''); ?>">
                <i class="fa-solid fa-gauge-high"></i> Dashboard
            </a>
            <a href="<?php echo e(route('profile.edit')); ?>" class="nav-btn <?php echo e(request()->routeIs('profile.*') ? 'active' : ''); ?>">
                <i class="fa-solid fa-user"></i> Profile
            </a>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('logout')); ?>" class="d-inline">
            <?php echo csrf_field(); ?>
            <button type="submit" class="nav-btn danger" style="border:none;background:none;cursor:pointer;">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </button>
        </form>
    </nav>
</header>

<main class="main">
    <?php if(session('success')): ?>
        <div class="alert-ok"><i class="fa-solid fa-circle-check"></i> <?php echo session('success'); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert-err"><?php echo e(session('error')); ?></div>
    <?php endif; ?>
    <?php echo $__env->yieldContent('content'); ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\Dell\Desktop\laravel\Nique_TendeRushQ\resources\views/layouts/app.blade.php ENDPATH**/ ?>