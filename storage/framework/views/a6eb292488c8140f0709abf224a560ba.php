<?php $__env->startSection('title', 'Archive – TendeRushQ'); ?>
<?php $__env->startSection('content'); ?>

<div class="page-header">
    <h2 class="page-title mb-0"><i class="fa-solid fa-box-archive"></i> Archive</h2>
    <?php if($totalCount > 0): ?>
    <form method="POST" action="<?php echo e(route('archive.destroyAll')); ?>"
          onsubmit="return confirm('Delete ALL archive records permanently?');">
        <?php echo csrf_field(); ?>
        <button type="submit" class="btn-danger-full" style="max-width:180px;font-size:.82rem;padding:8px 16px;">
            <i class="fa-solid fa-trash"></i> Delete All Records
        </button>
    </form>
    <?php endif; ?>
</div>

<?php if(session('success')): ?>
    <div class="alert-ok"><i class="fa-solid fa-circle-check"></i> <?php echo e(session('success')); ?></div>
<?php endif; ?>


<form method="GET" action="<?php echo e(route('archive.index')); ?>" class="panel" style="margin-bottom:20px;">
    <div class="panel-head"><h3><i class="fa-solid fa-filter"></i> Filter Records</h3></div>
    <div class="panel-body p24">
        <div style="display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end;">
            <div style="flex:1;min-width:160px;">
                <label style="font-size:.75rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;">Search</label>
                <input type="text" name="q" placeholder="Queue # or Name" value="<?php echo e($search); ?>"
                    style="width:100%;padding:9px 12px;border-radius:10px;border:1.5px solid var(--border);background:var(--bg);color:var(--text);margin-top:4px;"/>
            </div>
            <div style="flex:1;min-width:140px;">
                <label style="font-size:.75rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;">Department</label>
                <select name="dept" style="width:100%;padding:9px 12px;border-radius:10px;border:1.5px solid var(--border);background:var(--bg);color:var(--text);margin-top:4px;">
                    <option value="">All</option>
                    <?php $__currentLoopData = $depts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($d->code); ?>" <?php echo e($deptFilter===$d->code ? 'selected' : ''); ?>><?php echo e($d->code); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div style="flex:1;min-width:140px;">
                <label style="font-size:.75rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;">Status</label>
                <select name="status" style="width:100%;padding:9px 12px;border-radius:10px;border:1.5px solid var(--border);background:var(--bg);color:var(--text);margin-top:4px;">
                    <option value="">All</option>
                    <option value="Served"    <?php echo e($statusFilter==='Served'    ? 'selected' : ''); ?>>Served</option>
                    <option value="Cancelled" <?php echo e($statusFilter==='Cancelled' ? 'selected' : ''); ?>>Cancelled</option>
                </select>
            </div>
            <div style="flex:1;min-width:160px;">
                <label style="font-size:.75rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;">Date</label>
                <select name="date" style="width:100%;padding:9px 12px;border-radius:10px;border:1.5px solid var(--border);background:var(--bg);color:var(--text);margin-top:4px;">
                    <option value="">All Dates</option>
                    <?php $__currentLoopData = $dates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($dt); ?>" <?php echo e($dateFilter===$dt ? 'selected' : ''); ?>><?php echo e($dt); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div style="display:flex;gap:8px;">
                <button type="submit" class="btn-search"><i class="fa-solid fa-magnifying-glass"></i> Filter</button>
                <a href="<?php echo e(route('archive.index')); ?>" class="btn-cancel">Clear</a>
            </div>
        </div>
    </div>
</form>

