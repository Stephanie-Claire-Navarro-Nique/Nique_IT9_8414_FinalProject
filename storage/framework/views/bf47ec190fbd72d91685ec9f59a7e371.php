<?php $__env->startSection('title', 'Edit Staff – TendeRushQ'); ?>
<?php $__env->startSection('content'); ?>

<h2 class="page-title" style="text-align:center;"><i class="fa-solid fa-user-pen"></i> Edit Staff Account</h2>

<?php if($errors->any()): ?>
<div class="alert-err"><ul><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div>
<?php endif; ?>

<div class="panel" style="max-width:560px;margin:0 auto;">
    <div class="panel-head"><h3><i class="fa-solid fa-user"></i> <?php echo e($staff->full_name); ?></h3></div>
    <div class="panel-body p24">
        <form method="POST" action="<?php echo e(route('staff.update', $staff)); ?>">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>

            
            <div style="display:flex;gap:12px;">
                <div class="field" style="flex:1;">
                    <label><i class="fa-solid fa-user fa-xs"></i> First Name</label>
                    <input type="text" name="fname" value="<?php echo e(old('fname', $staff->fname)); ?>" required/>
                </div>
                <div class="field" style="flex:1;">
                    <label>Last Name</label>
                    <input type="text" name="lname" value="<?php echo e(old('lname', $staff->lname)); ?>" required/>
                </div>
            </div>

            
            <div class="field">
                <label>Middle Name &nbsp;<span style="font-size:.75rem;color:var(--muted);font-weight:400;">(optional)</span></label>
                <input type="text" name="mname" value="<?php echo e(old('mname', $staff->mname)); ?>"/>
            </div>

            <div class="field">
                <label><i class="fa-solid fa-envelope fa-xs"></i> Email</label>
                <input type="email" name="email" value="<?php echo e(old('email', $staff->email)); ?>" required/>
            </div>
            <div class="field">
                <label><i class="fa-solid fa-venus-mars fa-xs"></i> Gender</label>
                <select name="gender">
                    <option value="Male"   <?php echo e(old('gender', $staff->gender)==='Male'   ? 'selected' : ''); ?>>Male</option>
                    <option value="Female" <?php echo e(old('gender', $staff->gender)==='Female' ? 'selected' : ''); ?>>Female</option>
                    <option value="Other"  <?php echo e(old('gender', $staff->gender)==='Other'  ? 'selected' : ''); ?>>Other</option>
                </select>
            </div>
            <div class="field">
                <label><i class="fa-solid fa-building fa-xs"></i> Department</label>
                <select name="dept_id" required>
                    <option value="">— No Department —</option>
                    <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($d->id); ?>" <?php echo e(old('dept_id', $staff->dept_id)==$d->id ? 'selected' : ''); ?>><?php echo e($d->code); ?> – <?php echo e($d->label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="field">
                <label><i class="fa-solid fa-lock fa-xs"></i> New Password
                    <span style="font-size:.75rem;color:var(--muted);font-weight:400;">(leave blank to keep current)</span>
                </label>
                <input type="password" name="password" placeholder="Enter new password"/>
            </div>
            <div class="btn-row">
                <button type="submit" class="btn-main"><i class="fa-solid fa-floppy-disk"></i> Save Changes</button>
                <a href="<?php echo e(route('staff.index')); ?>" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dell\Desktop\laravel\Nique_TendeRushQ\resources\views/staff/edit.blade.php ENDPATH**/ ?>