<?php $__env->startSection('content'); ?>
<!-- Product Edit Form -->
<div class="max-w-6xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-white"><?php echo e($product->exists ? 'Edit Product' : 'Add New Product'); ?></h2>
            <p class="text-[#9CA3AF] mt-1">
                <?php echo e($product->exists ? 'Update product information and settings' : 'Create a new induction heating product'); ?>

            </p>
        </div>
        <?php if($product->exists): ?>
            <div class="flex gap-3">
                <a href="<?php echo e(route('products.show', $product->slug)); ?>" target="_blank" class="btn-secondary px-4 py-2 rounded-lg font-medium text-sm inline-flex items-center gap-2">
                    <i class="fa-solid fa-eye"></i>
                    View
                </a>
                <a href="<?php echo e(route('admin.products.index')); ?>" class="px-4 py-2 text-[#9CA3AF] hover:text-white transition-colors">
                    Cancel
                </a>
            </div>
        <?php endif; ?>
    </div>

    <form id="admin-form" method="POST" action="<?php echo e($product->exists ? route('admin.products.update', $product) : route('admin.products.store')); ?>" enctype="multipart/form-data" class="space-y-8">
        <?php echo csrf_field(); ?>
        <?php if($product->exists): ?>
            <?php echo method_field('PUT'); ?>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Basic Information -->
            <div class="lg:col-span-2 admin-card rounded-xl p-6">
                <h3 class="text-lg font-bold text-white mb-6">Basic Information</h3>

                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-[#9CA3AF] mb-2">Product Name <span class="text-red-400">*</span></label>
                        <input type="text" name="name" value="<?php echo e(old('name', $product->name)); ?>" required class="form-input rounded-lg px-4 py-3 w-full focus:ring-2 focus:ring-[#D6A84B]/20" placeholder="e.g., IH-15 High-Frequency Induction Heating Machine">
                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-red-400 text-sm mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#9CA3AF] mb-2">Model / SKU</label>
                        <input type="text" name="model" value="<?php echo e(old('model', $product->model)); ?>" class="form-input rounded-lg px-4 py-3 w-full focus:ring-2 focus:ring-[#D6A84B]/20" placeholder="e.g., IH-500">
                        <p class="text-xs text-[#9CA3AF] mt-1">Product page par "Model: IH-500" ki tarah show hoga (optional)</p>
                        <?php $__errorArgs = ['model'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-red-400 text-sm mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#9CA3AF] mb-2">Product Slug <span class="text-red-400">*</span></label>
                        <div class="flex gap-2">
                            <input type="text" name="slug" value="<?php echo e(old('slug', $product->slug)); ?>" required class="form-input rounded-lg px-4 py-3 flex-1 focus:ring-2 focus:ring-[#D6A84B]/20" placeholder="ih-15-high-frequency-induction-heating-machine">
                            <button type="button" onclick="generateSlug()" class="px-4 py-3 bg-[#183B56] text-[#D6A84B] rounded-lg hover:bg-[#183B56]/80 transition-colors">
                                <i class="fa-solid fa-magic"></i>
                            </button>
                        </div>
                        <p class="text-xs text-[#9CA3AF] mt-1">Used in URL: /products/your-product-slug</p>
                        <?php $__errorArgs = ['slug'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-red-400 text-sm mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#9CA3AF] mb-2">Category <span class="text-red-400">*</span></label>
                        <select name="product_category_id" required class="form-input rounded-lg px-4 py-3 w-full">
                            <option value="">Select Category</option>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($category->id); ?>" <?php echo e(old('product_category_id', $product->product_category_id) == $category->id ? 'selected' : ''); ?>><?php echo e($category->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['product_category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-red-400 text-sm mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#9CA3AF] mb-2">Short Description <span class="text-red-400">*</span></label>
                        <textarea name="short_description" rows="2" required class="form-input rounded-lg px-4 py-3 w-full focus:ring-2 focus:ring-[#D6A84B]/20" placeholder="Brief description for product listings (max 500 characters)"><?php echo e(old('short_description', $product->short_description)); ?></textarea>
                        <div class="text-xs text-[#9CA3AF] mt-1">Maximum 500 characters</div>
                        <?php $__errorArgs = ['short_description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-red-400 text-sm mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#9CA3AF] mb-2">Full Description <span class="text-red-400">*</span></label>
                        <textarea name="description" rows="6" required class="form-input rounded-lg px-4 py-3 w-full focus:ring-2 focus:ring-[#D6A84B]/20" placeholder="Detailed product description"><?php echo e(old('description', $product->description)); ?></textarea>
                        <div class="text-xs text-[#9CA3AF] mt-1">Rich description with features and specifications</div>
                        <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-red-400 text-sm mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-[#9CA3AF] mb-2">SEO Meta Title</label>
                            <input type="text" name="seo_meta_title" value="<?php echo e(old('seo_meta_title', $product->seo_meta_title)); ?>" class="form-input rounded-lg px-4 py-3 w-full focus:ring-2 focus:ring-[#D6A84B]/20" placeholder="Page title for SEO">
                            <p class="text-xs text-[#9CA3AF] mt-1">If empty, will use product name</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#9CA3AF] mb-2">SEO Meta Description</label>
                            <textarea name="seo_meta_description" rows="2" class="form-input rounded-lg px-4 py-3 w-full focus:ring-2 focus:ring-[#D6A84B]/20" placeholder="Brief description for search engines"><?php echo e(old('seo_meta_description', $product->seo_meta_description)); ?></textarea>
                            <p class="text-xs text-[#9CA3AF] mt-1">Maximum 500 characters</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Media & Settings -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Main Image -->
                <div class="admin-card rounded-xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-white">Main Product Image</h3>
                        <span class="text-xs text-[#9CA3AF]">Max 6MB</span>
                    </div>

                    <div class="space-y-4">
                        
                        <input type="file" name="main_image" id="main_image_input" accept="image/jpeg,image/png,image/webp,image/jpg" class="hidden">
                        <input type="hidden" name="remove_main_image" id="remove_main_image_input" value="0">

                        
                        <?php if($product->main_image): ?>
                            <div id="current_main_image_container" class="space-y-3">
                                <div class="relative group rounded-xl overflow-hidden border border-[#183B56]/60 bg-[#0B1521]">
                                    <img id="current_main_img_el" src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-48 object-cover transition-transform duration-300 group-hover:scale-105">
                                    <span class="absolute top-2 left-2 px-2.5 py-1 rounded bg-[#D6A84B] text-[#101D2D] text-xs font-bold shadow-md">Current Image</span>
                                </div>
                                <div class="flex gap-2">
                                    <button type="button" onclick="document.getElementById('main_image_input').click()" class="flex-1 py-2 px-3 bg-[#183B56] hover:bg-[#204a6e] text-[#D6A84B] rounded-lg text-xs font-semibold transition flex items-center justify-center gap-1.5">
                                        <i class="fa-solid fa-arrows-rotate"></i> Change Image
                                    </button>
                                    <button type="button" onclick="markMainImageRemoval()" id="btn_remove_main_img" class="py-2 px-3 bg-red-500/10 hover:bg-red-500/25 border border-red-500/30 text-red-400 rounded-lg text-xs font-semibold transition flex items-center justify-center gap-1.5">
                                        <i class="fa-solid fa-trash"></i> Remove
                                    </button>
                                </div>
                            </div>
                        <?php endif; ?>

                        
                        <div id="main_image_removed_box" class="hidden p-3 rounded-lg bg-red-500/15 border border-red-500/30 text-xs text-red-300 flex items-center justify-between">
                            <span><i class="fa-solid fa-triangle-exclamation mr-1 text-red-400"></i> Main image will be removed on save</span>
                            <button type="button" onclick="cancelMainImageRemoval()" class="text-[#D6A84B] hover:underline font-semibold">Undo</button>
                        </div>

                        
                        <div id="new_main_image_preview_box" class="hidden space-y-3 p-3 rounded-xl border-2 border-[#D6A84B] bg-[#0B1521]">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-[#D6A84B] flex items-center gap-1.5">
                                    <i class="fa-solid fa-sparkles"></i> New Image Selected
                                </span>
                                <button type="button" onclick="cancelNewMainImage()" class="text-xs text-red-400 hover:text-red-300 flex items-center gap-1">
                                    <i class="fa-solid fa-xmark"></i> Cancel
                                </button>
                            </div>
                            <img id="new_main_image_preview" class="w-full h-48 object-cover rounded-lg border border-[#183B56]/50" alt="New main preview">
                            <div class="text-[11px] text-[#9CA3AF] flex items-center justify-between" id="new_main_image_meta"></div>
                        </div>

                        
                        <div id="main_image_upload_zone" class="<?php echo e($product->main_image ? 'hidden' : ''); ?> border-2 border-dashed border-[#183B56]/60 hover:border-[#D6A84B] rounded-xl p-6 text-center cursor-pointer transition-colors bg-[#0B1521]/40" onclick="document.getElementById('main_image_input').click()">
                            <i class="fa-solid fa-cloud-arrow-up text-3xl text-[#D6A84B] mb-2 block"></i>
                            <span class="text-sm text-white font-medium block mb-1">Click to upload Main Image</span>
                            <span class="text-xs text-[#9CA3AF] block">JPG, PNG, WebP (max 6MB)</span>
                        </div>

                        <?php $__errorArgs = ['main_image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-red-400 text-sm mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <!-- Additional Images -->
                <div class="admin-card rounded-xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-white">Additional Images</h3>
                        <span class="text-xs text-[#9CA3AF]">Max 10 images</span>
                    </div>

                    <div class="space-y-4">
                        
                        <?php if($product->exists && $product->images->count() > 0): ?>
                            <div>
                                <span class="text-xs font-semibold text-[#9CA3AF] uppercase tracking-wider block mb-2">Saved Gallery Images (<?php echo e($product->images->count()); ?>)</span>
                                <div class="grid grid-cols-3 gap-2.5" id="existing_gallery_grid">
                                    <?php $__currentLoopData = $product->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="relative group rounded-lg overflow-hidden border border-[#183B56]/50 bg-[#0B1521] gallery-image-card transition-all duration-200" id="gallery_card_<?php echo e($image->id); ?>">
                                            <img src="<?php echo e($image->url); ?>" alt="Product gallery" class="w-full h-20 object-cover">
                                            <button type="button" onclick="removeAdditionalImage(<?php echo e($product->id); ?>, <?php echo e($image->id); ?>, this)" class="absolute top-1 right-1 w-6 h-6 bg-red-600 hover:bg-red-500 rounded-full flex items-center justify-center text-white shadow-md transition-transform hover:scale-110" title="Delete this image">
                                                <i class="fa-solid fa-trash text-[10px]"></i>
                                            </button>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        
                        <input type="file" name="additional_images[]" id="additional_images_input" accept="image/jpeg,image/png,image/webp,image/jpg" multiple class="hidden">

                        
                        <button type="button" onclick="document.getElementById('additional_images_input').click()" class="w-full border-2 border-dashed border-[#183B56]/60 hover:border-[#D6A84B] rounded-xl p-4 text-center cursor-pointer transition-colors bg-[#0B1521]/40">
                            <i class="fa-solid fa-images text-2xl text-[#D6A84B] mb-1.5 block"></i>
                            <span class="text-sm text-white font-medium block">Add Gallery Images</span>
                            <span class="text-xs text-[#9CA3AF] block mt-0.5">Select multiple images (max 6MB each)</span>
                        </button>

                        
                        <div id="new_gallery_preview_container" class="hidden space-y-2 p-3 rounded-xl border border-[#D6A84B]/40 bg-[#0B1521]">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-[#D6A84B]" id="new_gallery_count_label">New Images Selected</span>
                                <button type="button" onclick="clearNewGallerySelection()" class="text-xs text-red-400 hover:text-red-300">
                                    <i class="fa-solid fa-xmark"></i> Clear All
                                </button>
                            </div>
                            <div class="grid grid-cols-3 gap-2" id="new_gallery_previews"></div>
                            <p class="text-[11px] text-[#9CA3AF]">These images will be uploaded when you click "Update Product".</p>
                        </div>

                        <?php $__errorArgs = ['additional_images'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-red-400 text-sm mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <?php $__errorArgs = ['additional_images.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-red-400 text-sm mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <!-- Brochure PDF -->
                <div class="admin-card rounded-xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-white">Brochure (PDF)</h3>
                        <span class="text-xs text-[#9CA3AF]">Max 15MB</span>
                    </div>
                    <div class="space-y-3">
                        <?php if($product->brochure): ?>
                            <div class="flex items-center justify-between gap-2 p-3 rounded-lg bg-[#0B1521] border border-[#183B56]/50">
                                <a href="<?php echo e($product->brochure_url); ?>" target="_blank" class="text-xs font-semibold text-[#D6A84B] hover:underline flex items-center gap-2 min-w-0">
                                    <i class="fa-solid fa-file-pdf shrink-0"></i><span class="truncate"><?php echo e(basename($product->brochure)); ?></span>
                                </a>
                                <label class="text-xs text-red-300 flex items-center gap-1.5 shrink-0 cursor-pointer"><input type="checkbox" name="remove_brochure" value="1" class="custom-checkbox"> Remove</label>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="brochure" id="brochure_input" accept="application/pdf" class="hidden" onchange="document.getElementById('brochure_file_label').textContent = this.files[0] ? this.files[0].name : 'Optional — PDF, max 15MB';">
                        <button type="button" onclick="document.getElementById('brochure_input').click()" class="w-full border-2 border-dashed border-[#183B56]/60 hover:border-[#D6A84B] rounded-xl p-4 text-center cursor-pointer transition-colors bg-[#0B1521]/40">
                            <i class="fa-solid fa-file-pdf text-2xl text-[#D6A84B] mb-1.5 block"></i>
                            <span class="text-sm text-white font-medium block"><?php echo e($product->brochure ? 'Replace Brochure PDF' : 'Upload Brochure PDF'); ?></span>
                            <span class="text-xs text-[#9CA3AF] block mt-0.5" id="brochure_file_label">Optional — PDF, max 15MB</span>
                        </button>
                        <?php $__errorArgs = ['brochure'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-red-400 text-sm mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <!-- Product Settings -->
                <div class="admin-card rounded-xl p-6">
                    <h3 class="text-lg font-bold text-white mb-4">Product Settings</h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <label class="text-sm font-medium text-[#F4F6F8]">Featured Product</label>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="hidden" name="is_featured" value="0">
                                <input type="checkbox" name="is_featured" value="1" <?php echo e(old('is_featured', $product->is_featured) ? 'checked' : ''); ?> class="custom-checkbox">
                            </label>
                        </div>

                        <div class="flex items-center justify-between">
                            <label class="text-sm font-medium text-[#F4F6F8]">Active Status <span class="text-[11px] text-[#9CA3AF] font-normal">(site pe dikhane ke liye ON karein)</span></label>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" value="1" <?php echo e(old('is_active', $product->is_active) ? 'checked' : ''); ?> class="custom-checkbox">
                            </label>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#9CA3AF] mb-2">Sort Order</label>
                            <input type="number" name="sort_order" value="<?php echo e(old('sort_order', $product->sort_order)); ?>" min="0" class="form-input rounded-lg px-4 py-3 w-full focus:ring-2 focus:ring-[#D6A84B]/20">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Technical Specifications -->
        <div class="admin-card rounded-xl p-6">
            <h3 class="text-lg font-bold text-white mb-4">Technical Specifications</h3>
            <p class="text-sm text-[#9CA3AF] mb-4">Add product specifications (power, frequency, voltage, etc.)</p>
            <div id="specifications-container" class="space-y-3">
                <?php if(old('spec_labels')): ?>
                    <?php $__currentLoopData = old('spec_labels'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="spec-item flex gap-3 items-start">
                            <div class="flex-1">
                                <input type="text" name="spec_labels[]" value="<?php echo e($label); ?>" placeholder="Specification (e.g., Power)" class="form-input rounded-lg px-4 py-2 w-full focus:ring-2 focus:ring-[#D6A84B]/20">
                            </div>
                            <div class="flex-1">
                                <input type="text" name="spec_values[]" value="<?php echo e(old('spec_values')[$index] ?? ''); ?>" placeholder="Value (e.g., 15 kW)" class="form-input rounded-lg px-4 py-2 w-full focus:ring-2 focus:ring-[#D6A84B]/20">
                            </div>
                            <button type="button" onclick="removeSpecification(this)" class="p-2 text-red-400 hover:text-red-300 transition-colors">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <?php $__currentLoopData = $product->specifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $spec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="spec-item flex gap-3 items-start">
                            <div class="flex-1">
                                <input type="text" name="spec_labels[]" value="<?php echo e($spec->label); ?>" placeholder="Specification (e.g., Power)" class="form-input rounded-lg px-4 py-2 w-full focus:ring-2 focus:ring-[#D6A84B]/20">
                            </div>
                            <div class="flex-1">
                                <input type="text" name="spec_values[]" value="<?php echo e($spec->value); ?>" placeholder="Value (e.g., 15 kW)" class="form-input rounded-lg px-4 py-2 w-full focus:ring-2 focus:ring-[#D6A84B]/20">
                            </div>
                            <button type="button" onclick="removeSpecification(this)" class="p-2 text-red-400 hover:text-red-300 transition-colors">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            </div>
            <button type="button" onclick="addSpecification()" class="mt-4 text-sm text-[#D6A84B] hover:text-[#E8BC56] font-medium inline-flex items-center gap-2">
                <i class="fa-solid fa-plus"></i>
                Add Specification
            </button>
            <div class="text-xs text-red-400 mt-2 hidden" id="spec-error">Each specification needs both a label and a value.</div>
        </div>

        <!-- YouTube Videos -->
        <div class="admin-card rounded-xl p-6">
            <h3 class="text-lg font-bold text-white mb-4"><i class="fa-brands fa-youtube text-red-500 mr-1"></i> YouTube Videos</h3>
            <p class="text-sm text-[#9CA3AF] mb-4">Product ki YouTube videos ke links paste karein — ek ya zyada. Full link ya video ID dono chalenge.</p>
            <div id="youtube-container" class="space-y-3">
                <?php $ytRows = old('youtube_links', $product->videos->pluck('youtube_url')->all() ?: ['']); ?>
                <?php $__currentLoopData = $ytRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ytLink): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="youtube-item flex gap-3 items-start">
                        <input type="text" name="youtube_links[]" value="<?php echo e($ytLink); ?>" placeholder="https://www.youtube.com/watch?v=..." class="form-input rounded-lg px-4 py-2 w-full focus:ring-2 focus:ring-[#D6A84B]/20">
                        <button type="button" onclick="removeYoutubeRow(this)" class="p-2 text-red-400 hover:text-red-300 transition-colors">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <button type="button" onclick="addYoutubeRow()" class="mt-4 text-sm text-[#D6A84B] hover:text-[#E8BC56] font-medium inline-flex items-center gap-2">
                <i class="fa-solid fa-plus"></i>
                Add YouTube Video
            </button>
            <?php $__errorArgs = ['youtube_links'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="text-red-400 text-sm mt-2"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            <?php $__errorArgs = ['youtube_links.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="text-red-400 text-sm mt-2"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <!-- Product Features -->
        <div class="admin-card rounded-xl p-6">
            <h3 class="text-lg font-bold text-white mb-4">Product Features</h3>
            <p class="text-sm text-[#9CA3AF] mb-4">List key features of this product</p>
            <div id="features-container" class="space-y-3">
                <?php if(old('features')): ?>
                    <?php $__currentLoopData = old('features'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="feature-item flex gap-3 items-start">
                            <div class="flex-1">
                                <input type="text" name="features[]" value="<?php echo e($feature); ?>" placeholder="Feature (e.g., Fast heating with minimal distortion)" class="form-input rounded-lg px-4 py-2 w-full focus:ring-2 focus:ring-[#D6A84B]/20">
                            </div>
                            <button type="button" onclick="removeFeature(this)" class="p-2 text-red-400 hover:text-red-300 transition-colors">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <?php $__currentLoopData = $product->features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="feature-item flex gap-3 items-start">
                            <div class="flex-1">
                                <input type="text" name="features[]" value="<?php echo e($feature->title); ?>" placeholder="Feature (e.g., Fast heating with minimal distortion)" class="form-input rounded-lg px-4 py-2 w-full focus:ring-2 focus:ring-[#D6A84B]/20">
                            </div>
                            <button type="button" onclick="removeFeature(this)" class="p-2 text-red-400 hover:text-red-300 transition-colors">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            </div>
            <button type="button" onclick="addFeature()" class="mt-4 text-sm text-[#D6A84B] hover:text-[#E8BC56] font-medium inline-flex items-center gap-2">
                <i class="fa-solid fa-plus"></i>
                Add Feature
            </button>
        </div>

        <!-- Applications -->
        <div class="admin-card rounded-xl p-6">
            <h3 class="text-lg font-bold text-white mb-4">Applications</h3>
            <p class="text-sm text-[#9CA3AF] mb-4">Industries and applications where this product is used</p>
            <div id="applications-container" class="space-y-3">
                <?php if(old('applications')): ?>
                    <?php $__currentLoopData = old('applications'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $application): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="application-item flex gap-3 items-start">
                            <div class="flex-1">
                                <input type="text" name="applications[]" value="<?php echo e($application); ?>" placeholder="Application (e.g., Brazing and soldering)" class="form-input rounded-lg px-4 py-2 w-full focus:ring-2 focus:ring-[#D6A84B]/20">
                            </div>
                            <button type="button" onclick="removeApplication(this)" class="p-2 text-red-400 hover:text-red-300 transition-colors">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <?php $__currentLoopData = $product->applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $application): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="application-item flex gap-3 items-start">
                            <div class="flex-1">
                                <input type="text" name="applications[]" value="<?php echo e($application->title); ?>" placeholder="Application (e.g., Brazing and soldering)" class="form-input rounded-lg px-4 py-2 w-full focus:ring-2 focus:ring-[#D6A84B]/20">
                            </div>
                            <button type="button" onclick="removeApplication(this)" class="p-2 text-red-400 hover:text-red-300 transition-colors">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            </div>
            <button type="button" onclick="addApplication()" class="mt-4 text-sm text-[#D6A84B] hover:text-[#E8BC56] font-medium inline-flex items-center gap-2">
                <i class="fa-solid fa-plus"></i>
                Add Application
            </button>
        </div>

        <!-- Submit Buttons -->
        <div class="flex justify-end gap-4 pt-6 border-t border-[#183B56]/30">
            <a href="<?php echo e(route('admin.products.index')); ?>" class="px-6 py-3 text-[#9CA3AF] hover:text-white transition-colors font-medium">Cancel</a>
            <button type="submit" class="btn-primary px-8 py-3 rounded-lg font-semibold inline-flex items-center gap-2">
                <i class="fa-solid fa-save"></i>
                <?php echo e($product->exists ? 'Update Product' : 'Create Product'); ?>

            </button>
        </div>
    </form>
</div>

<script>
    // Generate slug from product name
    function generateSlug() {
        const nameInput = document.querySelector('input[name="name"]');
        if (nameInput && nameInput.value) {
            const slug = nameInput.value
                .toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-')
                .trim('-');
            document.querySelector('input[name="slug"]').value = slug;
        }
    }

    // Add YouTube video row
    function addYoutubeRow() {
        const container = document.getElementById('youtube-container');

        const html = `
            <div class="youtube-item flex gap-3 items-start">
                <input type="text" name="youtube_links[]" placeholder="https://www.youtube.com/watch?v=..." class="form-input rounded-lg px-4 py-2 w-full focus:ring-2 focus:ring-[#D6A84B]/20">
                <button type="button" onclick="removeYoutubeRow(this)" class="p-2 text-red-400 hover:text-red-300 transition-colors">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </div>
        `;

        container.insertAdjacentHTML('beforeend', html);
    }

    // Remove YouTube video row
    function removeYoutubeRow(button) {
        button.closest('.youtube-item').remove();
    }

    // Add specification row
    function addSpecification() {
        const container = document.getElementById('specifications-container');
        const index = container.children.length;

        const html = `
            <div class="spec-item flex gap-3 items-start">
                <div class="flex-1">
                    <input type="text" name="spec_labels[]" placeholder="Specification (e.g., Power)" class="form-input rounded-lg px-4 py-2 w-full focus:ring-2 focus:ring-[#D6A84B]/20">
                </div>
                <div class="flex-1">
                    <input type="text" name="spec_values[]" placeholder="Value (e.g., 15 kW)" class="form-input rounded-lg px-4 py-2 w-full focus:ring-2 focus:ring-[#D6A84B]/20">
                </div>
                <button type="button" onclick="removeSpecification(this)" class="p-2 text-red-400 hover:text-red-300 transition-colors">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </div>
        `;

        container.insertAdjacentHTML('beforeend', html);
    }

    // Remove specification row
    function removeSpecification(button) {
        button.closest('.spec-item').remove();
        validateSpecifications();
    }

    // Add feature row
    function addFeature() {
        const container = document.getElementById('features-container');

        const html = `
            <div class="feature-item flex gap-3 items-start">
                <div class="flex-1">
                    <input type="text" name="features[]" placeholder="Feature (e.g., Fast heating with minimal distortion)" class="form-input rounded-lg px-4 py-2 w-full focus:ring-2 focus:ring-[#D6A84B]/20">
                </div>
                <button type="button" onclick="removeFeature(this)" class="p-2 text-red-400 hover:text-red-300 transition-colors">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </div>
        `;

        container.insertAdjacentHTML('beforeend', html);
    }

    // Remove feature row
    function removeFeature(button) {
        button.closest('.feature-item').remove();
    }

    // Add application row
    function addApplication() {
        const container = document.getElementById('applications-container');

        const html = `
            <div class="application-item flex gap-3 items-start">
                <div class="flex-1">
                    <input type="text" name="applications[]" placeholder="Application (e.g., Brazing and soldering)" class="form-input rounded-lg px-4 py-2 w-full focus:ring-2 focus:ring-[#D6A84B]/20">
                </div>
                <button type="button" onclick="removeApplication(this)" class="p-2 text-red-400 hover:text-red-300 transition-colors">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </div>
        `;

        container.insertAdjacentHTML('beforeend', html);
    }

    // Remove application row
    function removeApplication(button) {
        button.closest('.application-item').remove();
    }

    // Validate specifications
    function validateSpecifications() {
        const labels = document.querySelectorAll('input[name="spec_labels[]"]');
        const values = document.querySelectorAll('input[name="spec_values[]"]');

        if (labels.length !== values.length) {
            document.getElementById('spec-error').classList.remove('hidden');
            return false;
        }

        let hasEmpty = false;
        labels.forEach((label, index) => {
            if (!label.value.trim() || !values[index].value.trim()) {
                hasEmpty = true;
                label.classList.add('border-red-500');
                values[index].classList.add('border-red-500');
            } else {
                label.classList.remove('border-red-500');
                values[index].classList.remove('border-red-500');
            }
        });

        if (hasEmpty) {
            document.getElementById('spec-error').classList.remove('hidden');
            return false;
        } else {
            document.getElementById('spec-error').classList.add('hidden');
            return true;
        }
    }

    // Form validation
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('admin-form');

        // Real-time validation for specifications
        document.querySelectorAll('input[name="spec_labels[]"], input[name="spec_values[]"]').forEach(input => {
            input.addEventListener('input', validateSpecifications);
        });

        // Form submission
        form.addEventListener('submit', function(e) {
            if (!validateSpecifications()) {
                e.preventDefault();
                return;
            }
        });

        // Main Image live preview handler
        const mainInput = document.getElementById('main_image_input');
        const newPreviewBox = document.getElementById('new_main_image_preview_box');
        const newPreviewImg = document.getElementById('new_main_image_preview');
        const newPreviewMeta = document.getElementById('new_main_image_meta');
        const currentContainer = document.getElementById('current_main_image_container');
        const uploadZone = document.getElementById('main_image_upload_zone');

        mainInput?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                if (file.size > 6 * 1024 * 1024) {
                    alert('Main image size exceeds 6MB. Please choose a smaller image.');
                    e.target.value = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(evt) {
                    newPreviewImg.src = evt.target.result;
                    const sizeKb = (file.size / 1024).toFixed(1);
                    newPreviewMeta.innerHTML = `<span><i class="fa-solid fa-file-image mr-1"></i> ${file.name}</span><span>${sizeKb} KB</span>`;
                    newPreviewBox.classList.remove('hidden');
                    if (currentContainer) currentContainer.classList.add('hidden');
                    if (uploadZone) uploadZone.classList.add('hidden');
                    document.getElementById('remove_main_image_input').value = '0';
                    document.getElementById('main_image_removed_box')?.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            }
        });

        // Additional Images multi-file live preview handler
        const additionalInput = document.getElementById('additional_images_input');
        const newGalleryContainer = document.getElementById('new_gallery_preview_container');
        const newGalleryGrid = document.getElementById('new_gallery_previews');
        const newGalleryCountLabel = document.getElementById('new_gallery_count_label');

        additionalInput?.addEventListener('change', function(e) {
            const files = Array.from(e.target.files);
            if (files.length > 10) {
                alert('Maximum 10 additional images allowed.');
                e.target.value = '';
                newGalleryContainer.classList.add('hidden');
                newGalleryGrid.innerHTML = '';
                return;
            }

            if (files.length === 0) {
                newGalleryContainer.classList.add('hidden');
                newGalleryGrid.innerHTML = '';
                return;
            }

            newGalleryGrid.innerHTML = '';
            newGalleryCountLabel.textContent = `${files.length} New Image${files.length > 1 ? 's' : ''} Ready to Upload`;
            newGalleryContainer.classList.remove('hidden');

            files.forEach((file, idx) => {
                const reader = new FileReader();
                reader.onload = function(evt) {
                    const div = document.createElement('div');
                    div.className = 'relative rounded-lg overflow-hidden border border-[#D6A84B]/60 bg-[#0B1521]';
                    div.innerHTML = `
                        <img src="${evt.target.result}" class="w-full h-20 object-cover">
                        <span class="absolute bottom-1 left-1 bg-black/70 text-[9px] text-[#D6A84B] px-1.5 py-0.5 rounded truncate max-w-[90%]">
                            ${file.name}
                        </span>
                    `;
                    newGalleryGrid.appendChild(div);
                };
                reader.readAsDataURL(file);
            });
        });
    });

    // Helper functions for Main Image
    function cancelNewMainImage() {
        const mainInput = document.getElementById('main_image_input');
        if (mainInput) mainInput.value = '';
        document.getElementById('new_main_image_preview_box')?.classList.add('hidden');
        const currentContainer = document.getElementById('current_main_image_container');
        const uploadZone = document.getElementById('main_image_upload_zone');

        if (currentContainer && document.getElementById('remove_main_image_input').value === '0') {
            currentContainer.classList.remove('hidden');
        } else if (uploadZone) {
            uploadZone.classList.remove('hidden');
        }
    }

    function markMainImageRemoval() {
        document.getElementById('remove_main_image_input').value = '1';
        document.getElementById('current_main_image_container')?.classList.add('hidden');
        document.getElementById('main_image_removed_box')?.classList.remove('hidden');
        document.getElementById('main_image_upload_zone')?.classList.remove('hidden');
    }

    function cancelMainImageRemoval() {
        document.getElementById('remove_main_image_input').value = '0';
        document.getElementById('main_image_removed_box')?.classList.add('hidden');
        document.getElementById('current_main_image_container')?.classList.remove('hidden');
        document.getElementById('main_image_upload_zone')?.classList.add('hidden');
    }

    // Clear newly selected gallery images
    function clearNewGallerySelection() {
        const additionalInput = document.getElementById('additional_images_input');
        if (additionalInput) additionalInput.value = '';
        document.getElementById('new_gallery_preview_container')?.classList.add('hidden');
        const grid = document.getElementById('new_gallery_previews');
        if (grid) grid.innerHTML = '';
    }

    // Function to remove additional image via AJAX
    function removeAdditionalImage(productId, imageId, buttonElement) {
        if (!confirm('Are you sure you want to remove this image from the gallery?')) {
            return;
        }

        const card = buttonElement ? buttonElement.closest('.gallery-image-card') : document.getElementById(`gallery_card_${imageId}`);
        if (card) {
            card.style.opacity = '0.4';
            card.style.pointerEvents = 'none';
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        const targetUrl = productId 
            ? `/admin/products/${productId}/images/${imageId}` 
            : `/admin/products/images/${imageId}`;

        fetch(targetUrl, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(async response => {
            if (!response.ok) {
                const text = await response.text();
                throw new Error('Server responded with ' + response.status);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                if (card) {
                    card.style.transform = 'scale(0.8)';
                    card.style.opacity = '0';
                    setTimeout(() => card.remove(), 250);
                }
                showAdminToast(data.message || 'Gallery image removed.');
            } else {
                alert(data.message || 'Failed to remove image');
                if (card) {
                    card.style.opacity = '1';
                    card.style.pointerEvents = 'auto';
                }
            }
        })
        .catch(error => {
            console.error('Error removing image:', error);
            alert('An error occurred while removing the image. Please try again.');
            if (card) {
                card.style.opacity = '1';
                card.style.pointerEvents = 'auto';
            }
        });
    }

    // Toast Notification helper
    function showAdminToast(msg) {
        const toast = document.createElement('div');
        toast.className = 'fixed bottom-5 right-5 z-50 bg-[#183B56] border border-[#D6A84B] text-white px-5 py-3 rounded-xl shadow-2xl flex items-center gap-2.5 transition-all duration-300';
        toast.innerHTML = '<i class="fa-solid fa-circle-check text-[#D6A84B]"></i> <span class="text-sm font-medium">' + msg + '</span>';
        document.body.appendChild(toast);
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(10px)';
            setTimeout(() => toast.remove(), 300);
        }, 3500);
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website 2\resources\views/admin/products/edit.blade.php ENDPATH**/ ?>