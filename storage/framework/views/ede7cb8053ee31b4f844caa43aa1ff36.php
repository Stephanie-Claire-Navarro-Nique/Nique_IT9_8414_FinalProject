<?php $__env->startSection('title', 'Edit Patient – TendeRushQ'); ?>
<?php $__env->startSection('content'); ?>

<h2 class="page-title" style="text-align:center;"><i class="fa-solid fa-pen-to-square"></i> Edit Patient</h2>

<?php if($errors->any()): ?>
<div class="alert-err"><ul><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div>
<?php endif; ?>

<div class="panel" style="max-width:450px;margin:0 auto;">
    <div class="panel-head"><h3><i class="fa-solid fa-pen-to-square"></i> Patient Details</h3></div>
    <div class="panel-body p24">
        <form method="POST" action="<?php echo e(route('patients.update', $patient)); ?>">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
            <div class="field">
                <label><i class="fa-solid fa-hashtag fa-xs"></i> Queue Number <span style="font-size:.75rem;color:var(--muted);font-weight:400;">(auto-generated)</span></label>
                <input type="text" value="<?php echo e($patient->queue_no); ?>" readonly style="opacity:.7;cursor:not-allowed;"/>
            </div>
            <div class="field">
                <label><i class="fa-solid fa-user fa-xs"></i> Full Name</label>
                <input type="text" name="name" value="<?php echo e(old('name', $patient->name)); ?>"/>
            </div>
            <div class="field">
                <label><i class="fa-solid fa-venus-mars fa-xs"></i> Gender</label>
                <select name="gender">
                    <?php $__currentLoopData = ['Male','Female','Other']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($g); ?>" <?php echo e(old('gender', $patient->gender)===$g?'selected':''); ?>><?php echo e($g); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="field">
                <label><i class="fa-solid fa-building fa-xs"></i> Department <span style="font-size:.75rem;color:var(--muted);font-weight:400;">(cannot be changed)</span></label>
                <input type="text" value="<?php echo e($patient->department->code); ?> – <?php echo e($patient->department->label); ?>" readonly style="opacity:.7;cursor:not-allowed;"/>
            </div>
            <div class="field">
                <label><i class="fa-solid fa-circle-dot fa-xs"></i> Status</label>
                <select name="status_id">
                    <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($s->id); ?>" <?php echo e(old('status_id',$patient->status_id)==$s->id?'selected':''); ?>><?php echo e($s->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="btn-row">
                <button type="submit" class="btn-main"><i class="fa-solid fa-floppy-disk"></i> Save Changes</button>
                <a href="<?php echo e(route('patients.index')); ?>" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dell\Desktop\laravel\Nique_TendeRushQ\resources\views\patients\edit.blade.php ENDPATH**/ ?>