<?php $__env->startSection('title', 'My Counseling Schedule - dengar.id'); ?>

<?php $__env->startSection('content'); ?>
<div class="wrap">
    <div class="card">
        <h1>My Counseling Schedule</h1>
        <p class="subtitle">View your upcoming counseling sessions and counselor notes.</p>

        <?php $__empty_1 = true; $__currentLoopData = $schedules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $schedule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div style="border:1px solid var(--border); border-radius:16px; padding:20px; margin-top:20px; background:#fff;">
                <h3 style="font-size:18px; font-weight:600;"><?php echo e($schedule->story?->title ?? 'Counseling Session'); ?></h3>
                <p style="font-size:12px; color:var(--muted); margin-top:4px;">
                    Category: <?php echo e($schedule->story?->category?->name ?? 'Uncategorized'); ?>

                </p>

                <div style="margin-top:12px;">
                    <p><strong>Date:</strong> <?php echo e($schedule->schedule_date?->format('d M Y') ?? '-'); ?></p>
                    <p><strong>Location:</strong> Lokasi: Tatap Muka di Ruang BK Sekolah</p>
                    <?php if($schedule->notes): ?>
                        <p><strong>Notes:</strong> <?php echo e($schedule->notes); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p style="margin-top:24px; color:var(--muted);">You have no upcoming counseling sessions.</p>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\dengar-id\resources\views\student\schedules\index.blade.php ENDPATH**/ ?>