<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>Queue Registered – TendeRushQ</title>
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
    <div class="auth-card" style="text-align:center;">
        <div class="icon-wrap" style="background:linear-gradient(135deg,#27ae60,#1e8449);"><i class="fa-solid fa-circle-check"></i></div>
        <h1 class="auth-title">You're in the Queue!</h1>
        <p class="auth-sub"><?php echo e($dept->label); ?></p>
        <div style="font-size:4rem;font-weight:900;color:#27ae60;letter-spacing:-2px;margin:16px 0;"><?php echo e($qno); ?></div>
        <p style="font-size:.88rem;color:var(--muted);">Please wait for your number to be called.</p>
    </div>
</div>
</body>
</html>
<?php /**PATH C:\Users\Dell\Desktop\laravel\Nique_TendeRushQ\resources\views\qr-codes\registered.blade.php ENDPATH**/ ?>