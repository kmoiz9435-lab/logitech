@extends('admin.layouts.admin')
@section('page_title', 'Add Client')
@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-white">Add Client</h2>
            <p class="text-[#9CA3AF] mt-1">Home page ke "Our Clients" section mein naya client add karein</p>
        </div>
        <a href="{{ route('admin.clients.index') }}" class="px-4 py-2 text-[#9CA3AF] hover:text-white transition-colors">Cancel</a>
    </div>

    @if($errors->any())
        <div class="admin-card rounded-xl p-4 text-sm text-red-300 mb-6 space-y-1">
            @foreach($errors->all() as $err)<div>{{ $err }}</div>@endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.clients.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        <div class="admin-card rounded-xl p-6 space-y-5">
            <div>
                <label class="block text-sm font-medium text-[#9CA3AF] mb-2">Client Name <span class="text-red-400">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" required class="form-input rounded-lg px-4 py-3 w-full" placeholder="e.g., Pakistan Steel Mills">
            </div>
            <div>
                <label class="block text-sm font-medium text-[#9CA3AF] mb-2">Logo</label>
                <input type="file" name="logo" accept="image/*" class="form-input rounded-lg px-4 py-2.5 w-full text-sm">
                <p class="text-xs text-[#9CA3AF] mt-1">JPG, PNG, WebP &mdash; max 4MB. Logo na ho to client ka naam show hoga.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#9CA3AF] mb-2">Website URL</label>
                <input type="url" name="website_url" value="{{ old('website_url') }}" class="form-input rounded-lg px-4 py-3 w-full" placeholder="https://example.com">
            </div>
            <div>
                <label class="block text-sm font-medium text-[#9CA3AF] mb-2">Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" class="form-input rounded-lg px-4 py-3 w-full">
            </div>
            <label class="flex items-center gap-3 text-sm text-[#F4F6F8] cursor-pointer">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" checked class="custom-checkbox"> Active (site pe dikhane ke liye)
            </label>
        </div>

        <div class="flex justify-end gap-4">
            <a href="{{ route('admin.clients.index') }}" class="px-6 py-3 text-[#9CA3AF] hover:text-white transition-colors font-medium">Cancel</a>
            <button type="submit" class="btn-primary px-8 py-3 rounded-lg font-semibold inline-flex items-center gap-2"><i class="fa-solid fa-floppy-disk"></i> Save Client</button>
        </div>
    </form>
</div>
@endsection
