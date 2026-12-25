<?php $__env->startSection('page_title', 'Applications'); ?>
<?php $__env->startSection('page_description', 'Manage application tiles and their detail pages'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-white">Applications</h2>
            <p class="text-[#9CA3AF] mt-1">Add, edit or remove application tiles. Each tile has its own detail page with related products.</p>
        </div>
        <a href="<?php echo e(route('admin.applications.create')); ?>" class="btn-primary px-6 py-3 rounded-xl font-semibold text-sm inline-flex items-center gap-2">
            <i class="fa-solid fa-plus"></i>
            Add Application
        </a>
    </div>

    <?php if(session('success')): ?>
        <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 text-emerald-300 px-4 py-3 text-sm"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php $__empty_1 = true; $__currentLoopData = $applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $application): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="admin-card rounded-xl p-5 hover:border-[#D6A84B]/30 transition-all">
                <div class="flex items-start gap-4 mb-4">
                    <?php if($application->image): ?>
                        <img src="<?php echo e($application->image_url); ?>" alt="<?php echo e($application->title); ?>" class="w-20 h-16 rounded-lg object-cover border border-[#1B2845] shrink-0">
                    <?php else: ?>
                        <div class="w-20 h-16 rounded-lg bg-[#183B56]/40 border border-[#1B2845] flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-fire text-[#D6A84B] text-2xl"></i>
                        </div>
                    <?php endif; ?>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="badge <?php echo e($application->is_active ? 'badge-active' : 'badge-inactive'); ?>"><?php echo e($application->is_active ? 'Active' : 'Inactive'); ?></span>
                            <span class="text-xs text-[#9CA3AF]">Order: <?php echo e($application->sort_order); ?></span>
                        </div>
                        <h3 class="text-lg font-bold text-white truncate"><?php echo e($application->title); ?></h3>
                        <p class="text-[11px] text-[#9CA3AF] truncate">/application/<?php echo e($application->slug); ?></p>
                    </div>
                </div>

                <p class="text-[#9CA3AF] text-sm mb-4 line-clamp-2"><?php echo e($application->short_description ?: 'No short description'); ?></p>

                <div class="flex items-center justify-between">
                    <div class="text-xs text-[#9CA3AF]">
                        <span class="font-medium text-[#93C5FD]"><?php echo e($application->products_count); ?></span> related products
                    </div>
                    <div class="flex gap-1.5">
                        <a href="<?php echo e(route('applications.show', $application)); ?>" target="_blank" class="p-2 text-[#9CA3AF] hover:text-[#6EE7B7] hover:bg-emerald-500/10 rounded-lg transition-colors inline-flex items-center justify-center" title="View on site">
                            <i class="fa-solid fa-eye text-sm"></i>
                        </a>
                        <a href="<?php echo e(route('admin.applications.edit', $application)); ?>" class="p-2 text-[#9CA3AF] hover:text-[#60A5FA] hover:bg-[#3B82F6]/10 rounded-lg transition-colors inline-flex items-center justify-center" title="Edit">
                            <i class="fa-solid fa-pencil text-sm"></i>
                        </a>
                        <button type="button" onclick="confirmDelete(<?php echo e($application->id); ?>)" class="p-2 text-[#9CA3AF] hover:text-red-400 hover:bg-red-500/10 rounded-lg transition-colors inline-flex items-center justify-center" title="Delete">
                            <i class="fa-solid fa-trash text-sm"></i>
                        </button>
                        <form id="delete-form-<?php echo e($application->id); ?>" action="<?php echo e(route('admin.applications.destroy', $application)); ?>" method="POST" class="hidden">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-span-full text-center py-12">
                <i class="fa-solid fa-fire text-5xl text-[#9CA3AF] mb-4"></i>
                <h3 class="text-xl font-medium text-white mb-2">No applications found</h3>
                <p class="text-[#9CA3AF] mb-6">Add your first application tile to get started.</p>
                <a href="<?php echo e(route('admin.applications.create')); ?>" class="btn-primary px-6 py-3 rounded-lg font-medium inline-flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i> Add Application
                </a>
            </div>
        <?php endif; ?>
    </div>

    <div class="mt-8"><?php echo e($applications->links()); ?></div>
</div>

<script>
    function confirmDelete(id) {
        if (confirm('Delete this application tile and its detail page? This cannot be undone.')) {
            document.getElementById(`delete-form-${id}`).submit();
        }
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website 2\resources\views/admin/applications/index.blade.php ENDPATH**/ ?>