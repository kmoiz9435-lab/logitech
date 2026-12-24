<?php $__env->startSection('content'); ?>
    
    <section class="relative overflow-hidden bg-[#263746] pt-24 lg:pt-28 pb-12">
        <div class="absolute inset-0 bg-gradient-to-b from-[#263746]/70 via-[#263746]/90 to-[#263746]"></div>
        <div class="relative container mx-auto px-6 lg:px-16 pt-8">
            <nav aria-label="Breadcrumb" class="text-xs font-medium text-[#AEB6BB] mb-4">
                <ol class="flex items-center gap-2">
                    <li><a href="<?php echo e(route('home')); ?>" class="hover:text-white"><?php echo e(setting('nav_home_label', 'Home')); ?></a></li><li>/</li>
                    <li class="text-white font-semibold"><?php echo e(setting('nav_industries_label', 'Industries')); ?></li>
                </ol>
            </nav>
            <h1 class="text-white text-3xl md:text-5xl lg:text-[3.2rem] font-extrabold leading-[1.1] tracking-[-0.03em]"><?php echo e(section_value('industries', 'heading', 'Our products are suitable for different industry needs')); ?></h1>
            <p class="text-[#F5F5F5]/85 text-sm md:text-base mt-4 max-w-2xl leading-[1.8] border-l-2 border-[#477694] pl-4"><?php echo e(section_value('industries', 'sub_heading', 'Provides overall plant design for steel smelting, rolling, casting, forging, and heat treatment, as well as solutions for the recycling of scrap metal such as steel, copper, and aluminum.')); ?></p>
        </div>
    </section>

    
    <section id="industries" class="relative bg-[#FFFFFF] py-12 lg:py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-16">
            <?php
                $industryFallbacks = [
                    'uploads/seed/product-heat-treatment.jpg',
                    'uploads/seed/product-80kw.jpg',
                    'uploads/seed/product-50kw.jpg',
                    'uploads/seed/gallery-3.jpg',
                    'uploads/seed/gallery-5.jpg',
                    'uploads/seed/hero-induction.jpg',
                ];
            ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-6">
                <?php $__empty_1 = true; $__currentLoopData = $industries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $industry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <a href="<?php echo e(rtrim(route('home'), '/')); ?>/#contact" class="group relative block overflow-hidden rounded-2xl shadow-sm hover:shadow-xl border border-[#AEB6BB]/30 transition-shadow">
                        <img src="<?php echo e(\media_url($industry->image, $industryFallbacks[$loop->index % count($industryFallbacks)])); ?>" alt="<?php echo e($industry->title); ?>" class="w-full h-64 sm:h-72 lg:h-80 object-cover group-hover:scale-[1.04] transition-transform duration-700" loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#101D2D]/40 via-transparent to-transparent pointer-events-none"></div>
                        <div class="absolute left-4 right-4 bottom-4 sm:left-5 sm:bottom-5 sm:right-auto sm:max-w-[80%] bg-white/95 backdrop-blur-sm rounded-md shadow-lg px-5 py-4">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-[#477694] mb-1"><?php echo e(\setting('company_name', 'InduHeat Systems')); ?></span>
                            <span class="flex items-center gap-2 text-base sm:text-lg font-extrabold text-[#101D2D] leading-snug">
                                <?php echo e($industry->title); ?>

                                <i class="fa-solid fa-arrow-right text-xs text-[#477694] shrink-0 group-hover:translate-x-1 transition-transform"></i>
                            </span>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-span-1 md:col-span-2 text-center text-[#64748B] py-12"><?php echo e(\setting('industries_empty_label', 'Industries coming soon.')); ?></div>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.frontend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website 2\resources\views/pages/industries.blade.php ENDPATH**/ ?>