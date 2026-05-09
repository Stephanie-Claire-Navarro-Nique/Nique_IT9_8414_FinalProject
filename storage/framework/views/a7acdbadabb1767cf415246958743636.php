<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>Register – <?php echo e($dept->code); ?> Queue</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>"/>
</head>
<body class="auth-page">
<div class="blob blob-1"></div><div class="blob blob-2"></div><div class="blob blob-3"></div>
<header class="site-header auth-header">
    <div class="brand">Tende<em>RushQ</em></div>
</header>
<div class="auth-wrap">
    <div class="gradient-bar"></div>
    <div class="auth-card">
        <div class="icon-wrap"><i class="fa-solid fa-hospital"></i></div>
        <h1 class="auth-title"><?php echo e($dept->code); ?> Queue</h1>
        <p class="auth-sub"><?php echo e($dept->label); ?> – Self Registration</p>

        <?php if($errors->any()): ?>
        <div class="alert-err"><ul><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('qr.register.store', $token)); ?>">
            <?php echo csrf_field(); ?>
            <div class="field">
                <label><i class="fa-solid fa-user fa-xs"></i> First Name <span style="color:var(--muted);font-weight:400;">(optional)</span></label>
                <input type="text" name="fname" placeholder="e.g. Juan" value="<?php echo e(old('fname')); ?>"/>
            </div>
            <div class="field">
                <label>Last Name <span style="color:var(--muted);font-weight:400;">(optional)</span></label>
                <input type="text" name="lname" placeholder="e.g. Dela Cruz" value="<?php echo e(old('lname')); ?>"/>
            </div>
            <div class="field">
                <label><i class="fa-solid fa-venus-mars fa-xs"></i> Gender</label>
                <select name="gender">
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other / Prefer not to say</option>
                </select>
            </div>
            <button type="submit" class="btn-main"><i class="fa-solid fa-ticket"></i> Get Queue Number</button>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH C:\Users\Dell\Desktop\laravel\Nique_TendeRushQ\resources\views/qr-codes/register.blade.php ENDPATH**/ ?>