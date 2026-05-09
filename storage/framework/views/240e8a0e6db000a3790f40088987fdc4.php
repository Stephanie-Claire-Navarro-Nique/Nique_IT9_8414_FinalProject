<?php $__env->startSection('title', 'Add Staff – TendeRushQ'); ?>
<?php $__env->startSection('content'); ?>

<h2 class="page-title" style="text-align:center;"><i class="fa-solid fa-user-plus"></i> Add New Staff</h2>

<?php if($errors->any()): ?>
<div class="alert-err"><ul><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div>
<?php endif; ?>

<div class="panel" style="max-width:480px;margin:0 auto;">
    <div class="panel-head"><h3><i class="fa-solid fa-users"></i> New Staff Account</h3></div>
    <div class="panel-body p24">
        <form method="POST" action="<?php echo e(route('staff.store')); ?>">
            <?php echo csrf_field(); ?>
            <div class="field">
                <label><i class="fa-solid fa-user fa-xs"></i> Full Name</label>
                <input type="text" name="name" placeholder="e.g. Maria Santos" value="<?php echo e(old('name')); ?>"/>
                <p class="hint">Letters only · minimum 3 characters</p>
            </div>
            <div class="field">
                <label><i class="fa-solid fa-envelope fa-xs"></i> Email Address</label>
                <input type="email" name="email" placeholder="staff@hospital.com" value="<?php echo e(old('email')); ?>"/>
            </div>
            <div class="field">
                <label><i class="fa-solid fa-building fa-xs"></i> Department</label>
                <select name="dept_id">
                    <option value="">— No Department Assigned —</option>
                    <?php $__currentLoopData = $depts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($d->id); ?>" <?php echo e(old('dept_id')==$d->id?'selected':''); ?>><?php echo e($d->code); ?> – <?php echo e($d->label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="field">
                <label><i class="fa-solid fa-lock fa-xs"></i> Password</label>
                <input type="password" name="password" placeholder="Minimum 6 characters"/>
            </div>
            <div class="field">
                <label><i class="fa-solid fa-shield-halved fa-xs"></i> Confirm Password</label>
                <input type="password" name="password_confirmation" placeholder="Repeat password"/>
            </div>
            <div class="btn-row">
                <button type="submit" class="btn-main"><i class="fa-solid fa-user-plus"></i> Create Staff</button>
                <a href="<?php echo e(route('staff.index')); ?>" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dell\Desktop\laravel\Nique_TendeRushQ\resources\views\staff\create.blade.php ENDPATH**/ ?>