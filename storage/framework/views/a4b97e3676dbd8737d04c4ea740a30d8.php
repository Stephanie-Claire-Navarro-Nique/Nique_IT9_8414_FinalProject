<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>Your Queue – <?php echo e($patient->queue_no); ?></title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>"/>
<meta http-equiv="refresh" content="5"/>
<?php
    $deptColors = ['ER'=>'#e74c3c','OPD'=>'#2980b9','Pedia'=>'#27ae60'];
    $dc = $deptColors[$patient->department->code] ?? '#8e44ad';
?>
<style>
.patient-hero{background:<?php echo e($dc); ?>;border-radius:20px;padding:40px 24px;text-align:center;color:#fff;box-shadow:0 8px 32px <?php echo e($dc); ?>44;margin-bottom:24px;}
.pt-label{font-size:.85rem;text-transform:uppercase;letter-spacing:2px;opacity:.85;}
.pt-number{font-size:4.5rem;font-weight:900;line-height:1.1;}
.pt-status{display:inline-block;margin-top:10px;padding:5px 18px;border-radius:20px;font-size:.85rem;font-weight:700;background:rgba(255,255,255,.2);}
.info-box{background:var(--card);border-radius:16px;padding:24px;text-align:center;}
.info-val{font-size:2.5rem;font-weight:800;color:<?php echo e($dc); ?>;}
.refresh-note{font-size:.75rem;color:var(--muted);text-align:center;margin-top:16px;}
.ahead-badge{display:inline-block;background:<?php echo e($dc); ?>22;color:<?php echo e($dc); ?>;border-radius:12px;padding:6px 18px;font-size:.85rem;font-weight:700;margin-top:8px;}
</style>
</head>
<body class="app-page">

<header class="site-header auth-header">
    <div class="brand">Tende<em>RushQ</em></div>
    <span style="font-size:.8rem;color:var(--muted);padding-right:16px;">
        <i class="fa-solid fa-rotate fa-spin-pulse fa-xs"></i> Auto-refreshes every 5s
    </span>
</header>

<main class="main" style="max-width:480px;">
    <div class="patient-hero">
        <div class="pt-label">Your Queue Number</div>
        <div class="pt-number"><?php echo e($patient->queue_no); ?></div>
        <div class="pt-label" style="margin-top:6px;"><?php echo e($patient->department->label); ?></div>
        <div class="pt-status"><?php echo e($patient->status->name); ?></div>
    </div>

    <div class="info-box" style="margin-bottom:16px;">
        <p style="font-size:.8rem;color:var(--muted);text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">Now Serving</p>
        <div class="info-val"><?php echo e($currentNo); ?></div>
        <p style="font-size:.8rem;color:var(--muted);margin-top:4px;"><?php echo e($patient->department->code); ?> Department</p>
    </div>

    <?php if($patient->status->name === 'Waiting'): ?>
        <div class="info-box" style="margin-bottom:16px;">
            <p style="font-size:.8rem;color:var(--muted);text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">Ahead of You</p>
            <div class="info-val"><?php echo e($aheadCount); ?></div>
            <p style="font-size:.8rem;color:var(--muted);margin-top:4px;">patient<?php echo e($aheadCount !== 1 ? 's' : ''); ?> in queue</p>
        </div>
    <?php endif; ?>

    <?php if($patient->status->name === 'Served'): ?>
        <div class="alert-ok" style="text-align:center;">
            <i class="fa-solid fa-circle-check"></i> You have been served. Thank you for visiting!
        </div>
    <?php elseif($patient->status->name === 'Cancelled'): ?>
        <div class="alert-err" style="text-align:center;">
            Your number was skipped or cancelled. Please register again if needed.
        </div>
    <?php elseif($patient->status->name === 'In Progress'): ?>
        <div class="alert-ok" style="text-align:center;background:<?php echo e($dc); ?>18;border-color:<?php echo e($dc); ?>;">
            <i class="fa-solid fa-bell fa-shake"></i> <strong>Your turn!</strong> Please proceed to the <?php echo e($patient->department->code); ?> counter.
        </div>
    <?php else: ?>
        <div class="refresh-note"><i class="fa-solid fa-clock fa-xs"></i> Please wait — this page refreshes automatically every 5 seconds.</div>
    <?php endif; ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\Users\Dell\Desktop\laravel\Nique_TendeRushQ\resources\views\qr-codes\patient-view.blade.php ENDPATH**/ ?>