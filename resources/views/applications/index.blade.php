@extends('layouts.frontend')

@section('content')
    <section class="relative min-h-[38vh] flex items-end overflow-hidden">
        <img src="{{ media_url(section_value('applications', 'image'), 'uploads/seed/hero-induction.jpg') }}" alt="Applications" class="absolute inset-0 w-full h-full object-cover z-0 opacity-25 scale-105">
        <div class="absolute inset-0 bg-gradient-to-t from-[#263746] via-[#263746]/80 to-[#263746]/40 z-10"></div>
        <div class="relative z-20 container mx-auto px-6 lg:px-16 pb-16 pt-36">
            <nav aria-label="Breadcrumb" class="text-xs font-medium text-[#AEB6BB] mb-4">
                <ol class="flex items-center gap-2"><li><a href="{{ route('home') }}" class="hover:text-white">{{ setting('nav_home_label', 'Home') }}</a></li><li>/</li><li class="text-white font-semibold">{{ setting('nav_applications_label', 'Applications') }}</li></ol>
            </nav>
            <h1 class="text-white text-4xl md:text-6xl font-extrabold tracking-[-0.03em] leading-[1.05]">{{ section_value('applications', 'heading', 'Applications') }}</h1>
            <p class="text-[#F5F5F5]/85 text-sm md:text-base mt-4 max-w-3xl leading-[1.8] border-l-2 border-[#477694] pl-4">{{ section_value('applications', 'sub_heading', 'Discover how our induction heating and melting systems are used across industrial processes.') }}</p>
        </div>
    </section>

    <section class="relative bg-[#F5F5F5] py-12 lg:py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-16">
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6">
                @forelse($applications as $application)
                    <a href="{{ route('applications.show', $application) }}" class="group bg-white rounded-xl sm:rounded-2xl overflow-hidden border border-[#AEB6BB]/40 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col">
                        <div class="relative overflow-hidden bg-[#263746] aspect-[4/3]">
                            @if($application->image)
                                <img src="{{ $application->image_url }}" alt="{{ $application->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-[#263746] to-[#477694]">
                                    <i class="fa-solid fa-fire text-6xl text-white/25"></i>
                                </div>
                            @endif
                            <span class="absolute bottom-3 right-3 w-9 h-9 rounded-full bg-[#477694] text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity shadow-lg">
                                <i class="fa-solid fa-arrow-right text-xs"></i>
                            </span>
                        </div>
                        <div class="p-4 sm:p-6 flex flex-col flex-grow">
                            <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-[#477694] mb-1.5">{{ setting('company_name', 'InduHeat Systems') }}</span>
                            <h2 class="text-base sm:text-xl font-extrabold text-[#263746] leading-snug group-hover:text-[#477694] transition-colors">{{ $application->title }}</h2>
                            @if($application->short_description)
                                <p class="text-[#64748B] text-xs sm:text-sm leading-relaxed mt-2 line-clamp-2">{{ $application->short_description }}</p>
                            @endif
                        </div>
                    </a>
                @empty
                    <div class="col-span-full text-center text-[#64748B] py-16">
                        <i class="fa-solid fa-fire text-5xl mb-4 block text-[#AEB6BB]"></i>
                        {{ setting('applications_empty_label', 'No applications yet.') }}
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
