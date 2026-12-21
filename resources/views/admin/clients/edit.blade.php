@extends('admin.layouts.admin')
@section('page_title', 'Edit Client')
@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-white">Edit Client</h2>
            <p class="text-[#9CA3AF] mt-1">{{ $client->name }}</p>
        </div>
        <a href="{{ route('admin.clients.index') }}" class="px-4 py-2 text-[#9CA3AF] hover:text-white transition-colors">Cancel</a>
    </div>

    @if($errors->any())
        <div class="admin-card rounded-xl p-4 text-sm text-red-300 mb-6 space-y-1">
            @foreach($errors->all() as $err)<div>{{ $err }}</div>@endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.clients.update', $client) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')
        <div class="admin-card rounded-xl p-6 space-y-5">
            <div>
                <label class="block text-sm font-medium text-[#9CA3AF] mb-2">Client Name <span class="text-red-400">*</span></label>
                <input type="text" name="name" value="{{ old('name', $client->name) }}" required class="form-input rounded-lg px-4 py-3 w-full">
            </div>
            <div>
                <label class="block text-sm font-medium text-[#9CA3AF] mb-2">Logo</label>
                @if($client->logo)
                    <div class="bg-white rounded-lg p-4 mb-3 inline-flex items-center justify-center border border-[#183B56]/40">
                        <img src="{{ $client->logo_url }}" alt="{{ $client->name }}" class="h-16 max-w-[220px] object-contain">
                    </div>
                @endif
                <input type="file" name="logo" accept="image/*" class="form-input rounded-lg px-4 py-2.5 w-full text-sm">
                <p class="text-xs text-[#9CA3AF] mt-1">Naya logo select karein warna purana rahega.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#9CA3AF] mb-2">Website URL</label>
                <input type="url" name="website_url" value="{{ old('website_url', $client->website_url) }}" class="form-input rounded-lg px-4 py-3 w-full" placeholder="https://example.com">
            </div>
            <div>
                <label class="block text-sm font-medium text-[#9CA3AF] mb-2">Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $client->sort_order) }}" min="0" class="form-input rounded-lg px-4 py-3 w-full">
            </div>
            <label class="flex items-center gap-3 text-sm text-[#F4F6F8] cursor-pointer">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $client->is_active) ? 'checked' : '' }} class="custom-checkbox"> Active (site pe dikhane ke liye)
            </label>
        </div>

        <div class="flex justify-end gap-4">
            <a href="{{ route('admin.clients.index') }}" class="px-6 py-3 text-[#9CA3AF] hover:text-white transition-colors font-medium">Cancel</a>
            <button type="submit" class="btn-primary px-8 py-3 rounded-lg font-semibold inline-flex items-center gap-2"><i class="fa-solid fa-floppy-disk"></i> Update</button>
        </div>
    </form>
</div>
@endsection
