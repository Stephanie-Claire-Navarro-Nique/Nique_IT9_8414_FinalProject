<?php $__env->startSection('title', 'Register Patient – TendeRushQ'); ?>
<?php $__env->startSection('content'); ?>

<h2 class="page-title" style="text-align:center;"><i class="fa-solid fa-user-plus"></i> Register Patient</h2>
<p class="page-sub" style="text-align:center;">Fill in the form to assign a queue number to a new patient.</p>

<?php if($errors->any()): ?>
<div class="alert-err"><ul><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div>
<?php endif; ?>

<div class="panel" style="max-width:450px;margin:0 auto;">
    <div class="panel-head"><h3><i class="fa-solid fa-pen-to-square"></i> Patient Details</h3></div>
    <div class="panel-body p24">
        <form method="POST" action="<?php echo e(route('patients.store')); ?>">
            <?php echo csrf_field(); ?>
            <div class="field">
                <label><i class="fa-solid fa-user fa-xs"></i> Full Name <span style="color:var(--muted);font-weight:400;">(optional)</span></label>
                <input type="text" name="name" placeholder="e.g. Juan Dela Cruz" value="<?php echo e(old('name')); ?>"/>
                <p class="hint">Letters only · minimum 2 characters</p>
            </div>
            <div class="field">
                <label><i class="fa-solid fa-venus-mars fa-xs"></i> Gender</label>
                <select name="gender">
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other / Prefer not to say</option>
                </select>
            </div>
            <div class="field">
                <label><i class="fa-solid fa-building fa-xs"></i> Department</label>
                <select name="dept_id">
                    <option value="">— Select Department —</option>
                    <?php $__currentLoopData = $depts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($d->id); ?>" <?php echo e(old('dept_id')==$d->id?'selected':''); ?>><?php echo e($d->code); ?> – <?php echo e($d->label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="btn-row">
                <button type="submit" class="btn-main"><i class="fa-solid fa-ticket"></i> Get Queue Number</button>
                <a href="<?php echo e(route('patients.index')); ?>" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dell\Desktop\laravel\Nique_TendeRushQ\resources\views\patients\create.blade.php ENDPATH**/ ?>