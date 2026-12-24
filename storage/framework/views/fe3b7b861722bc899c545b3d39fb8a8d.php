<?php $__env->startSection('content'); ?>
    <section class="relative overflow-hidden bg-[#263746] pt-24 lg:pt-28 pb-12">
        <?php if($application->image): ?>
            <img src="<?php echo e($application->image_url); ?>" alt="<?php echo e($application->title); ?>" class="absolute inset-0 w-full h-full object-cover opacity-[0.08] scale-105">
        <?php endif; ?>
        <div class="absolute inset-0 bg-gradient-to-b from-[#263746]/70 via-[#263746]/90 to-[#263746]"></div>
        <div class="relative container mx-auto px-6 lg:px-16 pt-8">
            <nav aria-label="Breadcrumb" class="text-xs font-medium text-[#AEB6BB] mb-4">
                <ol class="flex items-center gap-2">
                    <li><a href="<?php echo e(route('home')); ?>" class="hover:text-white"><?php echo e(setting('nav_home_label', 'Home')); ?></a></li><li>/</li>
                    <li><a href="<?php echo e(route('applications.index')); ?>" class="hover:text-white"><?php echo e(setting('nav_applications_label', 'Applications')); ?></a></li><li>/</li>
                    <li class="text-white font-semibold"><?php echo e($application->title); ?></li>
                </ol>
            </nav>
            <h1 class="text-white text-3xl md:text-5xl lg:text-[3.2rem] font-extrabold leading-[1.1] tracking-[-0.03em]"><?php echo e($application->title); ?></h1>
            <?php if($application->short_description): ?>
                <p class="text-[#F5F5F5]/85 text-sm md:text-base mt-4 max-w-2xl leading-[1.8] border-l-2 border-[#477694] pl-4"><?php echo e($application->short_description); ?></p>
            <?php endif; ?>
        </div>
    </section>

    <section class="bg-[#FFFFFF] py-10 lg:py-14">
        <div class="container mx-auto px-6 lg:px-16">
            <div class="grid lg:grid-cols-5 gap-6 lg:gap-10">
                <div class="lg:col-span-3">
                    <?php if($application->image): ?>
                        <img src="<?php echo e($application->image_url); ?>" alt="<?php echo e($application->title); ?>" class="w-full rounded-2xl shadow-lg border border-[#AEB6BB]/30 mb-8" loading="lazy">
                    <?php endif; ?>
                    <h2 class="text-[#263746] text-2xl font-extrabold mb-4 tracking-tight"><?php echo e(setting('application_overview_heading', 'Overview')); ?></h2>
                    <div class="text-[#475569] text-base leading-[1.9] whitespace-pre-line"><?php echo e($application->description); ?></div>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="<?php echo e(rtrim(route('home'), '/')); ?>/#contact" class="inline-flex items-center gap-2 px-6 py-3.5 bg-[#477694] text-white rounded-full font-extrabold hover:bg-[#38607a] transition-all shadow-md">
                            <?php echo e(setting('product_quote_btn', 'Request a Quote')); ?> <i class="fa-solid fa-arrow-right-long"></i>
                        </a>
                        <a href="<?php echo e(route('applications.index')); ?>" class="inline-flex items-center gap-2 px-6 py-3.5 border border-[#AEB6BB] text-[#263746] rounded-full font-semibold hover:bg-[#F5F5F5] transition-colors">
                            <i class="fa-solid fa-arrow-left text-xs"></i> <?php echo e(setting('application_back_label', 'All Applications')); ?>

                        </a>
                    </div>
                </div>

                <div class="lg:col-span-2">
                    <div class="bg-[#F5F5F5] rounded-2xl p-6 border border-[#AEB6BB]/35 sticky top-24">
                        <h3 class="font-extrabold mb-5 pl-3 border-l-2 border-[#477694] text-[#263746] text-xl"><?php echo e(setting('application_related_products_heading', 'Related Products')); ?></h3>
                        <div class="space-y-3">
                            <?php $__empty_1 = true; $__currentLoopData = $relatedProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <a href="<?php echo e(route('products.show', $product->slug)); ?>" class="flex items-center gap-4 group p-2 rounded-xl hover:bg-white transition-colors">
                                    <img src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->name); ?>" class="w-14 h-14 rounded-lg object-cover shadow-sm shrink-0" loading="lazy">
                                    <div class="min-w-0">
                                        <div class="font-bold text-sm leading-tight text-[#263746] group-hover:text-[#477694] transition-colors"><?php echo e($product->name); ?></div>
                                        <div class="text-[11px] text-[#64748B]"><?php echo e($product->category?->name); ?></div>
                                        <span class="text-[11px] font-semibold text-[#477694] inline-flex items-center gap-1 mt-1"><?php echo e(setting('products_view_details_label', 'View Details')); ?> <i class="fa-solid fa-arrow-right text-[9px]"></i></span>
                                    </div>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <p class="text-sm text-[#64748B]"><?php echo e(setting('application_related_empty', 'No related products selected yet.')); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php if($otherApplications->count()): ?>
        <section class="bg-[#F5F5F5] pb-20 lg:pb-28">
            <div class="container mx-auto px-6 lg:px-16">
                <div class="flex items-end justify-between mb-6">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-[#263746] tracking-tight"><?php echo e(setting('application_related_apps_heading', 'Other Applications')); ?></h2>
                    <a href="<?php echo e(route('applications.index')); ?>" class="text-sm font-bold text-[#477694] hover:text-[#263746] transition-colors"><?php echo e(setting('application_view_all_label', 'View All')); ?> <i class="fa-solid fa-arrow-right text-xs ml-1"></i></a>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6">
                    <?php $__currentLoopData = $otherApplications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $other): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('applications.show', $other)); ?>" class="group bg-white rounded-xl overflow-hidden border border-[#AEB6BB]/40 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                            <div class="aspect-[16/9] overflow-hidden bg-[#263746]">
                                <?php if($other->image): ?>
                                    <img src="<?php echo e($other->image_url); ?>" alt="<?php echo e($other->title); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
                                <?php else: ?>
                                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-[#263746] to-[#477694]"><i class="fa-solid fa-fire text-4xl text-white/25"></i></div>
                                <?php endif; ?>
                            </div>
                            <div class="p-4">
                                <h3 class="font-extrabold text-sm text-[#263746] group-hover:text-[#477694] transition-colors"><?php echo e($other->title); ?></h3>
                            </div>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.frontend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website 2\resources\views/applications/show.blade.php ENDPATH**/ ?>