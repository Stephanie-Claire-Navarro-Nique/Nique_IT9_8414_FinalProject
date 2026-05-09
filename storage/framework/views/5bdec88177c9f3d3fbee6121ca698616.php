<?php $__env->startSection('title', 'Manage Staff – TendeRushQ'); ?>
<?php $__env->startSection('content'); ?>

<div class="page-header">
    <h2 class="page-title mb-0"><i class="fa-solid fa-users"></i> Staff Accounts</h2>
    <a href="<?php echo e(route('staff.create')); ?>" class="btn-main"><i class="fa-solid fa-user-plus"></i> Add Staff</a>
</div>

<form class="search-bar" method="GET" action="<?php echo e(route('staff.index')); ?>">
    <input type="text" name="q" placeholder="Search by name or email..." value="<?php echo e($search); ?>"/>
    <button class="btn-search" type="submit"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
    <?php if($search): ?> <a href="<?php echo e(route('staff.index')); ?>" class="btn-cancel">Clear</a> <?php endif; ?>
</form>

<div class="panel">
    <div class="panel-head">
        <h3><i class="fa-solid fa-users"></i> Staff Users</h3>
        <span style="font-size:.8rem;color:var(--muted);"><?php echo e($staff->total()); ?> record(s)</span>
    </div>
    <div class="panel-body p0">
        <div class="table-wrap">
        <table>
            <thead>
                <tr><th>#</th><th>Name</th><th>Email</th><th>Department</th><th>Registered</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $staff; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($staff->firstItem() + $i); ?></td>
                    <td><?php echo e($s->full_name); ?></td>
                    <td><?php echo e($s->email); ?></td>
                    <td>
                        <?php if($s->department): ?>
                            <span class="badge b-dept"><?php echo e($s->department->code); ?></span>
                            <span style="font-size:.8rem;color:var(--muted);margin-left:4px;"><?php echo e($s->department->label); ?></span>
                        <?php else: ?>
                            <span style="color:var(--muted);font-size:.82rem;">—</span>
                        <?php endif; ?>
                    </td>
                    <td style="font-size:.82rem;color:var(--muted);"><?php echo e($s->created_at ? \Carbon\Carbon::parse($s->created_at)->format('Y-m-d') : '—'); ?></td>
                    <td>
                        <div class="action-btns">
                            <a href="<?php echo e(route('staff.edit', $s)); ?>" class="btn-action btn-edit"><i class="fa-solid fa-pen"></i></a>
                            <form method="POST" action="<?php echo e(route('staff.destroy', $s)); ?>"
                                  onsubmit="return confirm('Delete <?php echo e($s->full_name); ?>?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="btn-action btn-del"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
        </div>
        <div class="pagination"><?php echo e($staff->links()); ?></div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dell\Desktop\laravel\Nique_TendeRushQ\resources\views/staff/index.blade.php ENDPATH**/ ?>