<div class="panel">
    <div class="panel-head">
        <h3><i class="fa-solid fa-table-list"></i> Archived Records</h3>
        <span style="font-size:.8rem;color:var(--muted);"><?php echo e($records->total()); ?> record(s)</span>
    </div>
    <div class="panel-body p0">
        <?php if($records->isEmpty()): ?>
            <p class="no-data"><i class="fa-solid fa-box-archive" style="font-size:2rem;display:block;margin-bottom:10px;opacity:.4;"></i>No archived records found.</p>
        <?php else: ?>

        
        <div style="max-height:480px;overflow-y:auto;border-radius:0 0 16px 16px;">
            <table style="width:100%;border-collapse:collapse;">
                <thead style="position:sticky;top:0;z-index:2;background:var(--card);">
                    <tr>
                        <th style="padding:10px 14px;text-align:left;font-size:.78rem;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid var(--border);">Queue #</th>
                        <th style="padding:10px 14px;text-align:left;font-size:.78rem;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid var(--border);">Name</th>
                        <th style="padding:10px 14px;text-align:left;font-size:.78rem;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid var(--border);">Gender</th>
                        <th style="padding:10px 14px;text-align:left;font-size:.78rem;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid var(--border);">Dept</th>
                        <th style="padding:10px 14px;text-align:left;font-size:.78rem;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid var(--border);">Final Status</th>
                        <th style="padding:10px 14px;text-align:left;font-size:.78rem;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid var(--border);">Archived On</th>
                        <th style="padding:10px 14px;text-align:left;font-size:.78rem;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;border-bottom:1.5px solid var(--border);">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php $__currentLoopData = $records; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $sc = $r->final_status === 'Served' ? 'b-done' : 'b-cancel'; ?>
                <tr style="border-bottom:1px solid var(--border);transition:background .15s;">
                    <td class="qno" style="padding:10px 14px;"><?php echo e($r->queue_no); ?></td>
                    <td style="padding:10px 14px;"><?php echo e($r->name ?: '—'); ?></td>
                    <td style="padding:10px 14px;font-size:.85rem;"><?php echo e($r->gender); ?></td>
                    <td style="padding:10px 14px;"><span class="badge b-dept"><?php echo e($r->department->code); ?></span></td>
                    <td style="padding:10px 14px;"><span class="badge <?php echo e($sc); ?>"><?php echo e($r->final_status); ?></span></td>
                    <td style="padding:10px 14px;font-size:.8rem;color:var(--muted);"><?php echo e($r->archived_at); ?></td>
                    <td style="padding:10px 14px;">
                        <form method="POST" action="<?php echo e(route('archive.destroy')); ?>" style="display:inline;"
                              onsubmit="return confirm('Permanently delete this record?');">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="archive_id" value="<?php echo e($r->id); ?>"/>
                            <button type="submit" class="btn-action btn-del" title="Delete">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>

        
        <?php if($records->hasPages()): ?>
        <div style="padding:12px 20px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;border-top:1px solid var(--border);">
            <span style="font-size:.8rem;color:var(--muted);">
                Showing <?php echo e($records->firstItem()); ?>–<?php echo e($records->lastItem()); ?> of <?php echo e($records->total()); ?> records
            </span>
            <div style="display:flex;gap:6px;align-items:center;">
                <?php if($records->onFirstPage()): ?>
                    <span style="padding:6px 12px;border-radius:8px;border:1.5px solid var(--border);font-size:.82rem;color:var(--muted);cursor:not-allowed;">
                        <i class="fa-solid fa-chevron-left"></i>
                    </span>
                <?php else: ?>
                    <a href="<?php echo e($records->previousPageUrl()); ?>&<?php echo e(http_build_query(request()->except('page'))); ?>"
                       style="padding:6px 12px;border-radius:8px;border:1.5px solid var(--border);font-size:.82rem;text-decoration:none;color:var(--text);background:var(--bg);">
                        <i class="fa-solid fa-chevron-left"></i>
                    </a>
                <?php endif; ?>

                <span style="font-size:.82rem;color:var(--muted);padding:0 6px;">
                    Page <?php echo e($records->currentPage()); ?> of <?php echo e($records->lastPage()); ?>

                </span>

                <?php if($records->hasMorePages()): ?>
                    <a href="<?php echo e($records->nextPageUrl()); ?>&<?php echo e(http_build_query(request()->except('page'))); ?>"
                       style="padding:6px 12px;border-radius:8px;border:1.5px solid var(--border);font-size:.82rem;text-decoration:none;color:var(--text);background:var(--bg);">
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                <?php else: ?>
                    <span style="padding:6px 12px;border-radius:8px;border:1.5px solid var(--border);font-size:.82rem;color:var(--muted);cursor:not-allowed;">
                        <i class="fa-solid fa-chevron-right"></i>
                    </span>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dell\Desktop\laravel\Nique_TendeRushQ\resources\views\archive\index.blade.php ENDPATH**/ ?>