<?php
    $navHomeUrl = rtrim(route('home'), '/').'/';
    $navMenus = [
        ['label' => \setting('nav_home_label', 'Home'), 'href' => $navHomeUrl, 'items' => []],
        [
            'label' => \setting('nav_products_label', 'Products'),
            'href' => route('products.index'),
            'items' => [
                ['label' => \setting('nav_categories_label', 'Categories'), 'href' => route('products.index').'#categories'],
            ],
        ],
        ['label' => \setting('nav_applications_label', 'Applications'), 'href' => route('applications.index'), 'items' => []],
        ['label' => \setting('nav_industries_label', 'Industries'), 'href' => route('industries.index'), 'items' => []],
        ['label' => \setting('nav_clients_label', 'Our Clients'), 'href' => $navHomeUrl.'#clients', 'items' => []],
        ['label' => \setting('nav_gallery_label', 'Gallery'), 'href' => route('gallery.index'), 'items' => []],
        ['label' => \setting('nav_about_label', 'About Us'), 'href' => route('about'), 'items' => []],
        ['label' => \setting('nav_contact_label', 'Contact'), 'href' => $navHomeUrl.'#contact', 'items' => []],
    ];
?>

<nav id="main-navbar" class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-md border-b border-gray-200/80 transition-all duration-300">
    <div class="container mx-auto px-3 sm:px-6 lg:px-16">
        <div class="flex items-center justify-between gap-1 sm:gap-2 h-14 sm:h-16 lg:h-20">
            <a href="<?php echo e(route('home')); ?>" class="flex items-center shrink-0">
                <img src="<?php echo e(media_url(setting('logo'), 'assets/images/logo.png')); ?>?v=<?php echo e(filemtime(public_path('assets/images/logo.png'))); ?>" alt="<?php echo e(setting('company_name', 'InduHeat Systems')); ?>" class="h-11 sm:h-12 lg:h-9 xl:h-12 2xl:h-14 w-auto shrink-0 object-contain object-left">
            </a>

            <div class="hidden lg:flex flex-1 justify-center items-center gap-0 xl:gap-0.5 2xl:gap-1 bg-white border border-gray-300/80 rounded-full px-1 xl:px-2 2xl:px-4 py-1.5 shadow-sm mx-1 xl:mx-3 2xl:mx-6">
                <?php $__currentLoopData = $navMenus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="relative group shrink-0">
                        <a href="<?php echo e($menu['href']); ?>" class="nav-link inline-flex items-center gap-1 whitespace-nowrap shrink-0 px-1 xl:px-2 2xl:px-3 py-1 rounded-full text-[#1C2C39] hover:text-[#366787] hover:bg-gray-100/70 transition font-semibold text-xs xl:text-[13px] 2xl:text-sm">
                            <?php echo e($menu['label']); ?>

                            <?php if(!empty($menu['items'])): ?>
                                <i class="fa-solid fa-chevron-down text-[9px] transition-transform duration-200 group-hover:rotate-180"></i>
                            <?php endif; ?>
                        </a>
                        <?php if(!empty($menu['items'])): ?>
                            <div class="absolute left-0 top-full pt-2 z-50 opacity-0 invisible translate-y-1 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-200">
                                <div class="min-w-44 whitespace-nowrap bg-white border border-gray-200 rounded-xl shadow-xl py-2">
                                    <?php $__currentLoopData = $menu['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <a href="<?php echo e($item['href']); ?>" class="block px-4 py-2 text-sm font-medium text-[#1C2C39] hover:bg-[#366787]/10 hover:text-[#366787] transition-colors"><?php echo e($item['label']); ?></a>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="flex items-center gap-1 sm:gap-2 shrink-0">
                <button id="nav-search-btn" type="button" class="p-1.5 sm:p-2 text-[#1C2C39] hover:text-[#366787] transition-colors focus:outline-none" aria-label="Search products">
                    <i class="fa-solid fa-magnifying-glass text-lg sm:text-xl lg:text-lg"></i>
                </button>

                <div class="relative">
                    <button id="nav-lang-btn" type="button" class="p-1.5 sm:p-2 text-[#1C2C39] hover:text-[#366787] transition-colors focus:outline-none" aria-label="Language">
                        <i class="fa-solid fa-globe text-lg sm:text-xl lg:text-lg"></i>
                    </button>
                    <div id="nav-lang-menu" class="hidden absolute right-0 mt-2 w-44 bg-white border border-gray-200 rounded-xl shadow-xl py-2 z-50">
                        <button type="button" class="w-full flex items-center justify-between px-4 py-2 text-sm text-[#1C2C39] bg-gray-50 font-semibold">
                            English <i class="fa-solid fa-check text-xs text-[#366787]"></i>
                        </button>
                        <button type="button" disabled class="w-full flex items-center justify-between px-4 py-2 text-sm text-gray-400 cursor-not-allowed">
                            اردو <span class="text-[10px] uppercase tracking-wide">Soon</span>
                        </button>
                    </div>
                </div>

                <?php if(filled(setting('nav_cta_label'))): ?>
                    <a href="<?php echo e($navHomeUrl); ?>#contact" class="hidden lg:inline-flex shrink-0 items-center gap-1.5 xl:gap-2 px-3.5 xl:px-6 py-2.5 rounded-full bg-[#366787] text-white font-semibold text-xs xl:text-sm hover:bg-[#28526e] transition-colors shadow-sm">
                        <?php echo e(setting('nav_cta_label')); ?>

                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                <?php endif; ?>

                <button id="mobile-menu-btn" type="button" class="lg:hidden p-1.5 sm:p-2 text-[#1C2C39] hover:text-[#366787] transition-colors focus:outline-none" aria-label="Open menu" aria-controls="mobile-menu" aria-expanded="false">
                    <i class="fa-solid fa-bars text-2xl sm:text-3xl lg:text-2xl"></i>
                </button>
            </div>
        </div>
    </div>

    <div id="mobile-menu" class="lg:hidden hidden bg-white border-t border-gray-200 shadow-xl max-h-[calc(100vh-5rem)] overflow-y-auto">
        <div class="container mx-auto px-6 py-4 space-y-2">
            <?php $__currentLoopData = $navMenus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if(!empty($menu['items'])): ?>
                    <details class="group rounded-lg">
                        <summary class="flex items-center justify-between py-3 px-4 text-[#1C2C39] hover:bg-[#366787]/10 hover:text-[#366787] rounded-lg transition-colors font-medium cursor-pointer list-none [&::-webkit-details-marker]:hidden">
                            <span><?php echo e($menu['label']); ?></span>
                            <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200 group-open:rotate-180"></i>
                        </summary>
                        <div class="pl-4 pr-2 pb-2 space-y-1">
                            <?php $__currentLoopData = $menu['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e($item['href']); ?>" class="block py-2 px-4 text-sm text-[#1C2C39] hover:bg-[#366787]/10 hover:text-[#366787] rounded-lg transition-colors"><?php echo e($item['label']); ?></a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </details>
                <?php else: ?>
                    <a href="<?php echo e($menu['href']); ?>" class="block py-3 px-4 text-[#1C2C39] hover:bg-[#366787]/10 hover:text-[#366787] rounded-lg transition-colors font-medium"><?php echo e($menu['label']); ?></a>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php if(filled(setting('nav_cta_label'))): ?>
                <a href="<?php echo e($navHomeUrl); ?>#contact" class="block text-center py-3 px-4 bg-[#366787] text-white font-semibold rounded-lg transition-colors shadow-sm"><?php echo e(setting('nav_cta_label')); ?></a>
            <?php endif; ?>
        </div>
    </div>
</nav>


<div id="nav-search-modal" class="fixed inset-0 z-[70] hidden items-center justify-center bg-[#101D2D]/60 backdrop-blur-sm p-4" role="dialog" aria-modal="true" aria-label="Search products">
    <div class="w-full max-w-lg bg-white rounded-2xl shadow-2xl border border-[#DDE3E8] p-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-extrabold text-[#101D2D]">Search Products</h3>
            <button type="button" id="nav-search-close" class="w-9 h-9 rounded-full flex items-center justify-center text-[#64748B] hover:bg-gray-100 hover:text-[#101D2D] transition-colors" aria-label="Close search">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form method="GET" action="<?php echo e(route('products.index')); ?>" class="flex gap-2">
            <input type="text" name="q" id="nav-search-input" placeholder="<?php echo e(setting('products_search_placeholder', 'Search products...')); ?>" class="w-full px-4 py-3 rounded-xl bg-[#F8FAFB] border border-[#DDE3E8] text-[#101D2D] text-sm focus:outline-none focus:border-[#477694] focus:ring-1 focus:ring-[#477694]/25">
            <button type="submit" class="px-5 py-3 bg-[#366787] text-white rounded-xl font-semibold text-sm hover:bg-[#28526e] transition-colors shrink-0"><?php echo e(setting('products_search_btn', 'Search')); ?></button>
        </form>
    </div>
</div>

<script>
    // Navbar scroll effect
    window.addEventListener('scroll', () => {
        const navbar = document.getElementById('main-navbar');
        if (window.scrollY > 20) {
            navbar.classList.add('shadow-md', 'bg-white/98');
            navbar.classList.remove('shadow-none');
        } else {
            navbar.classList.remove('shadow-md', 'bg-white/98');
            navbar.classList.add('shadow-none', 'bg-white/95');
        }
    });

    // Mobile menu toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileMenuIcon = mobileMenuBtn?.querySelector('i');

    const setMobileMenu = (open) => {
        if (!mobileMenu || !mobileMenuBtn) return;
        mobileMenu.classList.toggle('hidden', !open);
        mobileMenuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        mobileMenuBtn.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
        if (mobileMenuIcon) {
            mobileMenuIcon.className = open
                ? 'fa-solid fa-xmark text-2xl sm:text-3xl lg:text-2xl text-[#1C2C39]'
                : 'fa-solid fa-bars text-2xl sm:text-3xl lg:text-2xl text-[#1C2C39]';
        }
    };

    mobileMenuBtn?.addEventListener('click', function(e) {
        e.stopPropagation();
        setMobileMenu(mobileMenu.classList.contains('hidden'));
    });

    // Mobile menu: close on link click, outside click, Escape, or desktop width
    mobileMenu?.querySelectorAll('a').forEach(function(link) {
        link.addEventListener('click', function() {
            setMobileMenu(false);
        });
    });

    document.addEventListener('click', function(e) {
        if (!mobileMenu || mobileMenu.classList.contains('hidden')) return;
        if (!mobileMenu.contains(e.target) && !mobileMenuBtn.contains(e.target)) {
            setMobileMenu(false);
        }
    });

    window.addEventListener('resize', function() {
        if (window.innerWidth >= 1024) setMobileMenu(false);
    });

    // Header search modal
    const navSearchBtn = document.getElementById('nav-search-btn');
    const navSearchModal = document.getElementById('nav-search-modal');
    const navSearchClose = document.getElementById('nav-search-close');
    const navSearchInput = document.getElementById('nav-search-input');

    const openNavSearch = () => {
        if (!navSearchModal) return;
        navSearchModal.classList.remove('hidden');
        navSearchModal.classList.add('flex');
        setTimeout(() => navSearchInput?.focus(), 50);
    };
    const closeNavSearch = () => {
        if (!navSearchModal) return;
        navSearchModal.classList.add('hidden');
        navSearchModal.classList.remove('flex');
    };

    navSearchBtn?.addEventListener('click', openNavSearch);
    navSearchClose?.addEventListener('click', closeNavSearch);
    navSearchModal?.addEventListener('click', function(e) {
        if (e.target === navSearchModal) closeNavSearch();
    });

    // Header language menu
    const navLangBtn = document.getElementById('nav-lang-btn');
    const navLangMenu = document.getElementById('nav-lang-menu');

    navLangBtn?.addEventListener('click', function(e) {
        e.stopPropagation();
        navLangMenu?.classList.toggle('hidden');
    });
    document.addEventListener('click', function(e) {
        if (navLangMenu && !navLangMenu.contains(e.target) && !navLangBtn?.contains(e.target)) {
            navLangMenu.classList.add('hidden');
        }
    });
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeNavSearch();
            navLangMenu?.classList.add('hidden');
            setMobileMenu(false);
        }
    });

    // Smooth scroll for in-page anchor links
    document.querySelectorAll('a[href*="#"]').forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            const hashIndex = href.indexOf('#');
            if (hashIndex === -1) return;

            const hash = href.substring(hashIndex);
            if (hash.length < 2) return;

            const cleanPath = (value) => (value || '').replace(/\/+$/, '');
            let isSamePage = href.startsWith('#');
            if (!isSamePage) {
                try {
                    const linkUrl = new URL(href, window.location.href);
                    isSamePage = linkUrl.origin === window.location.origin
                        && cleanPath(linkUrl.pathname) === cleanPath(window.location.pathname);
                } catch (err) {
                    isSamePage = false;
                }
            }

            if (isSamePage) {
                const target = document.querySelector(hash);
                if (target) {
                    e.preventDefault();
                    const offset = 80;
                    const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - offset;
                    window.scrollTo({ top: targetPosition, behavior: 'smooth' });
                }
                setMobileMenu(false);
            }
        });
    });

    // Active navigation highlighting
    window.addEventListener('scroll', () => {
        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('.nav-link');
        let current = '';
        const scrollY = window.pageYOffset;
        sections.forEach(section => {
            const sectionTop = section.offsetTop - 100;
            const sectionHeight = section.offsetHeight;
            if (scrollY >= sectionTop && scrollY < sectionTop + sectionHeight) {
                current = section.getAttribute('id');
            }
        });
        navLinks.forEach(link => {
            link.classList.remove('text-[#366787]', 'font-bold', 'bg-gray-100');
            const href = link.getAttribute('href') || '';
            if (current && href.endsWith('#' + current)) {
                link.classList.add('text-[#366787]', 'font-bold', 'bg-gray-100');
            }
        });
    });
</script>
<?php /**PATH C:\xampp\htdocs\website 2\resources\views/partials/navbar.blade.php ENDPATH**/ ?>