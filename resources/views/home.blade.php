@extends('main')

@section('content')
<section id="hero" class="relative h-screen flex items-end overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img
            src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=1920&h=1080&fit=crop&q=90"
            alt="Bali Paradise"
            class="w-full h-full object-cover"
            id="hero-img">
        <div class="absolute inset-0 bg-gradient-to-t from-white via-white/40 to-transparent"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-white/60 via-transparent to-transparent"></div>
    </div>

    <div class="relative z-20 w-full px-8 lg:px-16 pb-20 lg:pb-28">
        <div class="max-w-4xl">
            <div class="flex items-center gap-3 mb-2 hero-anim" style="animation-delay:0.1s">
                <div class="w-12 h-px bg-[#1a2a3a]"></div>
                <span class="font-sans text-[#1a2a3a] text-xs tracking-[0.25em] uppercase">{{ __('home.hero_subtitle') }}</span>
            </div>

            <h1 class="font-jakarta text-[#1a2a3a] leading-none mb-4 hero-anim" style="animation-delay:0.25s; font-size: clamp(3.5rem, 9vw, 7.5rem);">
                {!! __('home.hero_title') !!}
            </h1>

            <p class="font-sans text-[#4a5a6a] text-base lg:text-lg max-w-xl leading-relaxed mb-10 mt-4 hero-anim" style="animation-delay:0.4s">
                {{ __('home.hero_description') }}
            </p>

            <div class="flex flex-wrap items-center gap-4 hero-anim" style="animation-delay:0.55s">
                <a href="{{ route('tours.index') }}"
                    class="group inline-flex items-center gap-3 bg-[#c9a84c] hover:bg-[#b8943d] text-white font-sans font-medium text-sm tracking-widest uppercase px-8 py-4 transition-all duration-300">
                    {{ __('home.hero_button') }}
                    <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <div class="absolute bottom-8 right-10 z-20 flex flex-col items-center gap-2 hero-anim" style="animation-delay:1s">
        <span class="font-sans text-[#1a2a3a]/30 text-xs tracking-widest uppercase" style="writing-mode:vertical-rl">{{ __('home.scroll') }}</span>
        <div class="w-px h-12 bg-[#1a2a3a]/20 relative overflow-hidden">
            <div class="w-full h-4 bg-[#c9a84c] scroll-line"></div>
        </div>
    </div>
</section>

<section class="bg-white py-28 px-8 lg:px-16 overflow-hidden">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
        {{-- Left --}}
        <div class="reveal">
            <span class="font-sans text-[#c9a84c] text-xs tracking-[0.3em] uppercase">{{ __('home.about_badge') }}</span>
            <h2 class="font-jakarta text-[#1a2a3a] mt-4 mb-6 leading-tight" style="font-size: clamp(2.5rem, 5vw, 4rem);">
                {!! __('home.about_title') !!}
            </h2>
            <div class="w-14 h-px bg-[#c9a84c] mb-8"></div>
            <p class="font-sans text-[#4a5a6a] leading-relaxed mb-6">
                {{ __('home.about_text_1') }}
            </p>
            <p class="font-sans text-[#4a5a6a] leading-relaxed mb-10">
                {{ __('home.about_text_2') }}
            </p>
            <a href="{{ route('about') }}"
                class="group inline-flex items-center gap-3 text-[#c9a84c] font-sans text-sm tracking-widest uppercase hover:gap-5 transition-all duration-300">
                {{ __('home.about_button') }}
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>

        <div class="relative h-[480px] reveal">
            <img src="https://images.unsplash.com/photo-1578469550956-0e16b69c6a3d?w=500&h=400&fit=crop&q=85"
                alt="Bali Temple"
                class="absolute left-0 top-0 w-3/5 h-4/5 object-cover shadow-2xl border border-white/5">
            <img src="https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?w=500&h=400&fit=crop&q=85"
                alt="Lombok Beach"
                class="absolute right-0 bottom-0 w-3/5 h-3/5 object-cover shadow-2xl border border-white/5">
        </div>
    </div>
</section>

