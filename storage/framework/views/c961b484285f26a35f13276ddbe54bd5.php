<?php $__env->startSection('page_title', 'Clients'); ?>
<?php $__env->startSection('page_description', 'Manage client logos shown on the home page'); ?>
<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-white">Clients</h2>
            <p class="text-[#9CA3AF] mt-1">Home page ke "Our Clients" section ke logos yahan se add ya remove karein.</p>
        </div>
        <a href="<?php echo e(route('admin.clients.create')); ?>" class="btn-primary px-6 py-3 rounded-xl font-semibold text-sm inline-flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> Add Client
        </a>
    </div>

    <?php if(session('success')): ?>
        <div class="admin-card rounded-xl p-4 text-sm text-[#6EE7B7] border-[#10B981]/40"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
        <?php $__empty_1 = true; $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $client): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="admin-card rounded-xl overflow-hidden flex flex-col">
                <div class="relative aspect-[3/2] bg-white flex items-center justify-center p-5 overflow-hidden">
                    <?php if($client->logo): ?>
                        <img src="<?php echo e($client->logo_url); ?>" alt="<?php echo e($client->name); ?>" class="max-h-full max-w-full object-contain">
                    <?php else: ?>
                        <span class="text-[#263746] font-extrabold text-lg text-center"><?php echo e($client->name); ?></span>
                    <?php endif; ?>
                    <span class="absolute top-2.5 left-2.5 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-[#0B1521]/95 text-white border border-[#183B56] shadow-lg backdrop-blur-sm">
                        <span class="w-2 h-2 rounded-full <?php echo e($client->is_active ? 'bg-emerald-400' : 'bg-gray-400'); ?>"></span>
                        <?php echo e($client->is_active ? 'Active' : 'Inactive'); ?>

                    </span>
                </div>
                <div class="p-4 flex flex-col flex-grow">
                    <h3 class="font-bold text-white text-sm mb-1 line-clamp-1"><?php echo e($client->name); ?></h3>
                    <p class="text-xs text-[#9CA3AF] mb-1 line-clamp-1"><?php echo e($client->website_url ?: 'No website link'); ?></p>
                    <p class="text-xs text-[#9CA3AF] mb-3 flex-grow">Sort: <?php echo e($client->sort_order); ?></p>
                    <div class="flex gap-2 justify-end">
                        <a href="<?php echo e(route('admin.clients.edit', $client)); ?>" class="p-2 text-[#9CA3AF] hover:text-[#3B82F6] transition-colors" title="Edit"><i class="fa-solid fa-pencil text-sm"></i></a>
                        <button onclick="confirmDelete(<?php echo e($client->id); ?>)" class="p-2 text-[#9CA3AF] hover:text-red-400 transition-colors" title="Delete"><i class="fa-solid fa-trash text-sm"></i></button>
                        <form id="delete-form-<?php echo e($client->id); ?>" action="<?php echo e(route('admin.clients.destroy', $client)); ?>" method="POST" class="hidden">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-span-full text-center py-12">
                <i class="fa-solid fa-handshake text-5xl text-[#9CA3AF] mb-4"></i>
                <h3 class="text-xl font-medium text-white mb-2">No clients yet</h3>
                <p class="text-[#9CA3AF] mb-6">Client logos add karein taake home page par show hon.</p>
                <a href="<?php echo e(route('admin.clients.create')); ?>" class="btn-primary px-6 py-3 rounded-lg font-medium inline-flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i> Add Client
                </a>
            </div>
        <?php endif; ?>
    </div>

    <div class="mt-6"><?php echo e($clients->links()); ?></div>
</div>

<script>
    function confirmDelete(id) {
        if (confirm('Delete this client? This cannot be undone.')) {
            document.getElementById('delete-form-' + id).submit();
        }
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website 2\resources\views/admin/clients/index.blade.php ENDPATH**/ ?>