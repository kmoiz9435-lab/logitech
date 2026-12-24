<?php $__env->startSection('content'); ?>
    <?php
        $galleryItems = $product->gallery_items;
        $videos = $product->videos;
        $firstVideo = $videos->first();
        $hasVideo = $videos->count() > 0;
        $specs = $product->specifications;
    ?>

    <style>
        .pv-tab { color: #334155; }
        .pv-tab:hover { background: rgba(255, 255, 255, 0.7); }
        .pv-tab.is-active { background: linear-gradient(180deg, #263746 0%, #1b2a38 100%); color: #ffffff; box-shadow: 0 6px 16px rgba(38, 55, 70, 0.25); }
        .pv-tab.is-active .pv-tab-icon { color: #ffffff; }
        .pv-thumb.is-active { border-color: #477694; }
        .pv-thumb:hover { border-color: #94a3b8; }
    </style>

    
    <section class="bg-[#F5F7FA] pt-24 lg:pt-28 pb-6">
        <div class="container mx-auto px-4 sm:px-6 lg:px-16">
            <nav aria-label="Breadcrumb" class="text-xs font-medium text-[#64748B] mb-5">
                <ol class="flex items-center flex-wrap gap-2">
                    <li><a href="<?php echo e(route('home')); ?>" class="hover:text-[#263746]"><?php echo e(setting('nav_home_label', 'Home')); ?></a></li>
                    <li><i class="fa-solid fa-chevron-right text-[8px] text-[#94A3B8]"></i></li>
                    <li><a href="<?php echo e(route('products.index')); ?>" class="hover:text-[#263746]"><?php echo e(setting('product_breadcrumb_label', 'Products')); ?></a></li>
                    <li><i class="fa-solid fa-chevron-right text-[8px] text-[#94A3B8]"></i></li>
                    <li class="text-[#263746] font-semibold"><?php echo e($product->name); ?></li>
                </ol>
            </nav>

            <div class="bg-white rounded-3xl border border-[#E2E8F0] shadow-sm p-4 sm:p-6 lg:p-8">
                <div class="grid lg:grid-cols-12 gap-6 lg:gap-9 items-start">
                    
                    <div class="lg:col-span-5 flex gap-3 sm:gap-4">
                        <div id="pv-thumb-rail" class="flex flex-col gap-2 w-14 sm:w-20 shrink-0 max-h-[300px] sm:max-h-[420px] overflow-y-auto pr-0.5">
                            <?php $__currentLoopData = $galleryItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <button type="button"
                                    class="pv-thumb <?php echo e($index === 0 ? 'is-active border-[#477694]' : 'border-[#E2E8F0]'); ?> relative rounded-lg overflow-hidden border-2 bg-[#F1F5F9] aspect-square shrink-0 transition-colors"
                                    data-type="image" data-src="<?php echo e($item['src']); ?>" aria-label="<?php echo e($item['alt']); ?> — image <?php echo e($index + 1); ?>">
                                    <img src="<?php echo e($item['src']); ?>" alt="<?php echo e($item['alt']); ?>" class="w-full h-full object-cover" loading="lazy">
                                </button>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php if($hasVideo): ?>
                                <button type="button"
                                    class="pv-thumb border-[#E2E8F0] relative rounded-lg overflow-hidden border-2 bg-black aspect-square shrink-0 transition-colors"
                                    data-type="video" data-embed="<?php echo e($firstVideo->embed_url); ?>" aria-label="Play product video">
                                    <img src="<?php echo e($firstVideo->thumbnail_url); ?>" alt="<?php echo e($product->name); ?> video" class="w-full h-full object-cover opacity-80" loading="lazy" onerror="this.style.display='none'">
                                    <span class="absolute inset-0 flex items-center justify-center">
                                        <span class="w-7 h-7 rounded-full bg-[#FF0000] text-white flex items-center justify-center shadow-md">
                                            <i class="fa-solid fa-play text-[9px] ml-0.5"></i>
                                        </span>
                                    </span>
                                </button>
                            <?php endif; ?>
                        </div>

                        <div class="flex-1 min-w-0">
                            <div id="pv-main-stage" class="relative rounded-2xl overflow-hidden bg-[#F1F5F9] border border-[#E2E8F0] aspect-[4/3] flex items-center justify-center">
                                <img id="pv-main-image" src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover">
                                <div id="pv-main-video" class="hidden absolute inset-0 bg-black">
                                    <iframe id="pv-main-iframe" class="w-full h-full" src="" title="<?php echo e($product->name); ?> video" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                </div>
                                <?php if(count($galleryItems) + ($hasVideo ? 1 : 0) > 1): ?>
                                    <button type="button" id="pv-prev" aria-label="Previous media" class="absolute left-2 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-white/90 text-[#263746] shadow flex items-center justify-center hover:bg-white transition-colors">
                                        <i class="fa-solid fa-chevron-left text-xs"></i>
                                    </button>
                                    <button type="button" id="pv-next" aria-label="Next media" class="absolute right-2 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-white/90 text-[#263746] shadow flex items-center justify-center hover:bg-white transition-colors">
                                        <i class="fa-solid fa-chevron-right text-xs"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    
                    <div class="lg:col-span-7">
                        <h1 class="text-[#101D2D] text-2xl sm:text-3xl lg:text-[2.5rem] font-extrabold leading-[1.12] tracking-[-0.02em]"><?php echo e($product->name); ?></h1>

                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1.5 mt-3 text-sm">
                            <?php if($product->model): ?>
                                <span class="text-[#475569]"><span class="font-bold text-[#101D2D]">Model:</span> <?php echo e($product->model); ?></span>
                            <?php endif; ?>
                            <?php if($product->model && $product->category): ?>
                                <span class="text-[#CBD5E1]">|</span>
                            <?php endif; ?>
                            <?php if($product->category): ?>
                                <span class="text-[#475569]"><span class="font-bold text-[#101D2D]">Category:</span> <?php echo e($product->category->name); ?></span>
                            <?php endif; ?>
                        </div>

                        <p class="text-[#475569] text-sm sm:text-base leading-[1.8] mt-4 max-w-2xl"><?php echo e($product->short_description); ?></p>

                        <div class="flex flex-wrap items-center gap-3 mt-6">
                            <a href="<?php echo e(rtrim(route('home'), '/')); ?>/#contact" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#263746] hover:bg-[#1a2836] text-white text-sm font-bold shadow-md hover:-translate-y-0.5 transition-all">
                                <i class="fa-regular fa-paper-plane text-xs"></i> <?php echo e(setting('product_quote_btn', 'Request a Quote')); ?>

                            </a>
                            <?php if($product->brochure_url): ?>
                                <a href="<?php echo e($product->brochure_url); ?>" download class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-white border border-[#CBD5E1] text-[#263746] text-sm font-bold hover:border-[#263746] hover:-translate-y-0.5 transition-all">
                                    <i class="fa-solid fa-download text-xs"></i> Download Brochure
                                </a>
                            <?php endif; ?>
                            <a href="<?php echo e(whatsapp_link($product->whatsapp_message ?? '')); ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-white border border-[#477694] text-[#477694] text-sm font-semibold hover:bg-[#477694] hover:text-white transition-all">
                                <i class="fa-brands fa-whatsapp text-base"></i> <?php echo e(setting('product_whatsapp_btn', 'WhatsApp Inquiry')); ?>

                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="bg-[#F5F7FA] pb-10 lg:pb-12">
        <div class="container mx-auto px-4 sm:px-6 lg:px-16">
            <div class="bg-white rounded-3xl border border-[#E2E8F0] shadow-sm overflow-hidden">
                
                <div class="bg-[#EEF2F6] px-3 sm:px-6 pt-3 flex md:grid md:grid-cols-3 gap-1 sm:gap-2 overflow-x-auto" role="tablist" aria-label="Product details">
                    <button type="button" role="tab" aria-selected="true" class="pv-tab is-active flex items-center justify-center gap-2 px-4 sm:px-5 py-3 rounded-t-xl text-xs sm:text-sm font-bold whitespace-nowrap transition-all" data-tab="technical">
                        <i class="pv-tab-icon fa-solid fa-gear text-[#477694]"></i> Technical Parameters
                    </button>
                    <button type="button" role="tab" aria-selected="false" class="pv-tab flex items-center justify-center gap-2 px-4 sm:px-5 py-3 rounded-t-xl text-xs sm:text-sm font-bold whitespace-nowrap transition-all" data-tab="video">
                        <i class="pv-tab-icon fa-brands fa-youtube text-[#FF0000]"></i> YouTube Video
                        <?php if($hasVideo): ?><span class="text-[10px] font-extrabold px-1.5 py-0.5 rounded-full bg-[#263746]/10"><?php echo e($videos->count()); ?></span><?php endif; ?>
                    </button>
                    <button type="button" role="tab" aria-selected="false" class="pv-tab flex items-center justify-center gap-2 px-4 sm:px-5 py-3 rounded-t-xl text-xs sm:text-sm font-bold whitespace-nowrap transition-all" data-tab="specs">
                        <i class="pv-tab-icon fa-regular fa-file-lines text-[#477694]"></i> Specifications
                    </button>
                </div>

                <div class="p-5 sm:p-7 lg:p-8">
                    
                    <div data-panel="technical">
                        <div class="grid <?php echo e($hasVideo ? 'lg:grid-cols-2' : ''); ?> gap-7 lg:gap-10">
                            <div>
                                <h2 class="text-xl font-extrabold text-[#101D2D] tracking-tight mb-4">Technical Parameters</h2>
                                <?php if($specs->count()): ?>
                                    <div class="rounded-xl border border-[#E2E8F0] overflow-hidden">
                                        <table class="w-full text-sm border-collapse">
                                            <tbody>
                                                <?php $__currentLoopData = $specs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $spec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <tr class="border-b border-[#E2E8F0] last:border-b-0">
                                                        <th class="text-left font-bold text-[#101D2D] bg-[#F8FAFC] px-4 py-3 w-2/5 align-top"><?php echo e($spec->label); ?></th>
                                                        <td class="text-[#475569] px-4 py-3"><?php echo e($spec->value); ?></td>
                                                    </tr>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <p class="text-sm text-[#64748B]">Technical parameters coming soon.</p>
                                <?php endif; ?>
                            </div>

                            <?php if($hasVideo): ?>
                                <div>
                                    <h2 class="text-xl font-extrabold text-[#101D2D] tracking-tight mb-4">Product Video</h2>
                                    <div class="rounded-xl overflow-hidden border border-[#E2E8F0] bg-black aspect-video">
                                        <iframe src="<?php echo e($firstVideo->embed_url); ?>" title="<?php echo e($product->name); ?> video" class="w-full h-full" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen loading="lazy"></iframe>
                                    </div>
                                    <div class="flex items-center justify-between gap-3 mt-3">
                                        <a href="<?php echo e($firstVideo->watch_url); ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-2 text-xs font-semibold text-[#477694] hover:text-[#263746] transition-colors">
                                            <i class="fa-brands fa-youtube text-red-600 text-base"></i> Watch on YouTube
                                            <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                                        </a>
                                        <?php if($videos->count() > 1): ?>
                                            <span class="text-xs text-[#64748B]"><?php echo e($videos->count()); ?> videos available — see YouTube Video tab</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    
                    <div data-panel="video" class="hidden">
                        <h2 class="text-xl font-extrabold text-[#101D2D] tracking-tight mb-4">Product Videos</h2>
                        <?php if($hasVideo): ?>
                            <div class="grid md:grid-cols-2 gap-5">
                                <?php $__currentLoopData = $videos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $video): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="rounded-xl overflow-hidden border border-[#E2E8F0] bg-white shadow-sm">
                                        <div class="aspect-video bg-black">
                                            <iframe src="<?php echo e($video->embed_url); ?>" title="<?php echo e($product->name); ?> video <?php echo e($loop->iteration); ?>" class="w-full h-full" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen loading="lazy"></iframe>
                                        </div>
                                        <div class="px-4 py-3 flex items-center justify-between gap-3">
                                            <span class="text-sm font-bold text-[#101D2D]"><?php echo e($video->title ?: $product->name.' — Video '.$loop->iteration); ?></span>
                                            <a href="<?php echo e($video->watch_url); ?>" target="_blank" rel="noopener" class="text-xs font-semibold text-[#477694] hover:text-[#263746] whitespace-nowrap">
                                                <i class="fa-brands fa-youtube text-red-600 mr-1"></i> YouTube
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php else: ?>
                            <div class="rounded-xl border border-dashed border-[#CBD5E1] bg-[#F8FAFC] p-10 text-center">
                                <i class="fa-brands fa-youtube text-4xl text-[#CBD5E1] mb-3 block"></i>
                                <p class="text-sm text-[#64748B]">No product video added yet.</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    
                    <div data-panel="specs" class="hidden">
                        <h2 class="text-xl font-extrabold text-[#101D2D] tracking-tight mb-4"><?php echo e(setting('product_overview_heading', 'Overview')); ?> &amp; Specifications</h2>
                        <div class="text-[#475569] text-sm sm:text-base leading-[1.85] whitespace-pre-line max-w-4xl"><?php echo e($product->description); ?></div>

                        <?php if($product->features->count()): ?>
                            <h3 class="text-lg font-extrabold text-[#101D2D] mt-7 mb-3 pl-3 border-l-2 border-[#477694]"><?php echo e(setting('product_features_heading', 'Features')); ?></h3>
                            <ul class="grid sm:grid-cols-2 gap-2.5">
                                <?php $__currentLoopData = $product->features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="flex items-start gap-3 text-sm text-[#334155]"><i class="fa-solid fa-check text-[#477694] text-xs mt-1 shrink-0"></i><span><?php echo e($feature->title); ?></span></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        <?php endif; ?>

                        <?php if($product->applications->count()): ?>
                            <h3 class="text-lg font-extrabold text-[#101D2D] mt-7 mb-3 pl-3 border-l-2 border-[#477694]"><?php echo e(setting('product_applications_heading', 'Applications')); ?></h3>
                            <div class="flex flex-wrap gap-2">
                                <?php $__currentLoopData = $product->applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $app): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-[#F1F5F9] border border-[#CBD5E1] text-[#263746]"><?php echo e($app->title); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="bg-[#F5F7FA] pb-12 lg:pb-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-16">
            <div class="bg-white rounded-3xl border border-[#E2E8F0] shadow-sm p-5 sm:p-7">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <h2 class="text-lg sm:text-xl font-extrabold text-[#101D2D] tracking-tight">Product Images</h2>
                </div>

                <?php if(count($galleryItems)): ?>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3">
                        <?php $__currentLoopData = $galleryItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <button type="button" class="pv-grid-thumb group relative rounded-xl overflow-hidden border border-[#E2E8F0] bg-[#F1F5F9] aspect-[4/3]" data-src="<?php echo e($item['src']); ?>">
                                <img src="<?php echo e($item['src']); ?>" alt="<?php echo e($item['alt']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
                            </button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php else: ?>
                    <p class="text-sm text-[#64748B]"><?php echo e(setting('product_no_images_label', 'No images added yet.')); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    
    <section class="bg-[#EEF2F6] pb-20 lg:pb-28">
        <div class="container mx-auto px-4 sm:px-6 lg:px-16">
            <div class="bg-[#FFFFFF] rounded-3xl border border-[#E2E8F0] p-6 sm:p-8 md:p-10 shadow-sm">
                <div class="grid md:grid-cols-2 gap-6 md:gap-10 items-center">
                    <div>
                        <h3 class="text-[#263746] text-2xl md:text-3xl font-extrabold tracking-tight mb-4"><?php echo e(setting('product_custom_heading', 'Need a Custom Heating Solution?')); ?></h3>
                        <p class="text-[#64748B] mb-4"><?php echo e(setting('product_custom_text', 'Share your part details, production target and material. Our engineers will recommend the right machine, coil and process settings for your operation.')); ?></p>
                        <div class="flex gap-3 flex-wrap">
                            <a href="<?php echo e(rtrim(route('home'), '/')); ?>/#contact" class="inline-flex items-center gap-2 px-6 py-3.5 bg-[#477694] text-white rounded-full font-extrabold hover:bg-[#38607a] transition-all shadow-md"><?php echo e(setting('product_quote_btn', 'Request a Quote')); ?> <i class="fa-solid fa-arrow-right-long"></i></a>
                            <a href="<?php echo e(whatsapp_link($product->whatsapp_message ?? '')); ?>" target="_blank" class="inline-flex items-center gap-2 px-6 py-3.5 border border-[#477694] text-[#477694] rounded-full font-semibold hover:bg-[#477694] hover:text-white transition-all"><?php echo e(setting('product_whatsapp_btn', 'WhatsApp Inquiry')); ?> <i class="fa-brands fa-whatsapp text-base"></i></a>
                        </div>
                    </div>
                    <div class="bg-[#F5F7FA] rounded-2xl p-6 border border-[#E2E8F0]">
                        <h4 class="font-extrabold mb-4 pl-3 border-l-2 border-[#477694] text-[#263746]"><?php echo e(setting('product_related_heading', 'Related Machinery')); ?></h4>
                        <div class="space-y-3">
                            <?php $__empty_1 = true; $__currentLoopData = $relatedProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <a href="<?php echo e(route('products.show', $related->slug)); ?>" class="flex items-center gap-4 group p-2 rounded-xl hover:bg-white transition-colors">
                                    <img src="<?php echo e($related->image_url); ?>" alt="<?php echo e($related->name); ?>" class="w-14 h-14 rounded-lg object-cover shadow-sm shrink-0" loading="lazy">
                                    <div>
                                        <div class="font-bold text-sm leading-tight text-[#263746] group-hover:text-[#477694] transition-colors"><?php echo e($related->name); ?></div>
                                        <div class="text-[11px] text-[#64748B]"><?php echo e($related->category?->name); ?></div>
                                    </div>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <p class="text-sm text-[#64748B]"><?php echo e(setting('product_related_empty', 'No related machinery found.')); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
(function () {
    // ---------- Tabs ----------
    var tabs = Array.prototype.slice.call(document.querySelectorAll('.pv-tab'));
    var panels = Array.prototype.slice.call(document.querySelectorAll('[data-panel]'));

    function activateTab(name) {
        tabs.forEach(function (tab) {
            var active = tab.getAttribute('data-tab') === name;
            tab.classList.toggle('is-active', active);
            tab.setAttribute('aria-selected', active ? 'true' : 'false');
        });
        panels.forEach(function (panel) {
            panel.classList.toggle('hidden', panel.getAttribute('data-panel') !== name);
        });
    }

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            activateTab(tab.getAttribute('data-tab'));
        });
    });

    // ---------- Gallery ----------
    var thumbs = Array.prototype.slice.call(document.querySelectorAll('#pv-thumb-rail .pv-thumb'));
    var mainImage = document.getElementById('pv-main-image');
    var videoWrap = document.getElementById('pv-main-video');
    var iframe = document.getElementById('pv-main-iframe');
    var activeIndex = 0;

    function selectMedia(index) {
        if (!thumbs.length) return;
        index = (index + thumbs.length) % thumbs.length;
        activeIndex = index;
        thumbs.forEach(function (t, i) { t.classList.toggle('is-active', i === index); });

        var thumb = thumbs[index];
        if (thumb.getAttribute('data-type') === 'video') {
            mainImage.classList.add('hidden');
            videoWrap.classList.remove('hidden');
            iframe.src = thumb.getAttribute('data-embed') + '&autoplay=1';
        } else {
            iframe.src = '';
            videoWrap.classList.add('hidden');
            mainImage.classList.remove('hidden');
            mainImage.src = thumb.getAttribute('data-src');
        }
    }

    thumbs.forEach(function (thumb, index) {
        thumb.addEventListener('click', function () { selectMedia(index); });
    });

    var prevBtn = document.getElementById('pv-prev');
    var nextBtn = document.getElementById('pv-next');
    if (prevBtn) prevBtn.addEventListener('click', function () { selectMedia(activeIndex - 1); });
    if (nextBtn) nextBtn.addEventListener('click', function () { selectMedia(activeIndex + 1); });

    // Clicking any image in the "Product Images" strips shows it in the main gallery.
    Array.prototype.slice.call(document.querySelectorAll('.pv-grid-thumb')).forEach(function (btn) {
        btn.addEventListener('click', function () {
            var src = btn.getAttribute('data-src');
            var idx = thumbs.findIndex(function (t) { return t.getAttribute('data-type') === 'image' && t.getAttribute('data-src') === src; });
            if (idx >= 0) selectMedia(idx);
            var stage = document.getElementById('pv-main-stage');
            if (stage) stage.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    });
})();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.frontend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website 2\resources\views/products/show.blade.php ENDPATH**/ ?>