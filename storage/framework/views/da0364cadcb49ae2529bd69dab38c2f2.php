

<?php $__env->startSection('content'); ?>
    
    <section class="relative overflow-hidden bg-[#263746] pt-24 lg:pt-28 pb-12">
        <div class="absolute inset-0 bg-gradient-to-b from-[#263746]/70 via-[#263746]/90 to-[#263746]"></div>
        <div class="relative container mx-auto px-6 lg:px-16 pt-8">
            <nav aria-label="Breadcrumb" class="text-xs font-medium text-[#AEB6BB] mb-4">
                <ol class="flex items-center gap-2">
                    <li><a href="<?php echo e(route('home')); ?>" class="hover:text-white"><?php echo e(setting('nav_home_label', 'Home')); ?></a></li><li>/</li>
                    <li class="text-white font-semibold"><?php echo e(setting('nav_about_label', 'About Us')); ?></li>
                </ol>
            </nav>
            <h1 class="text-white text-3xl md:text-5xl lg:text-[3.2rem] font-extrabold leading-[1.1] tracking-[-0.03em]"><?php echo e(section_value('about', 'heading', 'Engineering the Future of Industrial Heating')); ?></h1>
            <p class="text-[#F5F5F5]/85 text-sm md:text-base mt-4 max-w-2xl leading-[1.8] border-l-2 border-[#477694] pl-4"><?php echo e(setting('company_short_description', '')); ?></p>
        </div>
    </section>

    
    <section id="about" class="relative bg-[#FFFFFF] py-12 lg:py-16">
        <div class="container mx-auto px-6 lg:px-16">
            <div class="grid lg:grid-cols-2 gap-8 lg:gap-10 items-center">
                <div>
                    <span class="inline-flex items-center gap-2 text-[#477694] text-[11px] font-bold uppercase tracking-[0.22em] mb-4"><span class="h-px w-6 accent-line"></span><?php echo e(\section_value('about', 'eyebrow', 'About InduHeat')); ?></span>
                    <h2 class="text-[#263746] text-3xl md:text-[2.6rem] font-extrabold leading-[1.1] tracking-tight mb-4"><?php echo e(\section_value('about', 'heading', 'Engineering the Future of Industrial Heating')); ?></h2>
                    <p class="read-more-content text-[#475569] text-base md:text-lg leading-[1.7] mb-2 whitespace-pre-line"><?php echo e(Str::of(\section_value('about', 'content'))->replace("\n", "\n\n")); ?></p>
                    <?php
                        $aboutPoints = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) \setting('about_points'))));
                    ?>
                    <?php if(count($aboutPoints)): ?>
                        <ul class="space-y-2.5 mb-4 mt-4">
                            <?php $__currentLoopData = $aboutPoints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="flex items-start gap-3 text-sm text-[#334155]">
                                    <i class="fa-solid fa-circle-check text-[#477694] text-sm mt-0.5 shrink-0"></i>
                                    <span><?php echo e($point); ?></span>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php endif; ?>
                    <a href="<?php echo e(rtrim(route('home'), '/')); ?>/#contact" class="inline-flex items-center gap-2 text-[#477694] font-semibold hover:text-[#263746] transition-colors mt-2"><?php echo e(\setting('about_learn_more', 'Learn More')); ?> <i class="fa-solid fa-arrow-right-long text-xs"></i></a>
                </div>
                <div class="relative">
                    <img src="<?php echo e(\media_url(\section_value('about', 'image'), 'uploads/seed/about-machine.jpg')); ?>" alt="Induction heating machinery engineering" class="w-full rounded-2xl shadow-xl border border-[#AEB6BB]/30" loading="lazy">
                    <div class="absolute -bottom-5 -left-5 bg-[#263746] rounded-xl px-6 py-5 shadow-2xl max-w-xs border border-[#AEB6BB]/25">
                        <div class="text-3xl font-extrabold text-white mb-1"><?php echo e(\setting('about_stat_value', '20+')); ?></div>
                        <div class="text-sm text-[#F5F5F5]/80"><?php echo e(\setting('about_stat_label', 'Years of Industrial Heating Expertise')); ?></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.frontend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website 2\resources\views/pages/about.blade.php ENDPATH**/ ?>