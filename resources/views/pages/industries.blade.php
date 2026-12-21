@extends('layouts.frontend')

@section('content')
    {{-- Page Hero --}}
    <section class="relative overflow-hidden bg-[#263746] pt-24 lg:pt-28 pb-12">
        <div class="absolute inset-0 bg-gradient-to-b from-[#263746]/70 via-[#263746]/90 to-[#263746]"></div>
        <div class="relative container mx-auto px-6 lg:px-16 pt-8">
            <nav aria-label="Breadcrumb" class="text-xs font-medium text-[#AEB6BB] mb-4">
                <ol class="flex items-center gap-2">
                    <li><a href="{{ route('home') }}" class="hover:text-white">{{ setting('nav_home_label', 'Home') }}</a></li><li>/</li>
                    <li class="text-white font-semibold">{{ setting('nav_industries_label', 'Industries') }}</li>
                </ol>
            </nav>
            <h1 class="text-white text-3xl md:text-5xl lg:text-[3.2rem] font-extrabold leading-[1.1] tracking-[-0.03em]">{{ section_value('industries', 'heading', 'Our products are suitable for different industry needs') }}</h1>
            <p class="text-[#F5F5F5]/85 text-sm md:text-base mt-4 max-w-2xl leading-[1.8] border-l-2 border-[#477694] pl-4">{{ section_value('industries', 'sub_heading', 'Provides overall plant design for steel smelting, rolling, casting, forging, and heat treatment, as well as solutions for the recycling of scrap metal such as steel, copper, and aluminum.') }}</p>
        </div>
    </section>

    {{-- Industries --}}
    <section id="industries" class="relative bg-[#FFFFFF] py-12 lg:py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-16">
            @php
                $industryFallbacks = [
                    'uploads/seed/product-heat-treatment.jpg',
                    'uploads/seed/product-80kw.jpg',
                    'uploads/seed/product-50kw.jpg',
                    'uploads/seed/gallery-3.jpg',
                    'uploads/seed/gallery-5.jpg',
                    'uploads/seed/hero-induction.jpg',
                ];
            @endphp
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-6">
                @forelse($industries as $industry)
                    <a href="{{ rtrim(route('home'), '/') }}/#contact" class="group relative block overflow-hidden rounded-2xl shadow-sm hover:shadow-xl border border-[#AEB6BB]/30 transition-shadow">
                        <img src="{{ \media_url($industry->image, $industryFallbacks[$loop->index % count($industryFallbacks)]) }}" alt="{{ $industry->title }}" class="w-full h-64 sm:h-72 lg:h-80 object-cover group-hover:scale-[1.04] transition-transform duration-700" loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#101D2D]/40 via-transparent to-transparent pointer-events-none"></div>
                        <div class="absolute left-4 right-4 bottom-4 sm:left-5 sm:bottom-5 sm:right-auto sm:max-w-[80%] bg-white/95 backdrop-blur-sm rounded-md shadow-lg px-5 py-4">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-[#477694] mb-1">{{ \setting('company_name', 'InduHeat Systems') }}</span>
                            <span class="flex items-center gap-2 text-base sm:text-lg font-extrabold text-[#101D2D] leading-snug">
                                {{ $industry->title }}
                                <i class="fa-solid fa-arrow-right text-xs text-[#477694] shrink-0 group-hover:translate-x-1 transition-transform"></i>
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="col-span-1 md:col-span-2 text-center text-[#64748B] py-12">{{ \setting('industries_empty_label', 'Industries coming soon.') }}</div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
