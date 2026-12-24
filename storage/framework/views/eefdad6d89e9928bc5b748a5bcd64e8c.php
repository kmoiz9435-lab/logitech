<?php $__env->startSection('content'); ?>
    
    <section class="relative overflow-hidden bg-[#263746] pt-24 lg:pt-28 pb-12">
        <div class="absolute inset-0 bg-gradient-to-b from-[#263746]/70 via-[#263746]/90 to-[#263746]"></div>
        <div class="relative container mx-auto px-6 lg:px-16 pt-8">
            <nav aria-label="Breadcrumb" class="text-xs font-medium text-[#AEB6BB] mb-4">
                <ol class="flex items-center gap-2">
                    <li><a href="<?php echo e(route('home')); ?>" class="hover:text-white"><?php echo e(setting('nav_home_label', 'Home')); ?></a></li><li>/</li>
                    <li class="text-white font-semibold"><?php echo e(setting('nav_gallery_label', 'Gallery')); ?></li>
                </ol>
            </nav>
            <h1 class="text-white text-3xl md:text-5xl lg:text-[3.2rem] font-extrabold leading-[1.1] tracking-[-0.03em]"><?php echo e(section_value('gallery', 'heading', 'Inside Our Engineering & Production')); ?></h1>
            <p class="text-[#F5F5F5]/85 text-sm md:text-base mt-4 max-w-2xl leading-[1.8] border-l-2 border-[#477694] pl-4"><?php echo e(section_value('gallery', 'sub_heading', 'A closer look at the machines, applications and precision work behind every InduHeat system.')); ?></p>
        </div>
    </section>

    
    <section id="gallery" class="relative bg-[#FFFFFF] py-12 lg:py-16">
        <div class="container mx-auto px-6 lg:px-16">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                <?php $__empty_1 = true; $__currentLoopData = $gallery; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <a href="<?php echo e($image->image_url); ?>" class="group relative overflow-hidden rounded-2xl aspect-[4/3] block shadow-sm hover:shadow-xl border border-[#AEB6BB]/40 transition-shadow" data-lightbox="gallery">
                        <img src="<?php echo e($image->image_url); ?>" alt="<?php echo e($image->alt); ?>" class="w-full h-full object-cover group-hover:scale-[1.05] transition-transform duration-700" loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#263746]/70 via-transparent to-transparent"></div>
                        <?php if($image->title): ?>
                            <span class="absolute left-3 bottom-3 right-3 text-white text-xs font-semibold line-clamp-1"><?php echo e($image->title); ?></span>
                        <?php endif; ?>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-span-full text-center text-[#64748B] py-12"><?php echo e(\setting('gallery_empty_label', 'Gallery images coming soon.')); ?></div>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.frontend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website 2\resources\views/pages/gallery.blade.php ENDPATH**/ ?>