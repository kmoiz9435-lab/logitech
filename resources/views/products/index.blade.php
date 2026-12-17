@extends('layouts.frontend')

@section('content')
    <section class="relative min-h-[40vh] flex items-end overflow-hidden">
        <img src="{{ media_url(section_value('products', 'image'), 'uploads/seed/machine-line.jpg') }}" alt="Products" class="absolute inset-0 w-full h-full object-cover z-0 opacity-25 scale-105">
        <div class="absolute inset-0 bg-gradient-to-t from-[#263746] via-[#263746]/80 to-[#263746]/40 z-10"></div>
        <div class="relative z-20 container mx-auto px-6 lg:px-16 pb-20 pt-36">
            <nav aria-label="Breadcrumb" class="text-xs font-medium text-[#AEB6BB] mb-4">
                <ol class="flex items-center gap-2"><li><a href="{{ route('home') }}" class="hover:text-white">{{ setting('nav_home_label', 'Home') }}</a></li><li>/</li><li class="text-white font-semibold">{{ setting('product_breadcrumb_label', 'Products') }}</li></ol>
            </nav>
            <h1 class="text-white text-4xl md:text-6xl font-extrabold tracking-[-0.03em] leading-[1.05]">{{ section_value('products', 'heading') }}</h1>
            <p class="text-[#F5F5F5]/85 text-sm md:text-base mt-4 max-w-2xl leading-[1.8] border-l-2 border-[#477694] pl-4">{{ section_value('products', 'sub_heading') }}</p>
        </div>
    </section>

    <section class="relative bg-[#F5F5F5] py-10 lg:py-12">
        <div class="container mx-auto px-4 sm:px-6 lg:px-16">
            <div id="categories" class="filter-chips grid grid-cols-2 gap-2 mb-6 sm:flex sm:flex-wrap">
                <a href="{{ route('products.index') }}" class="flex items-center justify-center text-center px-3 sm:px-4 py-2 rounded-full text-xs sm:text-sm leading-tight font-semibold transition-colors {{ $selectedCategory ? 'bg-white text-[#263746] hover:bg-[#477694] hover:text-white border border-[#AEB6BB]/50' : 'bg-[#477694] text-white shadow-md' }}">{{ setting('products_all_label', 'All Products') }}</a>
                @forelse($categories as $cat)
                    <a href="{{ route('products.index', ['category' => $cat->slug]) }}" class="flex items-center justify-center text-center px-3 sm:px-4 py-2 rounded-full text-xs sm:text-sm leading-tight font-medium transition-colors {{ $selectedCategory && $selectedCategory->id === $cat->id ? 'bg-[#477694] text-white shadow-md' : 'bg-white text-[#263746] hover:bg-[#477694] hover:text-white border border-[#AEB6BB]/50' }}">{{ $cat->name }}</a>
                @empty
                    <span class="text-sm text-[#64748B] px-2">{{ setting('products_no_categories', 'No categories yet.') }}</span>
                @endforelse
            </div>

            <form method="GET" action="{{ route('products.index') }}" class="flex gap-3 mb-6">
                <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="{{ setting('products_search_placeholder', 'Search products...') }}" class="w-full px-5 py-3 rounded-xl bg-white border border-[#AEB6BB]/50 text-[#263746] text-sm focus:outline-none focus:border-[#477694]">
                <button type="submit" class="px-6 py-3 bg-[#477694] text-white rounded-xl font-semibold text-sm hover:bg-[#38607a] transition-colors shadow-sm">{{ setting('products_search_btn', 'Search') }}</button>
            </form>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-3 sm:gap-5">
                @forelse($products as $product)
                    <article class="group bg-[#FFFFFF] rounded-xl sm:rounded-2xl overflow-hidden border border-[#AEB6BB]/40 shadow-sm hover:shadow-xl transition-all duration-300 sm:hover:-translate-y-1.5 flex flex-col">
                        <a href="{{ route('products.show', $product->slug) }}" class="block overflow-hidden relative bg-white">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-32 sm:h-48 lg:h-60 object-cover group-hover:scale-[1.04] transition-transform duration-500" loading="lazy">
                            @if($product->is_featured)
                                <span class="absolute top-2 left-2 sm:top-3 sm:left-3 bg-[#477694] text-white text-[8px] sm:text-[10px] font-extrabold uppercase tracking-wide px-1.5 sm:px-2.5 py-0.5 sm:py-1 rounded sm:rounded-md shadow-md">{{ setting('products_featured_label', 'Featured') }}</span>
                            @endif
                        </a>
                        <div class="p-3 sm:p-6 flex flex-col flex-grow">
                            <span class="text-[9px] sm:text-[11px] font-bold uppercase tracking-wider text-[#477694] mb-1.5 sm:mb-2 line-clamp-1">{{ $product->category?->name }}</span>
                            <h3 class="text-sm sm:text-xl font-extrabold mb-1.5 sm:mb-3 leading-snug sm:leading-tight tracking-tight line-clamp-2"><a href="{{ route('products.show', $product->slug) }}" class="text-[#101D2D] sm:text-[#263746] hover:text-[#477694] transition-colors">{{ $product->name }}</a></h3>
                            <p class="text-[#64748B] text-[11px] sm:text-sm leading-relaxed mb-3 sm:mb-5 flex-grow line-clamp-2 md:line-clamp-3">{{ $product->short_description }}</p>
                            <a href="{{ route('products.show', $product->slug) }}" class="inline-flex w-full sm:w-auto items-center justify-center gap-1.5 sm:gap-2 px-2.5 py-1.5 sm:px-4 sm:py-2.5 rounded-md sm:rounded-lg border border-[#AEB6BB] bg-white text-[11px] sm:text-sm font-bold text-[#101D2D] sm:text-[#263746] hover:bg-[#477694] hover:border-[#477694] hover:text-white transition-colors">{{ setting('products_view_details_label', 'View Details') }} <i class="fa-solid fa-arrow-right-long text-[9px] sm:text-xs"></i></a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-2 md:col-span-3 text-center text-[#64748B] py-12">{{ setting('products_page_empty_label', 'No products found.') }}</div>
                @endforelse
            </div>

            <div class="mt-6">{{ $products->links() }}</div>
        </div>
    </section>
@endsection
