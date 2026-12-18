@extends('admin.layouts.admin')
@section('page_title', 'Add Application')
@section('page_description', 'Create a new application tile and detail page')

@section('content')
<div class="max-w-4xl mx-auto">
    @if($errors->any())
        <div class="rounded-xl border border-red-500/30 bg-red-500/10 text-red-300 px-4 py-3 text-sm mb-5">
            <ul class="list-disc list-inside space-y-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.applications.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="admin-card rounded-xl p-6 space-y-5">
            <h3 class="text-lg font-bold text-white border-b border-[#1B2845] pb-3">Application Details</h3>

            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm text-[#9CA3AF] mb-2">Title *</label>
                    <input type="text" name="title" value="{{ old('title') }}" placeholder="e.g. Induction Melting" class="w-full px-4 py-3 rounded-lg form-input text-sm focus:border-[#D6A84B]" required>
                </div>
                <div>
                    <label class="block text-sm text-[#9CA3AF] mb-2">Slug (URL)</label>
                    <input type="text" name="slug" value="{{ old('slug') }}" placeholder="auto-generated if empty" class="w-full px-4 py-3 rounded-lg form-input text-sm focus:border-[#D6A84B]">
                </div>
            </div>

            <div>
                <label class="block text-sm text-[#9CA3AF] mb-2">Tile Image</label>
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="w-full px-4 py-3 rounded-lg form-input text-sm focus:border-[#D6A84B]">
                <p class="text-xs text-[#9CA3AF] mt-1">Shown on the applications listing tile and at the top of the detail page (JPG, PNG or WEBP, max 6 MB).</p>
            </div>

            <div>
                <label class="block text-sm text-[#9CA3AF] mb-2">Short Description</label>
                <textarea name="short_description" rows="2" placeholder="One or two lines shown on the tile" class="w-full px-4 py-3 rounded-lg form-input text-sm focus:border-[#D6A84B]">{{ old('short_description') }}</textarea>
            </div>

            <div>
                <label class="block text-sm text-[#9CA3AF] mb-2">Full Description</label>
                <textarea name="description" rows="10" placeholder="Full description shown on the application detail page. Use blank lines for paragraphs." class="w-full px-4 py-3 rounded-lg form-input text-sm focus:border-[#D6A84B]">{{ old('description') }}</textarea>
            </div>

            <div class="flex flex-wrap items-center gap-6">
                <label class="flex items-center gap-2 text-sm text-[#9CA3AF] cursor-pointer">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="custom-checkbox">
                    Active (visible on website)
                </label>
                <div class="flex items-center gap-3">
                    <label class="text-sm text-[#9CA3AF]">Sort order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" class="w-24 px-3 py-2 rounded-lg form-input text-sm focus:border-[#D6A84B]">
                </div>
            </div>
        </div>

        <div class="admin-card rounded-xl p-6">
            <h3 class="text-lg font-bold text-white border-b border-[#1B2845] pb-3 mb-2">Related Products</h3>
            <p class="text-xs text-[#9CA3AF] mb-4">Select the products that should be linked on this application's detail page.</p>
            <div class="max-h-72 overflow-y-auto custom-scrollbar space-y-3">
                @forelse($products as $product)
                    <label class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-[#183B56]/30 cursor-pointer">
                        <input type="checkbox" name="products[]" value="{{ $product->id }}" {{ in_array($product->id, old('products', [])) ? 'checked' : '' }} class="custom-checkbox">
                        <span class="text-sm text-white">{{ $product->name }}</span>
                        <span class="text-xs text-[#9CA3AF] ml-auto">{{ $product->category?->name }}</span>
                    </label>
                @empty
                    <p class="text-sm text-[#9CA3AF]">No products available yet. Add products first.</p>
                @endforelse
            </div>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('admin.applications.index') }}" class="flex-1 text-center bg-[#183B56] text-white font-semibold py-3 rounded-lg hover:bg-[#25466B] transition">Cancel</a>
            <button type="submit" class="flex-1 btn-primary text-[#101D2D] font-bold py-3 rounded-lg">Create Application</button>
        </div>
    </form>
</div>
@endsection
