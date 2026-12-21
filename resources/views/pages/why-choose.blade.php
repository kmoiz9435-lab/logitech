@extends('layouts.frontend')

@section('content')
    {{-- Page Hero --}}
    <section class="relative overflow-hidden bg-[#263746] pt-24 lg:pt-28 pb-12">
        <div class="absolute inset-0 bg-gradient-to-b from-[#263746]/70 via-[#263746]/90 to-[#263746]"></div>
        <div class="relative container mx-auto px-6 lg:px-16 pt-8">
            <nav aria-label="Breadcrumb" class="text-xs font-medium text-[#AEB6BB] mb-4">
                <ol class="flex items-center gap-2">
                    <li><a href="{{ route('home') }}" class="hover:text-white">{{ setting('nav_home_label', 'Home') }}</a></li><li>/</li>
                    <li class="text-white font-semibold">{{ setting('nav_why_label', 'Why Choose Us') }}</li>
                </ol>
            </nav>
            <h1 class="text-white text-3xl md:text-5xl lg:text-[3.2rem] font-extrabold leading-[1.1] tracking-[-0.03em]">{{ section_value('why_choose', 'heading', 'Engineered Advantage, Proven in Production') }}</h1>
            <p class="text-[#F5F5F5]/85 text-sm md:text-base mt-4 max-w-2xl leading-[1.8] border-l-2 border-[#477694] pl-4">{{ section_value('why_choose', 'sub_heading', 'We combine advanced power electronics with practical engineering to deliver induction heating systems that keep your operation productive.') }}</p>
        </div>
    </section>

    {{-- Why Choose Us --}}
    <section id="why-choose" class="relative bg-[#F5F5F5] py-12 lg:py-16">
        <div class="container mx-auto px-6 lg:px-16">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
                @forelse($whyChoose as $item)
                    <div class="bg-[#FFFFFF] rounded-2xl border border-[#AEB6BB]/40 p-8 hover:border-[#477694] transition-all hover:-translate-y-1 shadow-sm hover:shadow-md">
                        <div class="w-14 h-14 rounded-xl bg-[#477694]/10 flex items-center justify-center mb-5 text-[#477694] text-xl">
                            <i class="fa-solid fa-{{ $item->icon ?? 'check-circle' }}"></i>
                        </div>
                        <h3 class="text-xl font-extrabold mb-3 tracking-tight text-[#263746]">{{ $item->title }}</h3>
                        <p class="text-[#64748B] text-sm leading-relaxed">{{ $item->description }}</p>
                    </div>
                @empty
                    <div class="col-span-3 text-center text-[#64748B] py-12">{{ \setting('why_empty_label', 'Why Choose Us content coming soon.') }}</div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
