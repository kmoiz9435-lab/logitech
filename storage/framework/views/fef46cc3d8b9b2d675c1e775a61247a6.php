

<?php $__env->startSection('content'); ?>

    
    <?php
        $heroDefaultContent = \section_value('hero', 'content');
        if (empty($heroDefaultContent) || str_starts_with(trim($heroDefaultContent), '{')) {
            $heroDefaultContent = 'We provide advanced induction heating machinery designed for precision, efficiency, reliability, and demanding industrial applications.';
        }

        // Har slide ka apna image + heading/content; pehli slide admin-panel se aati hai.
        $heroSlides = collect([
            [
                'src' => \media_url(\section_value('hero', 'image'), 'uploads/seed/hero-induction.jpg') . '?v=' . time(),
                'alt' => 'Industrial induction heating machinery',
                'eyebrow' => \section_value('hero', 'eyebrow', 'Precision Induction Technology'),
                'heading' => \section_value('hero', 'heading', 'Advanced Induction Heating Solutions'),
                'sub_heading' => \section_value('hero', 'sub_heading', 'Precision Engineering. Efficient Heating. Industrial Performance.'),
                'content' => $heroDefaultContent,
            ],
            [
                'src' => asset('uploads/content/induction_ring_machine.jpg'),
                'alt' => 'Induction melting furnace in operation',
                'eyebrow' => 'Induction Melting Technology',
                'heading' => 'Induction Melting Furnace',
                'sub_heading' => 'Fast Melting. Uniform Temperature. Energy Efficiency.',
                'content' => 'Medium-frequency induction melting furnaces deliver rapid, uniform melting with low energy consumption for steel, copper, aluminium and precious metals.',
            ],
            [
                'src' => asset('uploads/seed/gallery-3.jpg'),
                'alt' => 'Precision induction welding in production',
                'eyebrow' => 'Welding & Brazing Solutions',
                'heading' => 'Induction Welding & Brazing',
                'sub_heading' => 'Clean Joints. Repeatable Heat. Higher Productivity.',
                'content' => 'Induction welding and brazing systems deliver fast, localized heating for strong, clean joints across automotive, tooling and industrial assemblies.',
            ],
            [
                'src' => asset('uploads/seed/gallery-5.jpg'),
                'alt' => 'Induction hardening and heat treatment workshop',
                'eyebrow' => 'Hardening & Heat Treatment',
                'heading' => 'Induction Hardening & Heat Treatment',
                'sub_heading' => 'Hardened Surfaces. Controlled Depth. Longer Service Life.',
                'content' => 'Our induction hardening and heat-treatment systems harden shafts, gears and critical components with precise temperature control and repeatable results.',
            ],
        ])->map(function ($slide) {
            $rawHeading = $slide['heading'];
            $slide['heading_html'] = Str::contains($rawHeading, 'Induction')
                ? Str::replace('Induction', '<span class="text-[#366787]">Induction</span>', e($rawHeading))
                : e($rawHeading);

            return $slide;
        })->unique('src')->values();

        // Auto-change interval in milliseconds (default 3 seconds).
        $heroSlideInterval = max(1500, (int) \setting('hero_slide_interval', 3000));
    ?>
    <section id="home" class="hero-slider relative mt-14 sm:mt-16 lg:mt-20 min-h-[45vh] sm:min-h-[60vh] lg:min-h-[88vh] flex items-center overflow-hidden bg-white">
        
        <div class="absolute inset-0 z-0">
            <?php $__currentLoopData = $heroSlides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="hero-slide absolute inset-0 <?php echo e($index === 0 ? 'is-active' : ''); ?>" data-slide="<?php echo e($index); ?>">
                    <img src="<?php echo e($slide['src']); ?>" alt="<?php echo e($slide['alt']); ?>" class="w-full h-full object-cover object-right" loading="<?php echo e($index === 0 ? 'eager' : 'lazy'); ?>">
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            
            <div class="hero-veil-a absolute inset-0 bg-gradient-to-r from-white via-white/85 md:via-white/60 to-transparent/10 backdrop-blur-[2px] z-10 pointer-events-none"></div>
            <div class="hero-veil-b absolute inset-y-0 left-0 w-full md:w-3/5 bg-gradient-to-r from-white/85 via-white/65 to-transparent backdrop-blur-[3px] z-10 pointer-events-none"></div>
        </div>

        <div class="hero-inner relative z-20 container mx-auto px-6 lg:px-16 pt-20 pb-14 lg:pt-32 lg:pb-24">
            <div class="max-w-2xl lg:max-w-3xl">
                <?php $__currentLoopData = $heroSlides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="hero-content <?php echo e($index === 0 ? 'is-active' : ''); ?>" data-slide-content="<?php echo e($index); ?>" aria-hidden="<?php echo e($index === 0 ? 'false' : 'true'); ?>">
                        
                        <div class="hero-eyebrow hero-anim flex items-center gap-3 mb-4">
                            <span class="h-0.5 w-8 bg-[#366787]"></span>
                            <span class="text-[#366787] font-bold text-xs uppercase tracking-[0.22em]">
                                <?php echo e($slide['eyebrow']); ?>

                            </span>
                        </div>

                        
                        <h1 class="hero-heading hero-anim text-[#101D2D] text-3xl sm:text-4xl lg:text-[2.9rem] xl:text-[3.25rem] 2xl:text-[3.5rem] font-extrabold leading-[1.08] tracking-[-0.03em] mb-5">
                            <?php echo $slide['heading_html']; ?>

                        </h1>

                        
                        <h2 class="hero-subheading hero-anim text-xs sm:text-sm text-[#366787] font-bold uppercase tracking-[0.2em] mb-5 leading-[1.8]">
                            <?php echo e($slide['sub_heading']); ?>

                        </h2>

                        
                        <p class="hero-desc hero-anim text-sm md:text-base text-[#334155] mb-8 max-w-xl leading-[1.85] border-l-2 border-[#366787] pl-4 font-medium">
                            <?php echo e($slide['content']); ?>

                        </p>

                        
                        <div class="hero-actions hero-anim flex flex-row flex-wrap sm:flex-nowrap items-center gap-3">
                            <a href="#products" class="hero-btn hero-btn-primary inline-flex items-center justify-center gap-2 px-7 py-3.5 bg-[#366787] hover:bg-[#28526e] text-white rounded-full font-bold text-sm shadow-md hover:-translate-y-0.5 transition-all">
                                <?php echo e(\setting('hero_primary_btn', 'Explore Our Products')); ?> <i class="fa-solid fa-arrow-right text-xs"></i>
                            </a>
                            <a href="#quote" class="hero-btn hero-btn-secondary inline-flex items-center justify-center gap-2 px-7 py-3.5 bg-white border border-[#101D2D] text-[#101D2D] hover:bg-gray-50 rounded-full font-semibold text-sm shadow-sm hover:-translate-y-0.5 transition-all">
                                <?php echo e(\setting('hero_secondary_btn', 'Request a Quote')); ?> <i class="fa-regular fa-paper-plane text-xs"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <?php if($heroSlides->count() > 1): ?>
            
            <div class="hero-slider-controls absolute bottom-2 right-4 lg:bottom-4 lg:right-16 z-30 flex items-center gap-3 sm:gap-4">
                <button type="button" class="hero-prev w-10 h-10 flex items-center justify-center text-white drop-shadow-[0_2px_4px_rgba(0,0,0,0.55)] hover:text-[#dce8f2] transition-colors" aria-label="Previous slide">
                    <i class="fa-solid fa-chevron-left text-2xl"></i>
                </button>
                <div class="hero-dots flex items-center gap-2">
                    <?php $__currentLoopData = $heroSlides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button type="button" class="hero-dot h-2.5 rounded-full <?php echo e($index === 0 ? 'is-active' : ''); ?>" data-slide-to="<?php echo e($index); ?>" aria-label="Go to slide <?php echo e($index + 1); ?>" aria-current="<?php echo e($index === 0 ? 'true' : 'false'); ?>"></button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <button type="button" class="hero-next w-10 h-10 flex items-center justify-center text-white drop-shadow-[0_2px_4px_rgba(0,0,0,0.55)] hover:text-[#dce8f2] transition-colors" aria-label="Next slide">
                    <i class="fa-solid fa-chevron-right text-2xl"></i>
                </button>
            </div>
        <?php endif; ?>

        
        <div class="absolute bottom-0 left-0 right-0 z-20 pointer-events-none overflow-hidden leading-none">
            <svg class="hero-wave w-full h-12 sm:h-20 lg:h-28" viewBox="0 0 1440 100" fill="none" preserveAspectRatio="none">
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
                    var contents = Array.prototype.slice.call(slider.querySelectorAll('.hero-content'));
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
                        // Hide every text block first, then re-show the active one
                        // so its entrance animation replays on every slide change.
                        contents.forEach(function (content) {
                            content.classList.remove('is-active');
                            content.setAttribute('aria-hidden', 'true');
                        });
                        if (contents[index]) {
                            void contents[index].offsetWidth;
                            contents[index].classList.add('is-active');
                            contents[index].setAttribute('aria-hidden', 'false');
                        }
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
    
    <section id="products" class="relative bg-[#F5F5F5] py-12 lg:py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-16">
            <div class="products-intro text-center max-w-3xl mx-auto mb-8">
                <span class="inline-flex items-center gap-2 text-[#477694] text-[11px] font-bold uppercase tracking-[0.22em] mb-4"><span class="h-px w-6 accent-line"></span><?php echo e(\section_value('products', 'eyebrow', 'Our Machinery')); ?></span>
                <h2 class="text-[#263746] text-3xl md:text-[2.6rem] font-extrabold leading-[1.1] tracking-tight mb-5"><?php echo e(\section_value('products', 'heading', 'Induction Heating Machines Built for Performance')); ?></h2>
                <p class="text-[#64748B] text-base md:text-lg leading-relaxed"><?php echo e(\section_value('products', 'sub_heading', 'Explore our range of precision induction systems — engineered for repeatable results, low energy consumption and long service life.')); ?></p>
            </div>

            <?php if($products->count()): ?>
                <div class="mb-8">
                    <div class="hot-products-head flex flex-wrap items-end justify-between gap-3 mb-4">
                        <div>
                            <span class="hot-products-eyebrow text-[11px] font-bold uppercase tracking-[0.22em] text-[#477694]">What We Do</span>
                            <h3 class="text-2xl md:text-3xl font-extrabold text-[#101D2D] tracking-tight">Hot Products</h3>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="<?php echo e(route('products.index')); ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-[#64748B] text-white text-[11px] sm:text-xs font-bold uppercase tracking-wide hover:bg-[#475569] transition-colors"><?php echo e(\setting('products_all_label', 'View All')); ?> <i class="fa-solid fa-arrow-right text-[10px]"></i></a>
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

            
            <div class="grid lg:grid-cols-4 gap-5 lg:gap-6 items-start">
                
                <aside class="hidden lg:block lg:col-span-1">
                    <div class="space-y-2.5">
                        <a href="<?php echo e(route('products.index')); ?>" class="flex items-center justify-between gap-3 px-4 py-3.5 rounded-lg border text-sm font-bold transition-all <?php echo e($selectedCategory ? 'bg-white text-[#263746] border-[#AEB6BB]/40 hover:bg-[#477694] hover:text-white hover:border-[#477694]' : 'bg-[#477694] text-white border-[#477694] shadow-md'); ?>">
                            <span><?php echo e(\setting('products_all_label', 'All Products')); ?></span>
                            <i class="fa-solid fa-arrow-right text-[10px] shrink-0"></i>
                        </a>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('products.index', ['category' => $cat->slug])); ?>" class="flex items-center justify-between gap-3 px-4 py-3.5 rounded-lg border text-sm font-semibold transition-all <?php echo e($selectedCategory && $selectedCategory->id === $cat->id ? 'bg-[#477694] text-white border-[#477694] shadow-md' : 'bg-white text-[#263746] border-[#AEB6BB]/40 hover:bg-[#477694] hover:text-white hover:border-[#477694]'); ?>">
                            <span class="line-clamp-1"><?php echo e($cat->name); ?></span>
                            <i class="fa-solid fa-arrow-right text-[10px] shrink-0"></i>
                        </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </aside>

                
                <div class="lg:col-span-3">
                    
                    <div class="filter-chips grid grid-cols-2 gap-2 mb-6 lg:hidden">
                        <a href="<?php echo e(route('products.index')); ?>" class="flex items-center justify-center text-center px-3 sm:px-4 py-2 rounded-full text-xs sm:text-sm leading-tight font-semibold transition-colors <?php echo e($selectedCategory ? 'bg-white text-[#263746] hover:bg-[#477694] hover:text-white border border-[#AEB6BB]/50' : 'bg-[#477694] text-white shadow-md'); ?>"><?php echo e(\setting('products_all_label', 'All Products')); ?></a>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('products.index', ['category' => $cat->slug])); ?>" class="flex items-center justify-center text-center px-3 sm:px-4 py-2 rounded-full text-xs sm:text-sm leading-tight font-medium transition-colors <?php echo e($selectedCategory && $selectedCategory->id === $cat->id ? 'bg-[#477694] text-white shadow-md' : 'bg-white text-[#263746] hover:bg-[#477694] hover:text-white border border-[#AEB6BB]/50'); ?>"><?php echo e($cat->name); ?></a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3 sm:gap-5">
                <?php $__empty_1 = true; $__currentLoopData = $products->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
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
                </div>
            </div>

            <div class="text-center mt-8">
                <a href="<?php echo e(route('products.index')); ?>" class="inline-flex items-center gap-2 px-7 py-3.5 bg-white border border-[#477694] text-[#477694] rounded-full font-semibold hover:bg-[#477694] hover:text-white transition-all shadow-sm"><?php echo e(\setting('products_view_all_label', 'View All Products')); ?> <i class="fa-solid fa-arrow-right-long text-sm"></i></a>
            </div>
        </div>
    </section>

    
    <section id="applications" class="relative bg-[#FFFFFF] py-12 lg:py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-16">
            <div class="text-center max-w-3xl mx-auto mb-8">
                <span class="inline-flex items-center gap-2 text-[#477694] text-[11px] font-bold uppercase tracking-[0.22em] mb-4"><span class="h-px w-6 accent-line"></span><?php echo e(\section_value('applications', 'eyebrow', 'Applications')); ?></span>
                <h2 class="text-[#263746] text-3xl md:text-[2.6rem] font-extrabold leading-[1.05] tracking-tight mb-5"><?php echo e(\section_value('applications', 'heading', 'Applications')); ?></h2>
                <p class="text-[#64748B] text-base md:text-lg leading-relaxed"><?php echo e(\section_value('applications', 'sub_heading', 'Discover how our induction heating and melting systems are used across industrial processes.')); ?></p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-3 sm:gap-5">
                <?php $__empty_1 = true; $__currentLoopData = $applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $application): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php if($application->image): ?>
                        <a href="<?php echo e(route('applications.show', $application)); ?>" class="group relative block overflow-hidden rounded-xl sm:rounded-2xl border border-[#AEB6BB]/40 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 bg-[#263746]">
                            <img src="<?php echo e($application->image_url); ?>" alt="<?php echo e($application->title); ?><?php echo e($application->short_description ? ' – ' . $application->short_description : ''); ?>" class="w-full aspect-[254/215] object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
                            <span class="absolute bottom-3 right-3 w-9 h-9 rounded-full bg-[#477694] text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity shadow-lg pointer-events-none">
                                <i class="fa-solid fa-arrow-right text-xs"></i>
                            </span>
                        </a>
                    <?php else: ?>
                        <a href="<?php echo e(route('applications.show', $application)); ?>" class="group bg-white rounded-xl sm:rounded-2xl overflow-hidden border border-[#AEB6BB]/40 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col">
                            <div class="relative overflow-hidden bg-[#263746] aspect-[4/3]">
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-[#263746] to-[#477694]">
                                    <i class="fa-solid fa-fire text-6xl text-white/25"></i>
                                </div>
                            </div>
                            <div class="p-4 sm:p-6 flex flex-col flex-grow">
                                <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-[#477694] mb-1.5"><?php echo e(\setting('company_name', 'InduHeat Systems')); ?></span>
                                <h3 class="text-base sm:text-xl font-extrabold text-[#263746] leading-snug group-hover:text-[#477694] transition-colors"><?php echo e($application->title); ?></h3>
                                <?php if($application->short_description): ?>
                                    <p class="text-[#64748B] text-xs sm:text-sm leading-relaxed mt-2 line-clamp-2"><?php echo e($application->short_description); ?></p>
                                <?php endif; ?>
                            </div>
                        </a>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-span-full text-center text-[#64748B] py-16">
                        <i class="fa-solid fa-fire text-5xl mb-4 block text-[#AEB6BB]"></i>
                        <?php echo e(\setting('applications_empty_label', 'No applications yet.')); ?>

                    </div>
                <?php endif; ?>
            </div>

            <div class="text-center mt-8">
                <a href="<?php echo e(route('applications.index')); ?>" class="inline-flex items-center gap-2 px-7 py-3.5 bg-white border border-[#477694] text-[#477694] rounded-full font-semibold hover:bg-[#477694] hover:text-white transition-all shadow-sm"><?php echo e(\setting('applications_view_all_label', 'View All Applications')); ?> <i class="fa-solid fa-arrow-right-long text-sm"></i></a>
            </div>
        </div>
    </section>

    
    <section id="clients" class="relative bg-[#F5F5F5] py-12 lg:py-16">
            <div class="container mx-auto px-6 lg:px-16">
                <div class="text-center max-w-3xl mx-auto mb-8">
                    <span class="inline-flex items-center gap-2 text-[#477694] text-[11px] font-bold uppercase tracking-[0.22em] mb-4"><span class="h-px w-6 accent-line"></span><?php echo e(\section_value('clients', 'eyebrow', 'Trusted By')); ?></span>
                    <h2 class="text-[#263746] text-3xl md:text-[2.6rem] font-extrabold leading-[1.05] tracking-tight mb-5"><?php echo e(\section_value('clients', 'heading', 'Our Clients')); ?></h2>
                    <p class="text-[#64748B] text-base md:text-lg leading-relaxed"><?php echo e(\section_value('clients', 'sub_heading', 'Companies that trust our induction heating systems in their production lines.')); ?></p>
                </div>
                <?php if($clients->count()): ?>
                    <div class="grid grid-cols-3 lg:grid-cols-4 gap-2.5 sm:gap-4">
                        <?php $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $client): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $clientTag = $client->website_url ? 'a' : 'div'; ?>
                            <<?php echo e($clientTag); ?> <?php if($client->website_url): ?> href="<?php echo e($client->website_url); ?>" target="_blank" rel="noopener noreferrer" <?php endif; ?> class="group bg-white rounded-xl border border-[#AEB6BB]/40 h-20 sm:h-28 flex items-center justify-center p-2 sm:p-3 shadow-sm hover:shadow-md hover:border-[#477694] transition-all">
                                <?php if($client->logo): ?>
                                    <img src="<?php echo e($client->logo_url); ?>" alt="<?php echo e($client->name); ?>" class="max-h-10 sm:max-h-16 max-w-full object-contain transition-transform duration-300 group-hover:scale-105" loading="lazy">
                                <?php else: ?>
                                    <span class="text-center text-[11px] sm:text-base font-extrabold leading-tight break-words text-[#263746] group-hover:text-[#477694] transition-colors"><?php echo e($client->name); ?></span>
                                <?php endif; ?>
                            </<?php echo e($clientTag); ?>>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php else: ?>
                    <p class="text-center text-[#64748B] py-4"><?php echo e(\setting('clients_empty_label', 'Client logos coming soon.')); ?></p>
                <?php endif; ?>
            </div>
        </section>

    
    <section id="contact" class="relative bg-[#FFFFFF] py-12 lg:py-16">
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
            ?>

            <div class="text-center max-w-3xl mx-auto mb-8">
                <span class="inline-flex items-center gap-2 text-[#477694] text-[11px] font-bold uppercase tracking-[0.22em] mb-4"><span class="h-px w-6 accent-line"></span><?php echo e(\section_value('contact', 'eyebrow', 'Contact Us')); ?></span>
                <h2 class="text-[#263746] text-3xl md:text-[2.6rem] font-extrabold leading-[1.05] tracking-tight mb-5"><?php echo e(\section_value('contact', 'heading', "Let's Talk About Your Heating Application")); ?></h2>
                <p class="text-[#64748B] text-base md:text-lg leading-relaxed"><?php echo e(\section_value('contact', 'sub_heading', 'Share your process, material and production targets. Our engineers will respond with the right solution.')); ?></p>
            </div>

            <div class="grid lg:grid-cols-2 gap-6 lg:gap-8 items-stretch">
                <div class="space-y-4">
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="bg-[#F8FAFB] border border-[#DDE3E8] rounded-2xl p-5 flex items-start gap-3 min-w-0">
                            <span class="w-10 h-10 rounded-full bg-[#477694]/10 flex items-center justify-center text-[#477694] shrink-0"><i class="fa-regular fa-envelope"></i></span>
                            <div class="min-w-0">
                                <div class="text-[11px] font-semibold text-[#64748B]"><?php echo e(\setting('contact_email_info_label', 'Email')); ?></div>
                                <a href="<?php echo e(\mail_link(\setting('email'))); ?>" class="text-sm font-bold text-[#101D2D] hover:text-[#477694] transition-colors break-all"><?php echo e(\setting('email', 'info@induheat.com')); ?></a>
                            </div>
                        </div>
                        <div class="bg-[#F8FAFB] border border-[#DDE3E8] rounded-2xl p-5 flex items-start gap-3 min-w-0">
                            <span class="w-10 h-10 rounded-full bg-[#477694]/10 flex items-center justify-center text-[#477694] shrink-0"><i class="fa-solid fa-phone"></i></span>
                            <div class="min-w-0">
                                <div class="text-[11px] font-semibold text-[#64748B]"><?php echo e(\setting('contact_phone_info_label', 'Phone')); ?></div>
                                <a href="<?php echo e(\tel_link(\setting('phone'))); ?>" class="block text-sm font-bold text-[#101D2D] hover:text-[#477694] transition-colors"><?php echo e(\setting('phone', '+92 300 123 4567')); ?></a>
                                <?php if(filled(\setting('phone_secondary'))): ?>
                                    <a href="<?php echo e(\tel_link(\setting('phone_secondary'))); ?>" class="block text-sm font-bold text-[#101D2D] hover:text-[#477694] transition-colors"><?php echo e(\setting('phone_secondary')); ?></a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="bg-[#F8FAFB] border border-[#DDE3E8] rounded-2xl p-5 flex items-start gap-3 min-w-0">
                            <span class="w-10 h-10 rounded-full bg-[#477694]/10 flex items-center justify-center text-[#477694] shrink-0"><i class="fa-brands fa-whatsapp"></i></span>
                            <div class="min-w-0">
                                <div class="text-[11px] font-semibold text-[#64748B]"><?php echo e(\setting('contact_whatsapp_info_label', 'WhatsApp')); ?></div>
                                <a href="<?php echo e(\whatsapp_link(\setting('whatsapp_number'), 'Hello, I would like to inquire about induction heating machinery.')); ?>" target="_blank" rel="noopener noreferrer" class="text-sm font-bold text-[#101D2D] hover:text-[#477694] transition-colors"><?php echo e(\setting('whatsapp_number', '+92 300 123 4567')); ?></a>
                            </div>
                        </div>
                        <div class="bg-[#F8FAFB] border border-[#DDE3E8] rounded-2xl p-5 flex items-start gap-3 min-w-0">
                            <span class="w-10 h-10 rounded-full bg-[#477694]/10 flex items-center justify-center text-[#477694] shrink-0"><i class="fa-solid fa-location-dot"></i></span>
                            <div class="min-w-0">
                                <div class="text-[11px] font-semibold text-[#64748B]"><?php echo e(\setting('contact_address_label', 'Address')); ?></div>
                                <div class="text-sm font-bold text-[#101D2D] leading-snug"><?php echo e(\setting('address', 'Plot 24, Industrial Estate, Lahore, Pakistan')); ?></div>
                            </div>
                        </div>
                    </div>

                    <?php if(count($activeSocials)): ?>
                        <div class="bg-[#F8FAFB] border border-[#DDE3E8] rounded-2xl p-5">
                            <h3 class="text-sm font-extrabold text-[#101D2D] mb-3"><?php echo e(\setting('footer_social_heading', 'Follow us')); ?></h3>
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
                </div>

                <div class="bg-[#F8FAFB] border border-[#DDE3E8] rounded-2xl overflow-hidden min-h-[280px]">
                    <iframe src="<?php echo e(\setting('map_embed_url', 'https://www.google.com/maps?q=Lahore%20Industrial%20Estate&output=embed')); ?>" width="100%" height="100%" style="border:0; min-height: 280px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="<?php echo e(\setting('contact_map_title', 'Office location')); ?>"></iframe>
                </div>
            </div>
            <div id="quote" class="mt-12 pt-10 border-t border-[#DDE3E8]">
                <div class="text-center mb-8">
                    <span class="inline-flex items-center gap-2 text-[#477694] text-[11px] font-bold uppercase tracking-[0.22em] mb-4"><span class="h-px w-6 accent-line"></span>Request a Quote</span>
                    <h3 class="text-[#263746] text-2xl md:text-[2rem] font-extrabold leading-[1.05] tracking-tight mb-4"><?php echo e(\setting('quote_form_heading', 'Fill Form to Get Quote')); ?></h3>
                    <p class="text-[#64748B] text-base md:text-lg leading-relaxed"><?php echo e(\setting('quote_form_sub_heading', 'Share your requirements and our team will get back to you with a tailored offer.')); ?></p>
                </div>

                <div class="bg-white border border-[#DDE3E8] rounded-2xl shadow-sm p-5 sm:p-8">
                    <form method="POST" action="<?php echo e(route('inquiry.store')); ?>" id="quote-form" class="space-y-4">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="source" value="quote">
                        <input type="hidden" name="form_time" value="<?php echo e(time()); ?>">
                        <div class="grid md:grid-cols-2 gap-4">
                            <input type="text" name="name" value="<?php echo e(old('name')); ?>" placeholder="<?php echo e(\setting('contact_name_label', 'Full Name')); ?>*" required aria-label="Name" class="w-full px-4 py-3 rounded-xl bg-[#F8FAFB] border border-[#DDE3E8] text-[#101D2D] placeholder-[#64748B] focus:outline-none focus:border-[#477694] focus:ring-1 focus:ring-[#477694]/25 transition-all text-sm">
                            <input type="text" name="company_name" value="<?php echo e(old('company_name')); ?>" placeholder="<?php echo e(\setting('contact_company_label', 'Company Name')); ?>" aria-label="Company" class="w-full px-4 py-3 rounded-xl bg-[#F8FAFB] border border-[#DDE3E8] text-[#101D2D] placeholder-[#64748B] focus:outline-none focus:border-[#477694] focus:ring-1 focus:ring-[#477694]/25 transition-all text-sm">
                            <input type="email" name="email" value="<?php echo e(old('email')); ?>" placeholder="<?php echo e(\setting('contact_email_label', 'Email Address')); ?>*" required aria-label="Email" class="w-full px-4 py-3 rounded-xl bg-[#F8FAFB] border border-[#DDE3E8] text-[#101D2D] placeholder-[#64748B] focus:outline-none focus:border-[#477694] focus:ring-1 focus:ring-[#477694]/25 transition-all text-sm">
                            <input type="tel" name="phone" value="<?php echo e(old('phone')); ?>" placeholder="<?php echo e(\setting('contact_phone_label', 'Phone Number')); ?>*" required aria-label="Phone" class="w-full px-4 py-3 rounded-xl bg-[#F8FAFB] border border-[#DDE3E8] text-[#101D2D] placeholder-[#64748B] focus:outline-none focus:border-[#477694] focus:ring-1 focus:ring-[#477694]/25 transition-all text-sm">
                            <input type="text" name="country" value="<?php echo e(old('country')); ?>" placeholder="Country" aria-label="Country" class="w-full px-4 py-3 rounded-xl bg-[#F8FAFB] border border-[#DDE3E8] text-[#101D2D] placeholder-[#64748B] focus:outline-none focus:border-[#477694] focus:ring-1 focus:ring-[#477694]/25 transition-all text-sm">
                            <select name="product_id" aria-label="<?php echo e(\setting('contact_product_label', 'Select Interested Product (optional)')); ?>" class="w-full px-4 py-3 rounded-xl bg-[#F8FAFB] border border-[#DDE3E8] text-[#101D2D] focus:outline-none focus:border-[#477694] focus:ring-1 focus:ring-[#477694]/25 transition-all text-sm appearance-none cursor-pointer">
                                <option value=""><?php echo e(\setting('contact_product_label', 'Select Interested Product (optional)')); ?></option>
                                <?php $__currentLoopData = $inquiryProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inquiryProduct): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($inquiryProduct->id); ?>" <?php echo e(old('product_id') == $inquiryProduct->id ? 'selected' : ''); ?>><?php echo e($inquiryProduct->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <textarea name="message" rows="5" placeholder="<?php echo e(\setting('contact_message_label', 'Your message or requirements')); ?>*" required aria-label="Message" class="w-full px-4 py-3 rounded-xl bg-[#F8FAFB] border border-[#DDE3E8] text-[#101D2D] placeholder-[#64748B] focus:outline-none focus:border-[#477694] focus:ring-1 focus:ring-[#477694]/25 transition-all text-sm resize-y"><?php echo e(old('message')); ?></textarea>
                        <?php if($errors->any()): ?>
                            <div class="text-red-500 text-sm space-y-1"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div><?php echo e($err); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
                        <?php endif; ?>
                        <button type="submit" class="w-full py-3.5 bg-[#477694] text-white rounded-xl font-extrabold text-sm hover:bg-[#38607a] transition-all shadow-sm"><?php echo e(\setting('contact_submit_label', 'Send Message')); ?></button>
                        <input type="text" name="website" class="hidden" tabindex="-1" aria-hidden="true" autocomplete="off">
                    </form>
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