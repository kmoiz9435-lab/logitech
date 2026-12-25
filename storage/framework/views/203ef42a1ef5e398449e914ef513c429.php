<?php $__env->startSection('page_title', 'Edit Application'); ?>
<?php $__env->startSection('page_description', 'Update application tile and detail page'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto">
    <?php if($errors->any()): ?>
        <div class="rounded-xl border border-red-500/30 bg-red-500/10 text-red-300 px-4 py-3 text-sm mb-5">
            <ul class="list-disc list-inside space-y-1"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('admin.applications.update', $application)); ?>" enctype="multipart/form-data" class="space-y-6">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="admin-card rounded-xl p-6 space-y-5">
            <h3 class="text-lg font-bold text-white border-b border-[#1B2845] pb-3">Application Details</h3>

            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm text-[#9CA3AF] mb-2">Title *</label>
                    <input type="text" name="title" value="<?php echo e(old('title', $application->title)); ?>" class="w-full px-4 py-3 rounded-lg form-input text-sm focus:border-[#D6A84B]" required>
                </div>
                <div>
                    <label class="block text-sm text-[#9CA3AF] mb-2">Slug (URL)</label>
                    <input type="text" name="slug" value="<?php echo e(old('slug', $application->slug)); ?>" class="w-full px-4 py-3 rounded-lg form-input text-sm focus:border-[#D6A84B]">
                </div>
            </div>

            <div>
                <label class="block text-sm text-[#9CA3AF] mb-2">Tile Image</label>
                <?php if($application->image): ?>
                    <img src="<?php echo e($application->image_url); ?>" alt="<?php echo e($application->title); ?>" class="h-28 rounded-lg object-cover mb-3 border border-[#1B2845]">
                <?php endif; ?>
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="w-full px-4 py-3 rounded-lg form-input text-sm focus:border-[#D6A84B]">
                <p class="text-xs text-[#9CA3AF] mt-1">Leave empty to keep the current image.</p>
            </div>

            <div>
                <label class="block text-sm text-[#9CA3AF] mb-2">Short Description</label>
                <textarea name="short_description" rows="2" class="w-full px-4 py-3 rounded-lg form-input text-sm focus:border-[#D6A84B]"><?php echo e(old('short_description', $application->short_description)); ?></textarea>
            </div>

            <div>
                <label class="block text-sm text-[#9CA3AF] mb-2">Full Description</label>
                <textarea name="description" rows="10" class="w-full px-4 py-3 rounded-lg form-input text-sm focus:border-[#D6A84B]"><?php echo e(old('description', $application->description)); ?></textarea>
            </div>

            <div class="flex flex-wrap items-center gap-6">
                <label class="flex items-center gap-2 text-sm text-[#9CA3AF] cursor-pointer">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" <?php echo e(old('is_active', $application->is_active) ? 'checked' : ''); ?> class="custom-checkbox">
                    Active (visible on website)
                </label>
                <div class="flex items-center gap-3">
                    <label class="text-sm text-[#9CA3AF]">Sort order</label>
                    <input type="number" name="sort_order" value="<?php echo e(old('sort_order', $application->sort_order)); ?>" min="0" class="w-24 px-3 py-2 rounded-lg form-input text-sm focus:border-[#D6A84B]">
                </div>
            </div>
        </div>

        <div class="admin-card rounded-xl p-6">
            <h3 class="text-lg font-bold text-white border-b border-[#1B2845] pb-3 mb-2">Related Products</h3>
            <p class="text-xs text-[#9CA3AF] mb-4">Select the products that should be linked on this application's detail page.</p>
            <div class="max-h-72 overflow-y-auto custom-scrollbar space-y-3">
                <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <label class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-[#183B56]/30 cursor-pointer">
                        <input type="checkbox" name="products[]" value="<?php echo e($product->id); ?>" <?php echo e(in_array($product->id, old('products', $selectedProducts)) ? 'checked' : ''); ?> class="custom-checkbox">
                        <span class="text-sm text-white"><?php echo e($product->name); ?></span>
                        <span class="text-xs text-[#9CA3AF] ml-auto"><?php echo e($product->category?->name); ?></span>
                    </label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-sm text-[#9CA3AF]">No products available yet. Add products first.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="flex gap-3">
            <a href="<?php echo e(route('admin.applications.index')); ?>" class="flex-1 text-center bg-[#183B56] text-white font-semibold py-3 rounded-lg hover:bg-[#25466B] transition">Cancel</a>
            <button type="submit" class="flex-1 btn-primary text-[#101D2D] font-bold py-3 rounded-lg">Save Changes</button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website 2\resources\views/admin/applications/edit.blade.php ENDPATH**/ ?>