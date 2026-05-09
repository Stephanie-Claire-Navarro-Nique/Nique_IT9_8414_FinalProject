<?php $__env->startSection('title', 'Profile – TendeRushQ'); ?>
<?php $__env->startSection('content'); ?>

<h2 class="page-title"><i class="fa-solid fa-<?php echo e($user->isAdmin() ? 'user-shield' : 'user'); ?>"></i>
    <?php echo e($user->isAdmin() ? 'Admin Profile' : 'My Profile'); ?>

</h2>

<?php if(session('success')): ?>
    <div class="alert-ok"><i class="fa-solid fa-circle-check"></i> <?php echo e(session('success')); ?></div>
<?php endif; ?>
<?php if($errors->any()): ?>
    <div class="alert-err"><ul><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div>
<?php endif; ?>

<div class="profile-grid">
    <div class="panel profile-card">
        <div class="profile-banner"></div>
        <div class="profile-card-body">
            <div class="profile-avatar"><i class="fa-solid fa-<?php echo e($user->isAdmin() ? 'user-shield' : 'user'); ?>"></i></div>
            <h3 class="profile-name"><?php echo e($user->name); ?></h3>
            <p class="profile-email"><?php echo e($user->email); ?></p>
            <span class="badge <?php echo e($user->isAdmin() ? 'bg-danger' : 'bg-secondary'); ?>" style="font-size:.78rem;padding:5px 14px;">
                <?php echo e(ucfirst($user->role)); ?>

            </span>
            <div class="profile-meta">
                <div class="profile-meta-row">
                    <span><i class="fa-solid fa-calendar fa-xs"></i> Member Since</span>
                    <strong><?php echo e($user->created_at->format('F j, Y')); ?></strong>
                </div>
            </div>
        </div>
    </div>

    <div class="profile-right">
        <div class="panel" style="margin-bottom:20px;">
            <div class="panel-head"><h3><i class="fa-solid fa-pen-to-square"></i> Edit Profile</h3></div>
            <div class="panel-body p24">
                <form method="POST" action="<?php echo e(route('profile.update')); ?>">
                    <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                    <div class="field">
                        <label><i class="fa-solid fa-user fa-xs"></i> Full Name</label>
                        <input type="text" name="name" value="<?php echo e(old('name', $user->name)); ?>"/>
                    </div>
                    <div class="field">
                        <label><i class="fa-solid fa-envelope fa-xs"></i> Email Address</label>
                        <input type="email" name="email" value="<?php echo e(old('email', $user->email)); ?>"/>
                    </div>
                    <div class="field">
                        <label><i class="fa-solid fa-lock fa-xs"></i> New Password
                            <span style="font-size:.75rem;color:var(--muted);font-weight:400;">(leave blank to keep current)</span>
                        </label>
                        <input type="password" name="password" placeholder="Enter new password"/>
                    </div>
                    <div class="field">
                        <label><i class="fa-solid fa-shield-halved fa-xs"></i> Confirm New Password</label>
                        <input type="password" name="password_confirmation" placeholder="Repeat new password"/>
                    </div>
                    <div class="btn-row">
                        <button type="submit" class="btn-main"><i class="fa-solid fa-floppy-disk"></i> Save Changes</button>
                    </div>
                </form>
            </div>
        </div>

        <?php if(auth()->user()->isAdmin()): ?>
        <div class="panel danger-zone">
            <div class="panel-head"><h3 style="color:#c0304a;"><i class="fa-solid fa-triangle-exclamation"></i> Danger Zone</h3></div>
            <div class="panel-body p24">
                <p style="font-size:.88rem;color:var(--muted);margin-bottom:16px;">
                    Permanently delete your account. This action <strong>cannot be undone</strong>.
                </p>
                <form method="POST" action="<?php echo e(route('profile.destroy')); ?>"
                      onsubmit="return confirm('Are you sure? This will permanently delete your account.')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn-danger-full"><i class="fa-solid fa-trash"></i> Delete My Account</button>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dell\Desktop\laravel\Nique_TendeRushQ\resources\views\profile\edit.blade.php ENDPATH**/ ?>