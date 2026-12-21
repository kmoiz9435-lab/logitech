@extends('admin.layouts.admin')
@section('page_title', 'Clients')
@section('page_description', 'Manage client logos shown on the home page')
@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-white">Clients</h2>
            <p class="text-[#9CA3AF] mt-1">Home page ke "Our Clients" section ke logos yahan se add ya remove karein.</p>
        </div>
        <a href="{{ route('admin.clients.create') }}" class="btn-primary px-6 py-3 rounded-xl font-semibold text-sm inline-flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> Add Client
        </a>
    </div>

    @if(session('success'))
        <div class="admin-card rounded-xl p-4 text-sm text-[#6EE7B7] border-[#10B981]/40">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
        @forelse($clients as $client)
            <div class="admin-card rounded-xl overflow-hidden flex flex-col">
                <div class="relative aspect-[3/2] bg-white flex items-center justify-center p-5 overflow-hidden">
                    @if($client->logo)
                        <img src="{{ $client->logo_url }}" alt="{{ $client->name }}" class="max-h-full max-w-full object-contain">
                    @else
                        <span class="text-[#263746] font-extrabold text-lg text-center">{{ $client->name }}</span>
                    @endif
                    <span class="absolute top-2.5 left-2.5 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-[#0B1521]/95 text-white border border-[#183B56] shadow-lg backdrop-blur-sm">
                        <span class="w-2 h-2 rounded-full {{ $client->is_active ? 'bg-emerald-400' : 'bg-gray-400' }}"></span>
                        {{ $client->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>
                <div class="p-4 flex flex-col flex-grow">
                    <h3 class="font-bold text-white text-sm mb-1 line-clamp-1">{{ $client->name }}</h3>
                    <p class="text-xs text-[#9CA3AF] mb-1 line-clamp-1">{{ $client->website_url ?: 'No website link' }}</p>
                    <p class="text-xs text-[#9CA3AF] mb-3 flex-grow">Sort: {{ $client->sort_order }}</p>
                    <div class="flex gap-2 justify-end">
                        <a href="{{ route('admin.clients.edit', $client) }}" class="p-2 text-[#9CA3AF] hover:text-[#3B82F6] transition-colors" title="Edit"><i class="fa-solid fa-pencil text-sm"></i></a>
                        <button onclick="confirmDelete({{ $client->id }})" class="p-2 text-[#9CA3AF] hover:text-red-400 transition-colors" title="Delete"><i class="fa-solid fa-trash text-sm"></i></button>
                        <form id="delete-form-{{ $client->id }}" action="{{ route('admin.clients.destroy', $client) }}" method="POST" class="hidden">
                            @csrf @method('DELETE')
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <i class="fa-solid fa-handshake text-5xl text-[#9CA3AF] mb-4"></i>
                <h3 class="text-xl font-medium text-white mb-2">No clients yet</h3>
                <p class="text-[#9CA3AF] mb-6">Client logos add karein taake home page par show hon.</p>
                <a href="{{ route('admin.clients.create') }}" class="btn-primary px-6 py-3 rounded-lg font-medium inline-flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i> Add Client
                </a>
            </div>
        @endforelse
    </div>

    <div class="mt-6">{{ $clients->links() }}</div>
</div>

<script>
    function confirmDelete(id) {
        if (confirm('Delete this client? This cannot be undone.')) {
            document.getElementById('delete-form-' + id).submit();
        }
    }
</script>
@endsection
