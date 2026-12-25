<?php $__env->startSection('content'); ?>
    
    <section class="relative overflow-hidden bg-[#263746] pt-24 lg:pt-28 pb-12">
        <div class="absolute inset-0 bg-gradient-to-b from-[#263746]/70 via-[#263746]/90 to-[#263746]"></div>
        <div class="relative container mx-auto px-6 lg:px-16 pt-8">
            <nav aria-label="Breadcrumb" class="text-xs font-medium text-[#AEB6BB] mb-4">
                <ol class="flex items-center gap-2">
                    <li><a href="<?php echo e(route('home')); ?>" class="hover:text-white"><?php echo e(setting('nav_home_label', 'Home')); ?></a></li><li>/</li>
                    <li class="text-white font-semibold"><?php echo e(setting('nav_why_label', 'Why Choose Us')); ?></li>
                </ol>
            </nav>
            <h1 class="text-white text-3xl md:text-5xl lg:text-[3.2rem] font-extrabold leading-[1.1] tracking-[-0.03em]"><?php echo e(section_value('why_choose', 'heading', 'Engineered Advantage, Proven in Production')); ?></h1>
            <p class="text-[#F5F5F5]/85 text-sm md:text-base mt-4 max-w-2xl leading-[1.8] border-l-2 border-[#477694] pl-4"><?php echo e(section_value('why_choose', 'sub_heading', 'We combine advanced power electronics with practical engineering to deliver induction heating systems that keep your operation productive.')); ?></p>
        </div>
    </section>

    
    <section id="why-choose" class="relative bg-[#F5F5F5] py-12 lg:py-16">
        <div class="container mx-auto px-6 lg:px-16">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
                <?php $__empty_1 = true; $__currentLoopData = $whyChoose; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="bg-[#FFFFFF] rounded-2xl border border-[#AEB6BB]/40 p-8 hover:border-[#477694] transition-all hover:-translate-y-1 shadow-sm hover:shadow-md">
                        <div class="w-14 h-14 rounded-xl bg-[#477694]/10 flex items-center justify-center mb-5 text-[#477694] text-xl">
                            <i class="fa-solid fa-<?php echo e($item->icon ?? 'check-circle'); ?>"></i>
                        </div>
                        <h3 class="text-xl font-extrabold mb-3 tracking-tight text-[#263746]"><?php echo e($item->title); ?></h3>
                        <p class="text-[#64748B] text-sm leading-relaxed"><?php echo e($item->description); ?></p>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-span-3 text-center text-[#64748B] py-12"><?php echo e(\setting('why_empty_label', 'Why Choose Us content coming soon.')); ?></div>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.frontend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website 2\resources\views/pages/why-choose.blade.php ENDPATH**/ ?>