<section class="bg-[#f5f7fa] py-28 px-8 lg:px-16">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 reveal">
            <div>
                <span class="font-sans text-[#c9a84c] text-xs tracking-[0.3em] uppercase">{{ __('home.dest_badge') }}</span>
                <h2 class="font-jakarta text-[#1a2a3a] mt-4 leading-tight" style="font-size: clamp(2.5rem, 5vw, 4rem);">
                    {!! __('home.dest_title') !!}
                </h2>
            </div>
            <a href="{{ route('tours.index') }}"
                class="group inline-flex items-center gap-3 text-[#8a9aaa] hover:text-[#c9a84c] font-sans text-sm tracking-widest uppercase transition-colors duration-300 mt-6 md:mt-0">
                {{ __('home.dest_all') }}
                <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>

        {{-- Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-0.5 reveal">
            {{-- Bali --}}
            <div class="dest-card group relative overflow-hidden cursor-pointer" style="height: 520px;">
                <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=800&h=1000&fit=crop&q=85"
                    alt="Bali"
                    class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-white via-white/30 to-transparent"></div>
                <div class="absolute top-5 left-5">
                    <span class="bg-[#c9a84c] text-white font-sans text-xs tracking-widest uppercase px-3 py-1.5">{{ __('home.dest_most_popular') }}</span>
                </div>
                <div class="absolute bottom-0 left-0 right-0 p-7 translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                    <h3 class="font-jakarta text-[#1a2a3a] text-4xl font-bold mb-1">{{ __('home.dest_bali_title') }}</h3>
                    <p class="font-sans text-[#4a5a6a] text-sm tracking-wide mb-4">{{ __('home.dest_bali_desc') }}</p>
                    <div class="flex items-center justify-between opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100">
                        <div class="flex items-center gap-4 font-sans text-[#4a5a6a] text-xs tracking-widest uppercase">
                            <span>{{ __('home.dest_bali_stats') }}</span>
                            <span>{{ __('home.dest_rating', ['rating' => '4.9']) }}</span>
                        </div>
                        <div class="w-8 h-8 border border-[#c9a84c] flex items-center justify-center">
                            <svg class="w-4 h-4 text-[#c9a84c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Lombok --}}
            <div class="dest-card group relative overflow-hidden cursor-pointer" style="height: 520px;">
                <img src="https://images.unsplash.com/photo-1588883652390-45b5f693eda2?w=800&h=1000&fit=crop&q=85"
                    alt="Lombok"
                    class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-white via-white/30 to-transparent"></div>
                <div class="absolute bottom-0 left-0 right-0 p-7 translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                    <h3 class="font-jakarta text-[#1a2a3a] text-4xl font-bold mb-1">{{ __('home.dest_lombok_title') }}</h3>
                    <p class="font-sans text-[#4a5a6a] text-sm tracking-wide mb-4">{{ __('home.dest_lombok_desc') }}</p>
                    <div class="flex items-center justify-between opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100">
                        <div class="flex items-center gap-4 font-sans text-[#4a5a6a] text-xs tracking-widest uppercase">
                            <span>{{ __('home.dest_lombok_stats') }}</span>
                            <span>{{ __('home.dest_rating', ['rating' => '4.8']) }}</span>
                        </div>
                        <div class="w-8 h-8 border border-[#c9a84c] flex items-center justify-center">
                            <svg class="w-4 h-4 text-[#c9a84c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Gili Islands --}}
            <div class="dest-card group relative overflow-hidden cursor-pointer" style="height: 520px;">
                <img src="https://images.unsplash.com/photo-1545569341-9eb8b30979d9?w=800&h=1000&fit=crop&q=85"
                    alt="Gili Islands"
                    class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-white via-white/30 to-transparent"></div>
                <div class="absolute bottom-0 left-0 right-0 p-7 translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                    <h3 class="font-jakarta text-[#1a2a3a] text-4xl font-bold mb-1">{{ __('home.dest_gili_title') }}</h3>
                    <p class="font-sans text-[#4a5a6a] text-sm tracking-wide mb-4">{{ __('home.dest_gili_desc') }}</p>
                    <div class="flex items-center justify-between opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100">
                        <div class="flex items-center gap-4 font-sans text-[#4a5a6a] text-xs tracking-widest uppercase">
                            <span>{{ __('home.dest_gili_stats') }}</span>
                            <span>{{ __('home.dest_rating', ['rating' => '4.9']) }}</span>
                        </div>
                        <div class="w-8 h-8 border border-[#c9a84c] flex items-center justify-center">
                            <svg class="w-4 h-4 text-[#c9a84c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-white py-28 px-8 lg:px-16 overflow-hidden">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
        {{-- Left Image --}}
        <div class="relative reveal order-2 lg:order-1">
            <div class="relative z-10">
                <img src="{{ asset('img/Trans.png') }}"
                    alt="Premium Transport"
                    class="w-full h-[500px] object-cover shadow-2xl">
            </div>
            {{-- Decorative border --}}
            <div class="absolute -bottom-5 -right-5 w-full h-full border border-[#c9a84c]/20 z-0"></div>
            {{-- Badge --}}
            <div class="absolute -top-6 -left-6 bg-[#c9a84c] text-white p-5 shadow-xl z-20">
                <div class="font-jakarta text-3xl font-bold">100%</div>
                <div class="font-sans text-xs tracking-widest uppercase opacity-80">{{ __('home.transport_badge_fully_insured') }}</div>
            </div>
        </div>

        {{-- Right Content --}}
        <div class="order-1 lg:order-2 reveal">
            <span class="font-sans text-[#c9a84c] text-xs tracking-[0.3em] uppercase">{{ __('home.transport_badge') }}</span>
            <h2 class="font-jakarta text-[#1a2a3a] mt-4 mb-6 leading-tight" style="font-size: clamp(2.5rem, 4vw, 3.5rem);">
                {!! __('home.transport_title') !!}
            </h2>
            <div class="w-14 h-px bg-[#c9a84c] mb-8"></div>
            <p class="font-sans text-[#4a5a6a] leading-relaxed mb-10">
                {{ __('home.transport_description') }}
            </p>

            {{-- Vehicle List --}}
            <div class="space-y-4">
                <div class="transport-item flex items-center gap-5 border border-[#1a2a3a]/10 p-5 hover:border-[#c9a84c]/40 transition-all duration-300 cursor-pointer group bg-white">
                    <div class="w-10 h-10 bg-[#c9a84c]/10 border border-[#c9a84c]/20 flex items-center justify-center flex-shrink-0 group-hover:bg-[#c9a84c] transition-colors duration-300">
                        <svg class="w-5 h-5 text-[#c9a84c] group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-sans font-semibold text-[#1a2a3a] text-sm tracking-wide">{{ __('home.transport_vehicle_1') }}</h3>
                        <p class="font-sans text-[#8a9aaa] text-xs mt-0.5">{{ __('home.transport_desc_1') }}</p>
                    </div>
                    <div class="ml-auto font-sans text-[#c9a84c] text-xs opacity-0 group-hover:opacity-100 transition-opacity">{{ __('home.transport_view') }}</div>
                </div>

                <div class="transport-item flex items-center gap-5 border border-[#1a2a3a]/10 p-5 hover:border-[#c9a84c]/40 transition-all duration-300 cursor-pointer group bg-white">
                    <div class="w-10 h-10 bg-[#c9a84c]/10 border border-[#c9a84c]/20 flex items-center justify-center flex-shrink-0 group-hover:bg-[#c9a84c] transition-colors duration-300">
                        <svg class="w-5 h-5 text-[#c9a84c] group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l2 2h8l2-2z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-sans font-semibold text-[#1a2a3a] text-sm tracking-wide">{{ __('home.transport_vehicle_2') }}</h3>
                        <p class="font-sans text-[#8a9aaa] text-xs mt-0.5">{{ __('home.transport_desc_2') }}</p>
                    </div>
                    <div class="ml-auto font-sans text-[#c9a84c] text-xs opacity-0 group-hover:opacity-100 transition-opacity">{{ __('home.transport_view') }}</div>
                </div>

                <div class="transport-item flex items-center gap-5 border border-[#1a2a3a]/10 p-5 hover:border-[#c9a84c]/40 transition-all duration-300 cursor-pointer group bg-white">
                    <div class="w-10 h-10 bg-[#c9a84c]/10 border border-[#c9a84c]/20 flex items-center justify-center flex-shrink-0 group-hover:bg-[#c9a84c] transition-colors duration-300">
                        <svg class="w-5 h-5 text-[#c9a84c] group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2zm0 0l7 8 7-8" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-sans font-semibold text-[#1a2a3a] text-sm tracking-wide">{{ __('home.transport_vehicle_3') }}</h3>
                        <p class="font-sans text-[#8a9aaa] text-xs mt-0.5">{{ __('home.transport_desc_3') }}</p>
                    </div>
                    <div class="ml-auto font-sans text-[#c9a84c] text-xs opacity-0 group-hover:opacity-100 transition-opacity">{{ __('home.transport_view') }}</div>
                </div>
            </div>

            <a href="{{ route('transportation') }}"
                class="group inline-flex items-center gap-3 mt-10 border border-[#c9a84c] text-[#c9a84c] hover:bg-[#c9a84c] hover:text-white font-sans text-xs tracking-widest uppercase px-8 py-3.5 transition-all duration-300">
                {{ __('home.transport_button') }}
                <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>
    </div>
</section>

{{-- ============================================================ --}}
{{-- WHY CHOOSE US --}}
{{-- ============================================================ --}}
<section class="bg-[#f5f7fa] py-28 px-8 lg:px-16">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16 reveal">
            <span class="font-sans text-[#c9a84c] text-xs tracking-[0.3em] uppercase">{{ __('home.why_badge') }}</span>
            <h2 class="font-jakarta text-[#1a2a3a] mt-4 leading-tight" style="font-size: clamp(2.5rem, 5vw, 4rem);">
                {!! __('home.why_title') !!}
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-0.5 reveal">
            {{-- Feature 1 --}}
            <div class="feature-card group relative bg-white p-10 hover:bg-[#c9a84c] transition-all duration-500 cursor-default overflow-hidden shadow-sm">
                <div class="absolute inset-0 bg-[#c9a84c] translate-y-full group-hover:translate-y-0 transition-transform duration-500 ease-out z-0"></div>
                <div class="relative z-10">
                    <div class="font-jakarta text-[#c9a84c] group-hover:text-white text-6xl font-bold mb-6 transition-colors duration-300">01</div>
                    <h3 class="font-sans text-[#1a2a3a] font-semibold text-sm tracking-widest uppercase mb-3">{{ __('home.why_1_title') }}</h3>
                    <p class="font-sans text-[#8a9aaa] group-hover:text-white/70 text-sm leading-relaxed transition-colors duration-300">{{ __('home.why_1_desc') }}</p>
                </div>
            </div>

            <div class="feature-card group relative bg-white p-10 hover:bg-[#c9a84c] transition-all duration-500 cursor-default overflow-hidden shadow-sm">
                <div class="absolute inset-0 bg-[#c9a84c] translate-y-full group-hover:translate-y-0 transition-transform duration-500 ease-out z-0"></div>
                <div class="relative z-10">
                    <div class="font-jakarta text-[#c9a84c] group-hover:text-white text-6xl font-bold mb-6 transition-colors duration-300">02</div>
                    <h3 class="font-sans text-[#1a2a3a] font-semibold text-sm tracking-widest uppercase mb-3">{{ __('home.why_2_title') }}</h3>
                    <p class="font-sans text-[#8a9aaa] group-hover:text-white/70 text-sm leading-relaxed transition-colors duration-300">{{ __('home.why_2_desc') }}</p>
                </div>
            </div>

            <div class="feature-card group relative bg-white p-10 hover:bg-[#c9a84c] transition-all duration-500 cursor-default overflow-hidden shadow-sm">
                <div class="absolute inset-0 bg-[#c9a84c] translate-y-full group-hover:translate-y-0 transition-transform duration-500 ease-out z-0"></div>
                <div class="relative z-10">
                    <div class="font-jakarta text-[#c9a84c] group-hover:text-white text-6xl font-bold mb-6 transition-colors duration-300">03</div>
                    <h3 class="font-sans text-[#1a2a3a] font-semibold text-sm tracking-widest uppercase mb-3">{{ __('home.why_3_title') }}</h3>
                    <p class="font-sans text-[#8a9aaa] group-hover:text-white/70 text-sm leading-relaxed transition-colors duration-300">{{ __('home.why_3_desc') }}</p>
                </div>
            </div>

            <div class="feature-card group relative bg-white p-10 hover:bg-[#c9a84c] transition-all duration-500 cursor-default overflow-hidden shadow-sm">
                <div class="absolute inset-0 bg-[#c9a84c] translate-y-full group-hover:translate-y-0 transition-transform duration-500 ease-out z-0"></div>
                <div class="relative z-10">
                    <div class="font-jakarta text-[#c9a84c] group-hover:text-white text-6xl font-bold mb-6 transition-colors duration-300">04</div>
                    <h3 class="font-sans text-[#1a2a3a] font-semibold text-sm tracking-widest uppercase mb-3">{{ __('home.why_4_title') }}</h3>
                    <p class="font-sans text-[#8a9aaa] group-hover:text-white/70 text-sm leading-relaxed transition-colors duration-300">{{ __('home.why_4_desc') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================ --}}
{{-- ENTERTAINMENT BAND --}}
{{-- ============================================================ --}}
<section id="band" class="bg-[#f5f7fa] py-28 px-8 lg:px-16">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 reveal">
            <div>
                <span class="font-sans text-[#c9a84c] text-xs tracking-[0.3em] uppercase">{{ __('home.band_badge') }}</span>
                <h2 class="font-jakarta text-[#1a2a3a] mt-4 leading-tight" style="font-size: clamp(2.5rem, 5vw, 4rem);">
                    {!! __('home.band_title') !!}
                </h2>
                <p class="font-sans text-[#4a5a6a] max-w-xl mt-5 leading-relaxed">
                    {{ __('home.band_description') }}
                </p>
            </div>
            <a href="{{ route('tours.index') }}"
                class="group inline-flex items-center gap-3 text-[#8a9aaa] hover:text-[#c9a84c] font-sans text-sm tracking-widest uppercase transition-colors duration-300 mt-6 md:mt-0">
                {{ __('home.band_book_now') }}
                <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>

        {{-- Image Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-0.5 reveal">

            {{-- DUO --}}
            <div class="band-card group relative overflow-hidden cursor-pointer" style="height: 480px;">
                <img src="https://images.unsplash.com/photo-1768697532387-1758d326256a?q=80&w=1974&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                    alt="Duo Acoustic Wedding Entertainment"
                    class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-[#1a2a3a] via-[#1a2a3a]/40 to-transparent"></div>
                <div class="absolute top-5 left-5">
                    <span class="bg-white/90 text-[#1a2a3a] font-sans text-xs tracking-widest uppercase px-3 py-1.5">{{ __('home.band_duo_label') }}</span>
                </div>
                <div class="absolute bottom-0 left-0 right-0 p-7">
                    <h3 class="font-jakarta text-white text-3xl font-bold mb-2">{{ __('home.band_duo_title') }}</h3>
                    <p class="font-sans text-white/70 text-sm leading-relaxed mb-5">{{ __('home.band_duo_desc') }}</p>
                    <div class="flex items-center justify-between">
                        <span class="font-jakarta text-[#c9a84c] text-lg lg:text-xl font-bold whitespace-nowrap">{{ __('home.band_duo_price') }}</span>
                        <a href="{{ route('tours.index') }}" class="w-9 h-9 border border-[#c9a84c] flex items-center justify-center flex-shrink-0 hover:bg-[#c9a84c] transition-colors duration-300 group/btn">
                            <svg class="w-4 h-4 text-[#c9a84c] group-hover/btn:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- BAND (Most Popular) --}}
            <div class="band-card group relative overflow-hidden cursor-pointer" style="height: 480px;">
                <img src="https://images.unsplash.com/photo-1775126964224-99c03c0e439c?q=80&w=735&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                    alt="Wedding Live Band Bali"
                    class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-[#1a2a3a] via-[#1a2a3a]/40 to-transparent"></div>
                <div class="absolute top-5 left-5">
                    <span class="bg-[#c9a84c] text-white font-sans text-xs tracking-widest uppercase px-3 py-1.5">{{ __('home.band_most_popular') }}</span>
                </div>
                <div class="absolute bottom-0 left-0 right-0 p-7">
                    <h3 class="font-jakarta text-white text-3xl font-bold mb-2">{{ __('home.band_band_title') }}</h3>
                    <p class="font-sans text-white/70 text-sm leading-relaxed mb-5">{{ __('home.band_band_desc') }}</p>
                    <div class="flex items-center justify-between">
                            <span class="font-jakarta text-[#c9a84c] text-lg lg:text-xl font-bold whitespace-nowrap">{{ __('home.band_band_price') }}</span>
                        <a href="{{ route('tours.index') }}" class="w-9 h-9 border border-[#c9a84c] flex items-center justify-center flex-shrink-0 hover:bg-[#c9a84c] transition-colors duration-300 group/btn">
                            <svg class="w-4 h-4 text-[#c9a84c] group-hover/btn:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- FULL BAND / SAXO --}}
            <div class="band-card group relative overflow-hidden cursor-pointer" style="height: 480px;">
                <img src="https://images.unsplash.com/photo-1707944494732-e706d511456d?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                    alt="Full Band with Saxophone Event Entertainment"
                    class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-[#1a2a3a] via-[#1a2a3a]/40 to-transparent"></div>
                <div class="absolute top-5 left-5">
                    <span class="bg-white/90 text-[#1a2a3a] font-sans text-xs tracking-widest uppercase px-3 py-1.5">{{ __('home.band_full_label') }}</span>
                </div>
                <div class="absolute bottom-0 left-0 right-0 p-7">
                    <h3 class="font-jakarta text-white text-3xl font-bold mb-2">{{ __('home.band_full_title') }}</h3>
                    <p class="font-sans text-white/70 text-sm leading-relaxed mb-5">{{ __('home.band_full_desc') }}</p>
                    <div class="flex items-center justify-between">
                        <span class="font-jakarta text-[#c9a84c] text-lg lg:text-xl font-bold whitespace-nowrap">{{ __('home.band_full_price') }}</span>
                        <a href="{{ route('tours.index') }}" class="w-9 h-9 border border-[#c9a84c] flex items-center justify-center flex-shrink-0 hover:bg-[#c9a84c] transition-colors duration-300 group/btn">
                            <svg class="w-4 h-4 text-[#c9a84c] group-hover/btn:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Event type highlight strip --}}
        <div class="flex flex-wrap items-center justify-center gap-x-10 gap-y-4 mt-14 reveal">
            <span class="font-sans text-[#8a9aaa] text-xs tracking-widest uppercase">{{ __('home.band_events_label') }}</span>
            <span class="font-sans text-[#1a2a3a] text-sm">{{ __('home.band_event_wedding') }}</span>
            <span class="w-1 h-1 bg-[#c9a84c] rounded-full"></span>
            <span class="font-sans text-[#1a2a3a] text-sm">{{ __('home.band_event_corporate') }}</span>
            <span class="w-1 h-1 bg-[#c9a84c] rounded-full"></span>
            <span class="font-sans text-[#1a2a3a] text-sm">{{ __('home.band_event_birthday') }}</span>
            <span class="w-1 h-1 bg-[#c9a84c] rounded-full"></span>
            <span class="font-sans text-[#1a2a3a] text-sm">{{ __('home.band_event_hotel') }}</span>
        </div>

        <p class="font-sans text-[#8a9aaa] text-xs text-center mt-8 tracking-wide">
            {{ __('home.band_note') }}
        </p>
    </div>
</section>

{{-- ============================================================ --}}
{{-- TESTIMONIALS --}}
{{-- ============================================================ --}}
<section class="bg-white py-28 px-8 lg:px-16">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16 reveal">
            <span class="font-sans text-[#c9a84c] text-xs tracking-[0.3em] uppercase">{{ __('home.testimonial_badge') }}</span>
            <h2 class="font-jakarta text-[#1a2a3a] mt-4 leading-tight" style="font-size: clamp(2.5rem, 5vw, 4rem);">
                {!! __('home.testimonial_title') !!}
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-0.5 reveal">
            {{-- Testimonial 1 --}}
            <div class="testimonial-card bg-[#f5f7fa] p-9 hover:bg-white transition-colors duration-300 group border-b-2 border-transparent hover:border-[#c9a84c] shadow-sm">
                <div class="flex gap-1 mb-6">
                    @for($i = 0; $i < 5; $i++)
                        <svg class="w-4 h-4 text-[#c9a84c] fill-current" viewBox="0 0 20 20">
                        <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                        </svg>
                        @endfor
                </div>
                <p class="font-jakarta text-[#4a5a6a] text-xl italic leading-relaxed mb-8">
                    {{ __('home.testimonial_1_text') }}
                </p>
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-gradient-to-br from-[#c9a84c] to-[#8b6914] flex items-center justify-center font-sans text-white font-bold text-sm">S</div>
                    <div>
                        <p class="font-sans text-[#1a2a3a] text-sm font-medium">{{ __('home.testimonial_1_name') }}</p>
                        <p class="font-sans text-[#8a9aaa] text-xs tracking-widest uppercase">{{ __('home.testimonial_1_country') }}</p>
                    </div>
                </div>
            </div>

            {{-- Testimonial 2 --}}
            <div class="testimonial-card bg-[#f5f7fa] p-9 hover:bg-white transition-colors duration-300 group border-b-2 border-transparent hover:border-[#c9a84c] shadow-sm">
                <div class="flex gap-1 mb-6">
                    @for($i = 0; $i < 5; $i++)
                        <svg class="w-4 h-4 text-[#c9a84c] fill-current" viewBox="0 0 20 20">
                        <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                        </svg>
                        @endfor
                </div>
                <p class="font-jakarta text-[#4a5a6a] text-xl italic leading-relaxed mb-8">
                    {{ __('home.testimonial_2_text') }}
                </p>
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-800 flex items-center justify-center font-sans text-white font-bold text-sm">T</div>
                    <div>
                        <p class="font-sans text-[#1a2a3a] text-sm font-medium">{{ __('home.testimonial_2_name') }}</p>
                        <p class="font-sans text-[#8a9aaa] text-xs tracking-widest uppercase">{{ __('home.testimonial_2_country') }}</p>
                    </div>
                </div>
            </div>

            {{-- Testimonial 3 --}}
            <div class="testimonial-card bg-[#f5f7fa] p-9 hover:bg-white transition-colors duration-300 group border-b-2 border-transparent hover:border-[#c9a84c] shadow-sm">
                <div class="flex gap-1 mb-6">
                    @for($i = 0; $i < 5; $i++)
                        <svg class="w-4 h-4 text-[#c9a84c] fill-current" viewBox="0 0 20 20">
                        <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                        </svg>
                        @endfor
                </div>
                <p class="font-jakarta text-[#4a5a6a] text-xl italic leading-relaxed mb-8">
                    {{ __('home.testimonial_3_text') }}
                </p>
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-emerald-800 flex items-center justify-center font-sans text-white font-bold text-sm">E</div>
                    <div>
                        <p class="font-sans text-[#1a2a3a] text-sm font-medium">{{ __('home.testimonial_3_name') }}</p>
                        <p class="font-sans text-[#8a9aaa] text-xs tracking-widest uppercase">{{ __('home.testimonial_3_country') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="relative bg-[#f5f7fa] py-32 px-8 lg:px-16 overflow-hidden">
    {{-- Background decorative text --}}
    <div class="absolute inset-0 flex items-center justify-center pointer-events-none overflow-hidden">
        <span class="font-jakarta text-[#1a2a3a]/3 font-bold select-none" style="font-size: clamp(5rem, 20vw, 16rem); white-space: nowrap;">OCEAN TOUR</span>
    </div>

    <div class="relative max-w-4xl mx-auto text-center reveal">
        <span class="font-sans text-[#c9a84c] text-xs tracking-[0.3em] uppercase">{{ __('home.cta_badge') }}</span>
        <h2 class="font-jakarta text-[#1a2a3a] mt-5 mb-6 leading-tight" style="font-size: clamp(2.5rem, 6vw, 5rem);">
            {!! __('home.cta_title') !!}
        </h2>
        <p class="font-sans text-[#8a9aaa] text-base mb-10 max-w-xl mx-auto leading-relaxed">
            {{ __('home.cta_description') }}
        </p>

        {{-- Newsletter --}}
        <div class="flex flex-col sm:flex-row gap-0 max-w-md mx-auto mb-10">
            <input type="email"
                placeholder="{{ __('home.cta_placeholder') }}"
                class="flex-1 bg-white border border-[#1a2a3a]/10 text-[#1a2a3a] font-sans text-sm px-6 py-4 focus:outline-none focus:border-[#c9a84c] placeholder:text-[#8a9aaa] transition-colors duration-300">
            <button class="bg-[#c9a84c] hover:bg-[#b8943d] text-white font-sans text-xs tracking-widest uppercase px-8 py-4 transition-colors duration-300 whitespace-nowrap">
                {{ __('home.cta_subscribe') }}
            </button>
        </div>

        <div class="flex flex-wrap gap-4 justify-center">
            <a href="{{ route('tours.index') }}"
                class="group inline-flex items-center gap-3 bg-[#c9a84c] hover:bg-[#b8943d] text-white font-sans font-medium text-sm tracking-widest uppercase px-10 py-4 transition-all duration-300">
                {{ __('home.cta_button') }}
                <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>
    </div>
</section>

<style>
    /* Hero animations */
    .hero-anim {
        opacity: 0;
        transform: translateY(28px);
        animation: heroFadeUp 0.9s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    @keyframes heroFadeUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Scroll line */
    .scroll-line {
        animation: scrollDrop 1.8s ease-in-out infinite;
    }

    @keyframes scrollDrop {
        0% {
            transform: translateY(-100%);
            opacity: 1;
        }

        80% {
            transform: translateY(300%);
            opacity: 0.2;
        }

        100% {
            transform: translateY(-100%);
            opacity: 0;
        }
    }

    /* Scroll reveal */
    .reveal {
        opacity: 0;
        transform: translateY(40px);
        transition: opacity 0.9s cubic-bezier(0.22, 1, 0.36, 1), transform 0.9s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .reveal.visible {
        opacity: 1;
        transform: translateY(0);
    }

    /* Parallax hero image */
    #hero-img {
        will-change: transform;
    }
</style>

{{-- ============================================================ --}}
{{-- SCRIPTS --}}
{{-- ============================================================ --}}
<script>
    if ('scrollRestoration' in history) history.scrollRestoration = 'manual';

    // Scroll reveal
    const reveals = document.querySelectorAll('.reveal');
    const revealObs = new IntersectionObserver((entries) => {
        entries.forEach((e, i) => {
            if (e.isIntersecting) {
                setTimeout(() => e.target.classList.add('visible'), i * 80);
                revealObs.unobserve(e.target);
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -60px 0px'
    });
    reveals.forEach(el => revealObs.observe(el));

    // Subtle parallax on hero image
    const heroImg = document.getElementById('hero-img');
    if (heroImg) {
        window.addEventListener('scroll', () => {
            const scrollY = window.scrollY;
            if (scrollY < window.innerHeight) {
                heroImg.style.transform = `translateY(${scrollY * 0.3}px)`;
            }
        }, {
            passive: true
        });
    }
</script>

@endsection
