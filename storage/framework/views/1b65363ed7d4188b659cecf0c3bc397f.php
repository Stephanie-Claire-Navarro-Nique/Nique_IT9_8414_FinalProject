<?php $__env->startSection('title', 'Patient Queue – TendeRushQ'); ?>
<?php $__env->startSection('content'); ?>

<div class="page-header">
    <h2 class="page-title mb-0"><i class="fa-solid fa-table-list"></i> Patient Queue</h2>
    <a href="<?php echo e(route('patients.create')); ?>" class="btn-main"><i class="fa-solid fa-user-plus"></i> Register Patient</a>
</div>

<form class="search-bar" method="GET" action="<?php echo e(route('patients.index')); ?>">
    <input type="text" name="q" placeholder="Search by name or queue #..." value="<?php echo e($search); ?>"/>
    <select name="dept" style="padding:9px 14px;border-radius:10px;border:1.5px solid var(--border);background:var(--bg);color:var(--text);">
        <option value="">All Departments</option>
        <?php $__currentLoopData = $depts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($d->code); ?>" <?php echo e($deptFilter===$d->code ? 'selected' : ''); ?>><?php echo e($d->code); ?> – <?php echo e($d->label); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <button class="btn-search" type="submit"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
    <?php if($search || $deptFilter): ?> <a href="<?php echo e(route('patients.index')); ?>" class="btn-cancel">Clear</a> <?php endif; ?>
</form>

<div class="panel">
    <div class="panel-head">
        <h3><i class="fa-solid fa-table-list"></i> All Patients</h3>
        <span style="font-size:.8rem;color:var(--muted);"><?php echo e($patients->total()); ?> record(s)</span>
    </div>
    <div class="panel-body p0">
        <?php if($patients->isEmpty()): ?>
            <p class="no-data"><i class="fa-solid fa-inbox" style="font-size:2rem;display:block;margin-bottom:10px;opacity:.4;"></i>No patients found.</p>
        <?php else: ?>
        <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Queue #</th><th>Name</th><th>Gender</th>
                    <th>Dept</th><th>Time</th><th>Status</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $patients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td class="qno"><?php echo e($p->queue_no); ?></td>
                    <td><?php echo e($p->name ?: '—'); ?></td>
                    <td><?php echo e($p->gender); ?></td>
                    <td><span class="badge b-dept"><?php echo e($p->department->code); ?></span></td>
                    <td style="color:var(--muted);font-size:.82rem;"><?php echo e($p->created_at->format('Y-m-d H:i')); ?></td>
                    <td>
                        <?php
                            $sc = match($p->status->name) {
                                'Waiting'     => 'b-wait',
                                'Served'      => 'b-done',
                                'In Progress' => 'b-prog',
                                default       => 'b-cancel',
                            };
                        ?>
                        <div class="dropdown">
                            <span class="badge <?php echo e($sc); ?> dropdown-toggle" role="button"
                                  data-bs-toggle="dropdown"><?php echo e($p->status->name); ?></span>
                            <ul class="dropdown-menu">
                                <?php $__currentLoopData = \App\Models\Status::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li>
                                    <form method="POST" action="<?php echo e(route('patients.status', $p)); ?>">
                                        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                        <input type="hidden" name="status_id" value="<?php echo e($s->id); ?>"/>
                                        <button class="dropdown-item"><?php echo e($s->name); ?></button>
                                    </form>
                                </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    </td>
                    <td>
                        <div class="action-btns">
                            <a href="<?php echo e(route('patients.edit', $p)); ?>" class="btn-action btn-edit" title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <?php if(auth()->user()->isAdmin()): ?>
                            <form method="POST" action="<?php echo e(route('patients.destroy', $p)); ?>"
                                  onsubmit="return confirm('Delete this patient record?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="btn-action btn-del"><i class="fa-solid fa-trash"></i></button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
        </div>
        <div class="pagination"><?php echo e($patients->links()); ?></div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dell\Desktop\laravel\Nique_TendeRushQ\resources\views\patients\index.blade.php ENDPATH**/ ?>