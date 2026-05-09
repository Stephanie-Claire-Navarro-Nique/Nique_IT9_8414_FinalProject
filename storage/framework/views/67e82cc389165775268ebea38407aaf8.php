<?php $__env->startSection('title', $dept->code . ' Dashboard – TendeRushQ'); ?>
<?php $__env->startPush('styles'); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<style>
<?php $dc = ['ER'=>'#e74c3c','OPD'=>'#2980b9','Pedia'=>'#27ae60'][$dept->code] ?? '#8e44ad'; ?>
.serving-card{background:<?php echo e($dc); ?>;border-radius:20px;padding:40px 30px;text-align:center;color:#fff;box-shadow:0 8px 32px <?php echo e($dc); ?>55;margin-bottom:24px;}
.serving-label{font-size:.9rem;text-transform:uppercase;letter-spacing:2px;opacity:.85;margin-bottom:8px;}
.serving-number{font-size:5rem;font-weight:900;line-height:1;letter-spacing:-2px;}
.serving-name{font-size:1rem;opacity:.9;margin-top:6px;}
.btn-next{background:#fff;color:<?php echo e($dc); ?>;border:none;border-radius:12px;padding:12px 36px;font-weight:700;font-size:1.05rem;cursor:pointer;transition:.2s;}
.btn-next:hover{transform:scale(1.04);box-shadow:0 4px 16px #0002;}
.btn-skip{background:rgba(255,255,255,.2);color:#fff;border:2px solid rgba(255,255,255,.5);border-radius:12px;padding:10px 24px;font-weight:600;cursor:pointer;transition:.2s;}
.btn-skip:hover{background:rgba(255,255,255,.35);}
.queue-table-wrap{max-height:340px;overflow-y:auto;border-radius:12px;}
.no-queue{text-align:center;padding:40px 20px;color:var(--muted);font-size:.95rem;}
.lan-note{background:var(--card);border-radius:12px;padding:10px 14px;font-size:.78rem;color:var(--muted);margin-bottom:12px;border-left:4px solid #2980b9;}
/* Side-by-side panels equal height */
.two-col-panels{display:flex;gap:24px;align-items:stretch;margin-top:24px;}
.two-col-panels > .panel{flex:1;min-width:0;display:flex;flex-direction:column;}
.two-col-panels > .panel > .panel-body{flex:1;}
@media(max-width:768px){.two-col-panels{flex-direction:column;}}
</style>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>

<div class="greeting">
    <h2><i class="fa-solid fa-gauge-high"></i> <?php echo e($dept->label); ?> Queue</h2>
    <p>Manage your department's patient queue here.</p>
</div>

<div class="serving-card">
    <div class="serving-label">Now Serving</div>
    <?php if($serving): ?>
        <div class="serving-number"><?php echo e($serving->queue_no); ?></div>
        <div class="serving-name"><?php echo e($serving->full_name ?: 'Anonymous'); ?> &nbsp;·&nbsp; <?php echo e($serving->gender ?? ''); ?></div>
        <div class="d-flex gap-3 justify-content-center mt-4">
            <form method="POST" action="<?php echo e(route('patients.next')); ?>">
                <?php echo csrf_field(); ?>
                <button class="btn-next" type="submit"><i class="fa-solid fa-forward-step"></i> Next</button>
            </form>
            <form method="POST" action="<?php echo e(route('patients.skip', $serving)); ?>"
                  onsubmit="return confirm('Mark <?php echo e($serving->queue_no); ?> as skipped/cancelled?')">
                <?php echo csrf_field(); ?>
                <?php echo method_field('POST'); ?>
                <button class="btn-skip" type="submit"><i class="fa-solid fa-forward-fast"></i> Skip</button>
            </form>
        </div>
    <?php else: ?>
        <div class="serving-number">—</div>
        <div class="serving-name">No patient in service</div>
        <?php if($waiting->isNotEmpty()): ?>
        <div class="mt-4">
            <form method="POST" action="<?php echo e(route('patients.next')); ?>">
                <?php echo csrf_field(); ?>
                <button class="btn-next" type="submit"><i class="fa-solid fa-play"></i> Start Queue</button>
            </form>
        </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<div class="panel">
    <div class="panel-head">
        <h3><i class="fa-solid fa-clock"></i> Waiting Queue</h3>
        <span style="font-size:.8rem;color:var(--muted);"><?php echo e($waiting->count()); ?> waiting</span>
    </div>
    <div class="panel-body p0">
        <?php if($waiting->isEmpty()): ?>
            <div class="no-queue"><i class="fa-solid fa-circle-check" style="font-size:2rem;display:block;margin-bottom:8px;opacity:.4;"></i>No patients waiting.</div>
        <?php else: ?>
        <div class="queue-table-wrap">
            <table>
                <thead><tr><th>#</th><th>Queue No.</th><th>Name</th><th>Gender</th><th>Registered</th></tr></thead>
                <tbody>
                <?php $rank=1; ?>
                <?php $__currentLoopData = $waiting; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td style="color:var(--muted);font-size:.82rem;"><?php echo e($rank++); ?></td>
                    <td class="qno"><?php echo e($p->queue_no); ?></td>
                    <td><?php echo e($p->full_name ?: '—'); ?></td>
                    <td><?php echo e($p->gender ?? '—'); ?></td>
                    <td style="font-size:.8rem;color:var(--muted);"><?php echo e($p->created_at ? $p->created_at->format('H:i') : '—'); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>


<div class="two-col-panels">

    
    <div class="panel">
        <div class="panel-head"><h3><i class="fa-solid fa-user-plus"></i> Register Patient</h3></div>
        <div class="panel-body p24" style="display:flex;flex-direction:column;">
            <form method="POST" action="<?php echo e(route('patients.store')); ?>" style="display:flex;flex-direction:column;flex:1;">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="dept_id" value="<?php echo e($dept->id); ?>"/>
                <div class="d-flex gap-2 flex-wrap">
                    <div class="field" style="flex:1;min-width:140px;">
                        <label><i class="fa-solid fa-user fa-xs"></i> First Name <span style="color:var(--muted);font-weight:400;">(optional)</span></label>
                        <input type="text" name="fname" placeholder="e.g. Juan" value="<?php echo e(old('fname')); ?>"/>
                    </div>
                    <div class="field" style="flex:1;min-width:140px;">
                        <label>Last Name <span style="color:var(--muted);font-weight:400;">(optional)</span></label>
                        <input type="text" name="lname" placeholder="e.g. Dela Cruz" value="<?php echo e(old('lname')); ?>"/>
                    </div>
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
                    <input type="text" value="<?php echo e($dept->code); ?> – <?php echo e($dept->label); ?>" disabled/>
                </div>
                <div class="btn-row" style="margin-top:auto;padding-top:12px;">
                    <button type="submit" class="btn-main" style="width:100%;"><i class="fa-solid fa-ticket"></i> Get Queue Number</button>
                </div>
            </form>
        </div>
    </div>

    
    <div class="panel" id="qr-section" style="scroll-margin-top:80px;">
        <div class="panel-head" style="border-left:4px solid <?php echo e($dc); ?>;padding-left:14px;">
            <h3 style="color:<?php echo e($dc); ?>;"><i class="fa-solid fa-qrcode"></i> Department QR Code</h3>
            <span style="font-size:.8rem;color:var(--muted);"><?php echo e($dept->code); ?> – <?php echo e($dept->label); ?></span>
        </div>
        <div class="panel-body p24" style="text-align:center;">
            <?php if($qrUrl): ?>
                <div class="lan-note">
                    <i class="fa-solid fa-wifi"></i>
                    QR uses your <strong>network address</strong> (<code><?php echo e($baseUrl); ?></code>) so any device on the same Wi-Fi can scan it.
                    Set <code>LAN_IP</code> in <code>.env</code> to override.
                </div>
                <p style="font-size:.85rem;color:var(--muted);margin-bottom:16px;">Patients scan this QR code to self-register into your department's queue.</p>
                <div id="staff-qr-box" style="display:inline-block;padding:14px;background:#fff;border-radius:14px;box-shadow:0 4px 18px #0001;margin-bottom:14px;"></div>
                <div style="font-size:.72rem;color:var(--muted);word-break:break-all;max-width:300px;margin:0 auto 16px;"><?php echo e($qrUrl); ?></div>
                <div class="d-flex gap-2 justify-content-center flex-wrap">
                    <a href="<?php echo e($qrUrl); ?>" target="_blank" class="btn-action btn-edit" style="padding:8px 18px;font-size:.82rem;">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i> Open Link
                    </a>
                    <button onclick="printQR()" class="btn-action btn-edit" style="padding:8px 18px;font-size:.82rem;">
                        <i class="fa-solid fa-print"></i> Print QR
                    </button>
                </div>
            <?php else: ?>
                <p style="color:var(--muted);font-size:.88rem;padding:20px 0;"><i class="fa-solid fa-triangle-exclamation"></i> No QR token found. Contact admin.</p>
            <?php endif; ?>
        </div>
    </div>

</div>

<?php $__env->startPush('scripts'); ?>
<script>
<?php if($qrUrl): ?>
document.addEventListener('DOMContentLoaded', function() {
    new QRCode(document.getElementById("staff-qr-box"), {
        text: "<?php echo e(addslashes($qrUrl)); ?>",
        width: 180, height: 180,
        colorDark: "<?php echo e($dc); ?>", colorLight: "#fff",
        correctLevel: QRCode.CorrectLevel.H
    });
});
function printQR() {
    var w = window.open('','_blank','width=400,height=500');
    var qrHtml = document.getElementById('staff-qr-box').innerHTML;
    w.document.write('<html><body style="text-align:center;padding:40px;font-family:sans-serif;">');
    w.document.write('<h2 style="color:<?php echo e($dc); ?>;"><?php echo e($dept->code); ?> – <?php echo e($dept->label); ?></h2>');
    w.document.write('<div style="display:inline-block;padding:14px;background:#fff;border:2px solid <?php echo e($dc); ?>;border-radius:12px;">' + qrHtml + '</div>');
    w.document.write('<p style="margin-top:16px;font-size:12px;color:#888;word-break:break-all;"><?php echo e(addslashes($qrUrl)); ?></p>');
    w.document.write('<p style="font-size:11px;color:#aaa;">Scan to register into queue · TendeRushQ</p>');
    w.document.write('</body></html>');
    w.document.close();
    setTimeout(function(){ w.print(); w.close(); }, 300);
}
<?php endif; ?>
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dell\Desktop\laravel\Nique_TendeRushQ\resources\views/staff/queue.blade.php ENDPATH**/ ?>