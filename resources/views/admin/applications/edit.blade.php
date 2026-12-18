@extends('admin.layouts.admin')
@section('page_title', 'Edit Application')
@section('page_description', 'Update application tile and detail page')

@section('content')
<div class="max-w-4xl mx-auto">
    @if($errors->any())
        <div class="rounded-xl border border-red-500/30 bg-red-500/10 text-red-300 px-4 py-3 text-sm mb-5">
            <ul class="list-disc list-inside space-y-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.applications.update', $application) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="admin-card rounded-xl p-6 space-y-5">
            <h3 class="text-lg font-bold text-white border-b border-[#1B2845] pb-3">Application Details</h3>

            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm text-[#9CA3AF] mb-2">Title *</label>
                    <input type="text" name="title" value="{{ old('title', $application->title) }}" class="w-full px-4 py-3 rounded-lg form-input text-sm focus:border-[#D6A84B]" required>
                </div>
                <div>
                    <label class="block text-sm text-[#9CA3AF] mb-2">Slug (URL)</label>
                    <input type="text" name="slug" value="{{ old('slug', $application->slug) }}" class="w-full px-4 py-3 rounded-lg form-input text-sm focus:border-[#D6A84B]">
                </div>
            </div>

            <div>
                <label class="block text-sm text-[#9CA3AF] mb-2">Tile Image</label>
                @if($application->image)
                    <img src="{{ $application->image_url }}" alt="{{ $application->title }}" class="h-28 rounded-lg object-cover mb-3 border border-[#1B2845]">
                @endif
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="w-full px-4 py-3 rounded-lg form-input text-sm focus:border-[#D6A84B]">
                <p class="text-xs text-[#9CA3AF] mt-1">Leave empty to keep the current image.</p>
            </div>

            <div>
                <label class="block text-sm text-[#9CA3AF] mb-2">Short Description</label>
                <textarea name="short_description" rows="2" class="w-full px-4 py-3 rounded-lg form-input text-sm focus:border-[#D6A84B]">{{ old('short_description', $application->short_description) }}</textarea>
            </div>

            <div>
                <label class="block text-sm text-[#9CA3AF] mb-2">Full Description</label>
                <textarea name="description" rows="10" class="w-full px-4 py-3 rounded-lg form-input text-sm focus:border-[#D6A84B]">{{ old('description', $application->description) }}</textarea>
            </div>

            <div class="flex flex-wrap items-center gap-6">
                <label class="flex items-center gap-2 text-sm text-[#9CA3AF] cursor-pointer">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $application->is_active) ? 'checked' : '' }} class="custom-checkbox">
                    Active (visible on website)
                </label>
                <div class="flex items-center gap-3">
                    <label class="text-sm text-[#9CA3AF]">Sort order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $application->sort_order) }}" min="0" class="w-24 px-3 py-2 rounded-lg form-input text-sm focus:border-[#D6A84B]">
                </div>
            </div>
        </div>

        <div class="admin-card rounded-xl p-6">
            <h3 class="text-lg font-bold text-white border-b border-[#1B2845] pb-3 mb-2">Related Products</h3>
            <p class="text-xs text-[#9CA3AF] mb-4">Select the products that should be linked on this application's detail page.</p>
            <div class="max-h-72 overflow-y-auto custom-scrollbar space-y-3">
                @forelse($products as $product)
                    <label class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-[#183B56]/30 cursor-pointer">
                        <input type="checkbox" name="products[]" value="{{ $product->id }}" {{ in_array($product->id, old('products', $selectedProducts)) ? 'checked' : '' }} class="custom-checkbox">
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
            <button type="submit" class="flex-1 btn-primary text-[#101D2D] font-bold py-3 rounded-lg">Save Changes</button>
        </div>
    </form>
</div>
@endsection
