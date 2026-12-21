<?php $__env->startSection('content'); ?>

    
    <?php
        // Slideshow images: pehli image admin-panel se aati hai, baqi yahan add/remove kar sakte hain.
        $heroSlides = collect([
            ['src' => \media_url(\section_value('hero', 'image'), 'uploads/seed/hero-induction.jpg') . '?v=' . time(), 'alt' => 'Industrial induction heating machinery'],
            ['src' => asset('uploads/content/induction_ring_machine.jpg'), 'alt' => 'Induction heating coil in operation'],
            ['src' => asset('uploads/seed/gallery-3.jpg'), 'alt' => 'Precision welding in production'],
            ['src' => asset('uploads/seed/gallery-5.jpg'), 'alt' => 'Machining and engineering workshop'],
        ])->unique('src')->values();
        // Auto-change interval in milliseconds (default 3 seconds).
        $heroSlideInterval = max(1500, (int) \setting('hero_slide_interval', 3000));
    ?>
    <section id="home" class="hero-slider relative min-h-[85vh] lg:min-h-[88vh] flex items-center overflow-hidden bg-white">
        
        <div class="absolute inset-0 z-0">
            <?php $__currentLoopData = $heroSlides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="hero-slide absolute inset-0 <?php echo e($index === 0 ? 'is-active' : ''); ?>" data-slide="<?php echo e($index); ?>">
                    <img src="<?php echo e($slide['src']); ?>" alt="<?php echo e($slide['alt']); ?>" class="w-full h-full object-cover object-right" loading="<?php echo e($index === 0 ? 'eager' : 'lazy'); ?>">
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            
            <div class="absolute inset-0 bg-gradient-to-r from-white via-white/90 md:via-white/75 to-transparent/10 backdrop-blur-[2px] z-10 pointer-events-none"></div>
            <div class="absolute inset-y-0 left-0 w-full md:w-3/5 bg-gradient-to-r from-white/90 via-white/80 to-transparent backdrop-blur-[3px] z-10 pointer-events-none"></div>
        </div>

        <div class="relative z-20 container mx-auto px-6 lg:px-16 pt-24 lg:pt-28 pb-24 lg:pb-32">
            <div class="max-w-2xl lg:max-w-3xl">
                
                <div class="flex items-center gap-3 mb-4">
                    <span class="h-0.5 w-8 bg-[#366787]"></span>
                    <span class="text-[#366787] font-bold text-xs uppercase tracking-[0.22em]">
                        <?php echo e(\section_value('hero', 'eyebrow', 'Precision Induction Technology')); ?>

                    </span>
                </div>

                
                <?php
                    $rawHeading = \section_value('hero', 'heading', 'Advanced Induction Heating Solutions');
                    $formattedHeading = Str::contains($rawHeading, 'Induction')
                        ? Str::replace('Induction', '<span class="text-[#366787]">Induction</span>', e($rawHeading))
                        : e($rawHeading);

                    $heroContent = \section_value('hero', 'content');
                    if (empty($heroContent) || str_starts_with(trim($heroContent), '{')) {
                        $heroContent = 'We provide advanced induction heating machinery designed for precision, efficiency, reliability, and demanding industrial applications.';
                    }
                ?>
                <h1 class="text-[#101D2D] text-4xl sm:text-5xl lg:text-[4.2rem] font-extrabold leading-[1.08] tracking-[-0.03em] mb-5">
                    <?php echo $formattedHeading; ?>

                </h1>

                
                <h2 class="text-xs sm:text-sm text-[#366787] font-bold uppercase tracking-[0.2em] mb-5 leading-[1.8]">
                    <?php echo e(\section_value('hero', 'sub_heading', 'Precision Engineering. Efficient Heating. Industrial Performance.')); ?>

                </h2>

                
                <p class="text-sm md:text-base text-[#334155] mb-8 max-w-xl leading-[1.85] border-l-2 border-[#366787] pl-4 font-medium">
                    <?php echo e($heroContent); ?>

                </p>

                
                <div class="flex flex-row flex-wrap sm:flex-nowrap items-center gap-3">
                    <a href="#products" class="inline-flex items-center justify-center gap-2 px-7 py-3.5 bg-[#366787] hover:bg-[#28526e] text-white rounded-full font-bold text-sm shadow-md hover:-translate-y-0.5 transition-all">
                        <?php echo e(\setting('hero_primary_btn', 'Explore Our Products')); ?> <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                    <a href="#contact" class="inline-flex items-center justify-center gap-2 px-7 py-3.5 bg-white border border-[#101D2D] text-[#101D2D] hover:bg-gray-50 rounded-full font-semibold text-sm shadow-sm hover:-translate-y-0.5 transition-all">
                        <?php echo e(\setting('hero_secondary_btn', 'Request a Quote')); ?> <i class="fa-regular fa-paper-plane text-xs"></i>
                    </a>
                </div>
            </div>
        </div>

        <?php if($heroSlides->count() > 1): ?>
            
            <div class="hero-slider-controls absolute bottom-6 right-6 lg:bottom-8 lg:right-16 z-30 flex items-center gap-3 sm:gap-4">
                <button type="button" class="hero-prev w-10 h-10 rounded-full bg-white/85 hover:bg-white text-[#263746] shadow-md backdrop-blur flex items-center justify-center transition-colors" aria-label="Previous slide">
                    <i class="fa-solid fa-chevron-left text-xs"></i>
                </button>
                <div class="hero-dots flex items-center gap-2">
                    <?php $__currentLoopData = $heroSlides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button type="button" class="hero-dot h-2.5 rounded-full <?php echo e($index === 0 ? 'is-active' : ''); ?>" data-slide-to="<?php echo e($index); ?>" aria-label="Go to slide <?php echo e($index + 1); ?>" aria-current="<?php echo e($index === 0 ? 'true' : 'false'); ?>"></button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <button type="button" class="hero-next w-10 h-10 rounded-full bg-white/85 hover:bg-white text-[#263746] shadow-md backdrop-blur flex items-center justify-center transition-colors" aria-label="Next slide">
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                </button>
            </div>
        <?php endif; ?>

        
        <div class="absolute bottom-0 left-0 right-0 z-20 pointer-events-none overflow-hidden leading-none">
            <svg class="w-full h-12 sm:h-20 lg:h-28" viewBox="0 0 1440 100" fill="none" preserveAspectRatio="none">
                <!-- Soft lighter curve layer -->
                <path d="M0,45 C360,95 820,15 1440,65 L1440,100 L0,100 Z" fill="#DCE6EE" opacity="0.65"></path>
                <!-- Main wave swoosh layer -->
                <path d="M0,60 C320,110 760,25 1440,78 L1440,100 L0,100 Z" fill="#366787"></path>
            </svg>
        </div>
    </section>

    <?php if($heroSlides->count() > 1): ?>
        <?php $__env->startPush('scripts'); ?>
            <script>
                (function () {
                    var slider = document.getElementById('home');
                    if (!slider) return;

                    var slides = Array.prototype.slice.call(slider.querySelectorAll('.hero-slide'));
                    var dots = Array.prototype.slice.call(slider.querySelectorAll('.hero-dot'));
                    if (slides.length < 2) return;

                    var interval = <?php echo e($heroSlideInterval); ?>;
                    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                    var index = 0;
                    var timer = null;

                    function show(next) {
                        index = (next + slides.length) % slides.length;
                        slides.forEach(function (slide, i) {
                            var active = i === index;
                            slide.classList.toggle('is-active', active);
                            slide.setAttribute('aria-hidden', active ? 'false' : 'true');
                        });
                        dots.forEach(function (dot, i) {
                            var active = i === index;
                            dot.classList.toggle('is-active', active);
                            dot.setAttribute('aria-current', active ? 'true' : 'false');
                        });
                    }

                    function stop() {
                        if (timer) {
                            clearInterval(timer);
                            timer = null;
                        }
                    }

                    function start() {
                        if (reduceMotion) return;
                        stop();
                        timer = setInterval(function () { show(index + 1); }, interval);
                    }

                    var prev = slider.querySelector('.hero-prev');
                    var next = slider.querySelector('.hero-next');
                    if (prev) prev.addEventListener('click', function () { show(index - 1); start(); });
                    if (next) next.addEventListener('click', function () { show(index + 1); start(); });

                    dots.forEach(function (dot) {
                        dot.addEventListener('click', function () {
                            show(parseInt(dot.getAttribute('data-slide-to'), 10) || 0);
                            start();
                        });
                    });

                    // Pause while the user is interacting, resume afterwards.
                    slider.addEventListener('mouseenter', stop);
                    slider.addEventListener('mouseleave', start);
                    slider.addEventListener('focusin', stop);
                    slider.addEventListener('focusout', start);
                    document.addEventListener('visibilitychange', function () {
                        document.hidden ? stop() : start();
                    });

                    show(0);
                    start();
                })();
            </script>
        <?php $__env->stopPush(); ?>
    <?php endif; ?>

    
    <section id="about" class="relative bg-[#FFFFFF] pt-8 pb-12 lg:py-16">
        <div class="container mx-auto px-6 lg:px-16">
            <div class="grid lg:grid-cols-2 gap-8 lg:gap-10 items-center">
                <div>
                    <span class="inline-flex items-center gap-2 text-[#477694] text-[11px] font-bold uppercase tracking-[0.22em] mb-4"><span class="h-px w-6 accent-line"></span><?php echo e(\section_value('about', 'eyebrow', 'About InduHeat')); ?></span>
                    <h2 class="text-[#263746] text-3xl md:text-[2.6rem] font-extrabold leading-[1.1] tracking-tight mb-4"><?php echo e(\section_value('about', 'heading', 'Engineering the Future of Industrial Heating')); ?></h2>
                    <p id="about-description" class="read-more-content is-collapsed text-[#475569] text-base md:text-lg leading-[1.7] mb-2 whitespace-pre-line"><?php echo e(Str::of(\section_value('about', 'content'))->replace("\n", "\n\n")); ?></p>
                    <button type="button" class="read-more-toggle mb-3 inline-flex items-center gap-1.5 text-[#477694] text-sm font-semibold hover:text-[#263746] transition-colors lg:hidden" aria-expanded="false" aria-controls="about-description">
                        <span>Read More</span>
                        <i class="fa-solid fa-chevron-down text-[10px]"></i>
                    </button>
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
                    <a href="#contact" class="inline-flex items-center gap-2 text-[#477694] font-semibold hover:text-[#263746] transition-colors mt-2"><?php echo e(\setting('about_learn_more', 'Learn More')); ?> <i class="fa-solid fa-arrow-right-long text-xs"></i></a>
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

    
    <section id="products" class="relative bg-[#F5F5F5] py-12 lg:py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-16">
            <div class="text-center max-w-3xl mx-auto mb-8">
                <span class="inline-flex items-center gap-2 text-[#477694] text-[11px] font-bold uppercase tracking-[0.22em] mb-4"><span class="h-px w-6 accent-line"></span><?php echo e(\section_value('products', 'eyebrow', 'Our Machinery')); ?></span>
                <h2 class="text-[#263746] text-3xl md:text-[2.6rem] font-extrabold leading-[1.1] tracking-tight mb-5"><?php echo e(\section_value('products', 'heading', 'Induction Heating Machines Built for Performance')); ?></h2>
                <p class="text-[#64748B] text-base md:text-lg leading-relaxed"><?php echo e(\section_value('products', 'sub_heading', 'Explore our range of precision induction systems — engineered for repeatable results, low energy consumption and long service life.')); ?></p>
            </div>

            <?php if($products->count()): ?>
                <div class="max-w-3xl mx-auto mb-8">
                    <div class="flex flex-wrap items-end justify-between gap-3 mb-4">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#477694]">What We Do</span>
                            <h3 class="text-2xl md:text-3xl font-extrabold text-[#101D2D] tracking-tight">Hot Products</h3>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="<?php echo e(route('products.index')); ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-[#64748B] text-white text-[11px] sm:text-xs font-bold uppercase tracking-wide hover:bg-[#475569] transition-colors"><?php echo e(\setting('products_all_label', 'View All')); ?></a>
                            <a href="<?php echo e(\whatsapp_link(\setting('whatsapp_number'), 'Hello, I would like to know more about your hot products.')); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-white border border-[#DDE3E8] text-[#101D2D] text-[11px] sm:text-xs font-bold uppercase tracking-wide hover:bg-[#477694] hover:border-[#477694] hover:text-white transition-colors">Chat Now <i class="fa-solid fa-arrow-right text-[10px]"></i></a>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <?php $__currentLoopData = $products->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $hotProduct): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="hot-product-item <?php echo e($index === 0 ? 'is-open' : ''); ?> rounded-lg overflow-hidden border border-[#DDE3E8] bg-white shadow-sm" data-hot-product>
                                <button type="button" class="hot-product-toggle w-full flex items-center justify-between gap-3 px-4 py-3.5 text-left text-sm font-semibold text-[#101D2D] bg-white hover:bg-[#F1F5F9] transition-colors" aria-expanded="<?php echo e($index === 0 ? 'true' : 'false'); ?>" aria-controls="hot-product-panel-<?php echo e($index); ?>">
                                    <span class="line-clamp-1"><?php echo e($hotProduct->name); ?></span>
                                    <i class="hot-product-arrow fa-solid fa-arrow-right text-xs shrink-0"></i>
                                </button>
                                <div id="hot-product-panel-<?php echo e($index); ?>" class="hot-product-panel <?php echo e($index === 0 ? '' : 'hidden'); ?> border-t border-[#DDE3E8] bg-[#F8FAFB] p-4">
                                    <div class="flex items-start gap-4">
                                        <img src="<?php echo e($hotProduct->image_url); ?>" alt="<?php echo e($hotProduct->name); ?>" class="w-20 h-20 sm:w-24 sm:h-24 rounded-lg object-cover border border-[#DDE3E8] shrink-0" loading="lazy">
                                        <div class="min-w-0">
                                            <p class="text-xs sm:text-sm text-[#64748B] leading-relaxed line-clamp-2"><?php echo e($hotProduct->short_description); ?></p>
                                            <a href="<?php echo e(route('products.show', $hotProduct->slug)); ?>" class="inline-flex items-center gap-1.5 mt-2 text-xs sm:text-sm font-bold text-[#477694] hover:text-[#263746] transition-colors"><?php echo e(\setting('products_view_details_label', 'View Details')); ?> <i class="fa-solid fa-arrow-right-long text-[10px]"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="filter-chips grid grid-cols-2 gap-2 mb-6 sm:flex sm:flex-wrap sm:justify-center">
                <a href="<?php echo e(route('products.index')); ?>" class="flex items-center justify-center text-center px-3 sm:px-4 py-2 rounded-full text-xs sm:text-sm leading-tight font-semibold transition-colors <?php echo e($selectedCategory ? 'bg-white text-[#263746] hover:bg-[#477694] hover:text-white border border-[#AEB6BB]/50' : 'bg-[#477694] text-white shadow-md'); ?>"><?php echo e(\setting('products_all_label', 'All Products')); ?></a>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('products.index', ['category' => $cat->slug])); ?>" class="flex items-center justify-center text-center px-3 sm:px-4 py-2 rounded-full text-xs sm:text-sm leading-tight font-medium transition-colors <?php echo e($selectedCategory && $selectedCategory->id === $cat->id ? 'bg-[#477694] text-white shadow-md' : 'bg-white text-[#263746] hover:bg-[#477694] hover:text-white border border-[#AEB6BB]/50'); ?>"><?php echo e($cat->name); ?></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-3 sm:gap-5">
                <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <article class="group bg-[#FFFFFF] rounded-xl sm:rounded-2xl overflow-hidden border border-[#AEB6BB]/40 shadow-sm hover:shadow-xl transition-all duration-300 sm:hover:-translate-y-1.5 flex flex-col">
                        <a href="<?php echo e(route('products.show', $product->slug)); ?>" class="block overflow-hidden relative bg-white">
                            <img src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-32 sm:h-48 lg:h-60 object-cover group-hover:scale-[1.04] transition-transform duration-500" loading="lazy">
                            <?php if($product->is_featured): ?>
                                <span class="absolute top-2 left-2 sm:top-3 sm:left-3 bg-[#477694] text-white text-[8px] sm:text-[10px] font-extrabold uppercase tracking-wide px-1.5 sm:px-2.5 py-0.5 sm:py-1 rounded sm:rounded-md shadow-md"><?php echo e(\setting('products_featured_label', 'Featured')); ?></span>
                            <?php endif; ?>
                        </a>
                        <div class="p-3 sm:p-6 flex flex-col flex-grow">
                            <div class="flex items-center gap-3 mb-1.5 sm:mb-3">
                                <span class="text-[9px] sm:text-[11px] font-bold uppercase tracking-wider text-[#477694] line-clamp-1"><?php echo e($product->category?->name); ?></span>
                            </div>
                            <h3 class="text-sm sm:text-xl font-extrabold mb-1.5 sm:mb-3 leading-snug sm:leading-tight tracking-tight line-clamp-2">
                                <a href="<?php echo e(route('products.show', $product->slug)); ?>" class="text-[#101D2D] sm:text-[#263746] hover:text-[#477694] transition-colors"><?php echo e($product->name); ?></a>
                            </h3>
                            <p class="text-[#64748B] text-[11px] sm:text-sm leading-relaxed mb-3 sm:mb-5 flex-grow line-clamp-2 md:line-clamp-3"><?php echo e($product->short_description); ?></p>
                            <a href="<?php echo e(route('products.show', $product->slug)); ?>" class="inline-flex w-full sm:w-auto items-center justify-center gap-1.5 sm:gap-2 px-2.5 py-1.5 sm:px-4 sm:py-2.5 rounded-md sm:rounded-lg border border-[#AEB6BB] bg-white text-[11px] sm:text-sm font-bold text-[#101D2D] sm:text-[#263746] hover:bg-[#477694] hover:border-[#477694] hover:text-white transition-colors"><?php echo e(\setting('products_view_details_label', 'View Details')); ?> <i class="fa-solid fa-arrow-right-long text-[9px] sm:text-xs"></i></a>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-span-2 md:col-span-3 text-center text-[#64748B] py-16"><?php echo e(\setting('products_empty_label', 'No products found for this category.')); ?></div>
                <?php endif; ?>
            </div>

            <div class="text-center mt-8">
                <a href="<?php echo e(route('products.index')); ?>" class="inline-flex items-center gap-2 px-7 py-3.5 bg-white border border-[#477694] text-[#477694] rounded-full font-semibold hover:bg-[#477694] hover:text-white transition-all shadow-sm"><?php echo e(\setting('products_view_all_label', 'View All Products')); ?> <i class="fa-solid fa-arrow-right-long text-sm"></i></a>
            </div>
        </div>
    </section>

    
    <section id="industries" class="relative bg-[#FFFFFF] py-12 lg:py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-16">
            <div class="max-w-2xl mb-8">
                <span class="block text-[11px] font-bold uppercase tracking-[0.22em] text-[#E8832A] mb-3"><?php echo e(\section_value('industries', 'eyebrow', 'Application')); ?></span>
                <h2 class="text-[#101D2D] text-3xl md:text-[2.4rem] font-extrabold leading-[1.12] tracking-tight mb-4"><?php echo e(\section_value('industries', 'heading', 'Our products are suitable for different industry needs')); ?></h2>
                <p class="text-[#64748B] text-sm md:text-base leading-[1.8]"><?php echo e(\section_value('industries', 'sub_heading', 'Provides overall plant design for steel smelting, rolling, casting, forging, and heat treatment, as well as solutions for the recycling of scrap metal such as steel, copper, and aluminum.')); ?></p>
            </div>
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
                <?php $__empty_1 = true; $__currentLoopData = $industries->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $industry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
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

    
    <section id="why-choose" class="relative bg-[#F5F5F5] py-12 lg:py-16">
        <div class="container mx-auto px-6 lg:px-16">
            <div class="text-center max-w-3xl mx-auto mb-8">
                <span class="inline-flex items-center gap-2 text-[#477694] text-[11px] font-bold uppercase tracking-[0.22em] mb-4"><span class="h-px w-6 accent-line"></span><?php echo e(\section_value('why_choose', 'eyebrow', 'Why Choose Us')); ?></span>
                <h2 class="text-[#263746] text-3xl md:text-[2.6rem] font-extrabold leading-[1.05] tracking-tight mb-5"><?php echo e(\section_value('why_choose', 'heading', 'Engineered Advantage, Proven in Production')); ?></h2>
                <p class="text-[#64748B] text-base md:text-lg leading-relaxed"><?php echo e(\section_value('why_choose', 'sub_heading', 'We combine advanced power electronics with practical engineering to deliver induction heating systems that keep your operation productive.')); ?></p>
            </div>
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

    
    <section id="gallery" class="relative bg-[#FFFFFF] py-12 lg:py-16">
        <div class="container mx-auto px-6 lg:px-16">
            <div class="text-center max-w-3xl mx-auto mb-8">
                <span class="inline-flex items-center gap-2 text-[#477694] text-[11px] font-bold uppercase tracking-[0.22em] mb-4"><span class="h-px w-6 accent-line"></span><?php echo e(\section_value('gallery', 'eyebrow', 'Machinery Gallery')); ?></span>
                <h2 class="text-[#263746] text-3xl md:text-[2.6rem] font-extrabold leading-[1.05] tracking-tight mb-5"><?php echo e(\section_value('gallery', 'heading', 'Inside Our Engineering & Production')); ?></h2>
                <p class="text-[#64748B] text-base md:text-lg leading-relaxed"><?php echo e(\section_value('gallery', 'sub_heading', 'A closer look at the machines, applications and precision work behind every InduHeat system.')); ?></p>
            </div>
            <div class="grid md:grid-cols-4 gap-4">
                <?php $__empty_1 = true; $__currentLoopData = $gallery; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <a href="<?php echo e($image->image_url); ?>" class="group relative overflow-hidden rounded-2xl aspect-[4/3] block shadow-sm hover:shadow-xl border border-[#AEB6BB]/40 transition-shadow" data-lightbox="gallery">
                        <img src="<?php echo e($image->image_url); ?>" alt="<?php echo e($image->title ?? 'Industrial machinery'); ?>" class="w-full h-full object-cover group-hover:scale-[1.05] transition-transform duration-700" loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#263746]/70 via-transparent to-transparent"></div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-span-4 text-center text-[#64748B] py-12"><?php echo e(\setting('gallery_empty_label', 'Gallery images coming soon.')); ?></div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    
    <section class="relative overflow-hidden">
        <img src="<?php echo e(\media_url(\section_value('cta', 'image'), 'uploads/seed/cta-welding.jpg')); ?>" alt="Industrial heating production" class="absolute inset-0 w-full h-full object-cover opacity-30" loading="lazy">
        <div class="absolute inset-0 bg-gradient-to-r from-[#263746] via-[#263746]/95 to-[#477694]/90"></div>
        <div class="relative container mx-auto px-6 lg:px-16 py-12 lg:py-16 text-center">
            <span class="inline-flex items-center gap-2 text-[#AEB6BB] text-[11px] font-bold uppercase tracking-[0.22em] mb-4"><span class="h-px w-6 accent-line"></span><?php echo e(\section_value('cta', 'eyebrow', 'Start a Conversation')); ?></span>
            <h2 class="text-white text-3xl md:text-[2.8rem] font-extrabold leading-[1.1] mb-6 tracking-tight"><?php echo e(\section_value('cta', 'heading', 'Looking for the Right Induction Heating Solution?')); ?></h2>
            <p class="text-[#F5F5F5]/85 text-base md:text-lg mb-8 max-w-2xl mx-auto leading-relaxed"><?php echo e(\section_value('cta', 'content', 'Contact our team to discuss your industrial heating requirements. We will help you specify the right machine, coil and process parameters for your application.')); ?></p>
            <a href="#contact" class="inline-flex items-center gap-2 px-8 py-4 bg-[#477694] text-white rounded-full font-extrabold hover:bg-[#38607a] transition-all shadow-[0_8px_30px_rgba(71,118,148,0.35)]"><?php echo e(\setting('cta_btn_label', 'Request a Quote')); ?> <i class="fa-solid fa-arrow-right-long"></i></a>
        </div>
    </section>

    
    <section id="contact" class="relative bg-[#F5F5F5] py-12 lg:py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-16">
            <?php
                $socials = [
                    'social_facebook' => ['icon' => 'fa-facebook-f', 'label' => 'Facebook'],
                    'social_instagram' => ['icon' => 'fa-instagram', 'label' => 'Instagram'],
                    'social_linkedin' => ['icon' => 'fa-linkedin-in', 'label' => 'LinkedIn'],
                    'social_x' => ['icon' => 'fa-x-twitter', 'label' => 'X'],
                    'social_youtube' => ['icon' => 'fa-youtube', 'label' => 'YouTube'],
                ];
                $activeSocials = array_filter($socials, fn ($item, $key) => filled(\setting($key)), ARRAY_FILTER_USE_BOTH);
                $contactProducts = $products->take(6);
            ?>

            <div class="max-w-xl mx-auto bg-white border border-[#DDE3E8] rounded-2xl shadow-sm overflow-hidden">
                
                <div class="grid grid-cols-2 gap-x-4 gap-y-5 p-5 sm:p-6 bg-[#F8FAFB]">
                    <div class="flex items-start gap-3 min-w-0">
                        <i class="fa-regular fa-envelope text-lg text-[#477694] mt-0.5 shrink-0"></i>
                        <div class="min-w-0">
                            <div class="text-[11px] font-semibold text-[#64748B]"><?php echo e(\setting('contact_email_info_label', 'Email')); ?></div>
                            <a href="<?php echo e(\mail_link(\setting('email'))); ?>" class="text-sm font-bold text-[#101D2D] hover:text-[#477694] transition-colors break-all"><?php echo e(\setting('email', 'info@induheat.com')); ?></a>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 min-w-0 border-l border-[#DDE3E8] pl-4">
                        <i class="fa-solid fa-phone text-lg text-[#477694] mt-0.5 shrink-0"></i>
                        <div class="min-w-0">
                            <div class="text-[11px] font-semibold text-[#64748B]">Tel</div>
                            <a href="<?php echo e(\tel_link(\setting('phone_secondary') ?: \setting('phone'))); ?>" class="text-sm font-bold text-[#101D2D] hover:text-[#477694] transition-colors"><?php echo e(\setting('phone_secondary') ?: \setting('phone', '+92 42 3567 8900')); ?></a>
                        </div>
                    </div>
                    <div class="col-span-2 flex items-start gap-3 border-t border-[#DDE3E8] pt-4">
                        <i class="fa-brands fa-whatsapp text-lg text-[#477694] mt-0.5 shrink-0"></i>
                        <div class="min-w-0">
                            <div class="text-[11px] font-semibold text-[#64748B]">Phone / WhatsApp / Wechat</div>
                            <a href="<?php echo e(\whatsapp_link(\setting('whatsapp_number'), 'Hello, I would like to inquire about induction heating machinery.')); ?>" target="_blank" rel="noopener noreferrer" class="text-sm font-bold text-[#101D2D] hover:text-[#477694] transition-colors"><?php echo e(\setting('whatsapp_number', '+92 300 123 4567')); ?></a>
                        </div>
                    </div>
                </div>

                
                <div class="p-5 sm:p-6 border-t border-[#DDE3E8]">
                    <h3 class="text-base font-extrabold text-[#101D2D] mb-1"><?php echo e(\setting('footer_products_heading', 'Products')); ?></h3>
                    <span class="block w-9 h-0.5 bg-[#477694] mb-4"></span>
                    <div class="grid grid-cols-2 gap-x-4 gap-y-2.5">
                        <?php $__empty_1 = true; $__currentLoopData = $contactProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contactProduct): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <a href="<?php echo e(route('products.show', $contactProduct->slug)); ?>" class="flex items-start gap-1.5 text-[13px] leading-snug text-[#334155] hover:text-[#477694] transition-colors">
                                <span class="text-[#477694] font-bold shrink-0">&rarr;</span>
                                <span class="line-clamp-2"><?php echo e($contactProduct->name); ?></span>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <a href="<?php echo e(route('products.index')); ?>" class="col-span-2 text-[13px] font-semibold text-[#477694] hover:text-[#263746] transition-colors"><?php echo e(\setting('products_view_all_label', 'View All Products')); ?></a>
                        <?php endif; ?>
                    </div>
                </div>

                
                <?php if(count($activeSocials)): ?>
                    <div class="px-5 sm:px-6 pb-5 sm:pb-6">
                        <h3 class="text-base font-extrabold text-[#101D2D] mb-3"><?php echo e(\setting('footer_social_heading', 'Follow us')); ?></h3>
                        <div class="flex flex-wrap items-center gap-2">
                            <?php $__currentLoopData = $activeSocials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $social): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e(\setting($key)); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo e($social['label']); ?>"
                                   class="w-9 h-9 rounded-full bg-[#EAF1F6] text-[#477694] flex items-center justify-center hover:bg-[#477694] hover:text-white transition-colors">
                                    <i class="fa-brands <?php echo e($social['icon']); ?> text-sm"></i>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php endif; ?>

                
                <div class="p-5 sm:p-6 border-t border-[#DDE3E8]">
                    <h3 class="text-base font-extrabold text-[#101D2D] mb-1"><?php echo e(\setting('contact_form_heading', 'Fill in the Inquiry')); ?></h3>
                    <span class="block w-9 h-0.5 bg-[#477694] mb-4"></span>
                    <form method="POST" action="<?php echo e(route('inquiry.store')); ?>" id="quote-form" class="space-y-3">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="source" value="quote">
                        <input type="hidden" name="form_time" value="<?php echo e(time()); ?>">
                        <input type="text" name="name" value="<?php echo e(old('name')); ?>" placeholder="Name*" required aria-label="Name" class="w-full px-4 py-3 rounded-md bg-white border border-[#DDE3E8] text-[#101D2D] placeholder-[#64748B] focus:outline-none focus:border-[#477694] focus:ring-1 focus:ring-[#477694]/25 transition-all text-sm">
                        <input type="email" name="email" value="<?php echo e(old('email')); ?>" placeholder="Email*" required aria-label="Email" class="w-full px-4 py-3 rounded-md bg-white border border-[#DDE3E8] text-[#101D2D] placeholder-[#64748B] focus:outline-none focus:border-[#477694] focus:ring-1 focus:ring-[#477694]/25 transition-all text-sm">
                        <input type="tel" name="phone" value="<?php echo e(old('phone')); ?>" placeholder="Phone*" required aria-label="Phone" class="w-full px-4 py-3 rounded-md bg-white border border-[#DDE3E8] text-[#101D2D] placeholder-[#64748B] focus:outline-none focus:border-[#477694] focus:ring-1 focus:ring-[#477694]/25 transition-all text-sm">
                        <input type="text" name="country" value="<?php echo e(old('country')); ?>" placeholder="Country" aria-label="Country" class="w-full px-4 py-3 rounded-md bg-white border border-[#DDE3E8] text-[#101D2D] placeholder-[#64748B] focus:outline-none focus:border-[#477694] focus:ring-1 focus:ring-[#477694]/25 transition-all text-sm">
                        <textarea name="message" rows="4" placeholder="Message*" required aria-label="Message" class="w-full px-4 py-3 rounded-md bg-white border border-[#DDE3E8] text-[#101D2D] placeholder-[#64748B] focus:outline-none focus:border-[#477694] focus:ring-1 focus:ring-[#477694]/25 transition-all text-sm resize-y"><?php echo e(old('message')); ?></textarea>
                        <?php if($errors->any()): ?>
                            <div class="text-red-500 text-sm space-y-1"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div><?php echo e($err); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
                        <?php endif; ?>
                        <button type="submit" class="w-full py-3.5 bg-[#477694] text-white rounded-md font-extrabold text-sm hover:bg-[#38607a] transition-all shadow-sm"><?php echo e(\setting('contact_submit_label', 'Send Message')); ?></button>
                        <input type="text" name="website" class="hidden" tabindex="-1" aria-hidden="true" autocomplete="off">
                    </form>
                </div>
            </div>
        </div>
    </section>

    <?php if(session('success')): ?>
        <div id="success-toast" class="fixed bottom-6 right-6 z-50 bg-[#263746] border border-[#477694] text-white px-6 py-4 rounded-2xl shadow-2xl animate-fade-up max-w-md text-sm leading-relaxed">
            <div class="flex items-start gap-3">
                <i class="fa-solid fa-check-circle text-[#477694] mt-0.5"></i>
                <span><?php echo e(session('success')); ?></span>
            </div>
        </div>
    <?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.frontend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website 2\resources\views/home.blade.php ENDPATH**/ ?>