<?php $__env->startSection('title', 'Login – TendeRushQ'); ?>
<?php $__env->startSection('auth-title', 'Welcome Back'); ?>
<?php $__env->startSection('auth-sub', 'Login to the Hospital Queue Portal'); ?>

<?php $__env->startSection('content'); ?>

    
    <?php if (isset($component)) { $__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth-session-status','data' => ['class' => 'mb-4','status' => session('status')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth-session-status'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'mb-4','status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(session('status'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5)): ?>
<?php $attributes = $__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5; ?>
<?php unset($__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5)): ?>
<?php $component = $__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5; ?>
<?php unset($__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5); ?>
<?php endif; ?>

    
    <?php if($errors->any()): ?>
        <div class="alert-err">
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('login')); ?>">
        <?php echo csrf_field(); ?>

        <div class="field">
            <label for="email">
                <i class="fa-solid fa-envelope fa-xs"></i> Email Address
            </label>
            <input
                id="email"
                type="email"
                name="email"
                placeholder="you@hospital.com"
                value="<?php echo e(old('email')); ?>"
                required
                autofocus
                autocomplete="username"
            />
        </div>

        <div class="field">
            <label for="password">
                <i class="fa-solid fa-lock fa-xs"></i> Password
            </label>
            <input
                id="password"
                type="password"
                name="password"
                placeholder="Your password"
                required
                autocomplete="current-password"
            />
        </div>

        <div class="check-row">
            <input type="checkbox" name="remember" id="remember"/>
            <label for="remember">Remember me</label>
        </div>

        <button type="submit" class="btn-main">
            Login <i class="fa-solid fa-arrow-right-to-bracket"></i>
        </button>
    </form>

    
    <div style="margin-top:20px;border-top:1px solid var(--border);padding-top:14px;">
        <p style="font-size:.7rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.6px;margin-bottom:8px;">
            <i class="fa-solid fa-circle-info fa-xs"></i> &nbsp;Demo Credentials
        </p>
        <table style="width:100%;border-collapse:collapse;font-size:.72rem;color:var(--text);line-height:1.8;">
            <thead>
                <tr style="color:var(--muted);font-size:.65rem;text-transform:uppercase;letter-spacing:.4px;border-bottom:1px solid var(--border);">
                    <th style="text-align:left;padding-bottom:4px;font-weight:600;">Role</th>
                    <th style="text-align:left;padding-bottom:4px;font-weight:600;">Email</th>
                    <th style="text-align:left;padding-bottom:4px;font-weight:600;">Password</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="padding-right:8px;white-space:nowrap;">
                        <span style="background:#e74c3c;color:#fff;border-radius:4px;padding:1px 5px;font-size:.65rem;font-weight:700;">Admin</span>
                    </td>
                    <td style="font-family:monospace;font-size:.7rem;padding-right:8px;">admin@tenderushq.com</td>
                    <td style="font-family:monospace;font-size:.7rem;">password</td>
                </tr>
                <tr>
                    <td>
                        <span style="background:#e74c3c;color:#fff;border-radius:4px;padding:1px 5px;font-size:.65rem;font-weight:700;">ER</span>
                    </td>
                    <td style="font-family:monospace;font-size:.7rem;padding-right:8px;">ana.mendoza@tenderushq.com</td>
                    <td style="font-family:monospace;font-size:.7rem;">password123</td>
                </tr>
                <tr>
                    <td>
                        <span style="background:#2980b9;color:#fff;border-radius:4px;padding:1px 5px;font-size:.65rem;font-weight:700;">OPD</span>
                    </td>
                    <td style="font-family:monospace;font-size:.7rem;padding-right:8px;">ramon.aquino@tenderushq.com</td>
                    <td style="font-family:monospace;font-size:.7rem;">password123</td>
                </tr>
                <tr>
                    <td>
                        <span style="background:#27ae60;color:#fff;border-radius:4px;padding:1px 5px;font-size:.65rem;font-weight:700;">Pedia</span>
                    </td>
                    <td style="font-family:monospace;font-size:.7rem;padding-right:8px;">rosa.espinosa@tenderushq.com</td>
                    <td style="font-family:monospace;font-size:.7rem;">password123</td>
                </tr>
            </tbody>
        </table>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dell\Desktop\laravel\Nique_TendeRushQ\resources\views/auth/login.blade.php ENDPATH**/ ?>