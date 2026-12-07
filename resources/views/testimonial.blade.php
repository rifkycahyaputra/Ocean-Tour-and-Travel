@extends('main')

@section('content')

{{-- ============================================================ --}}
{{-- PAGE HERO --}}
{{-- ============================================================ --}}
<section class="relative bg-white pt-36 pb-24 px-8 lg:px-16 overflow-hidden">
    {{-- Decorative background text --}}
    <div class="absolute inset-0 flex items-center justify-center pointer-events-none overflow-hidden">
        <span class="font-jakarta font-bold select-none text-[#1a2a3a]/[0.03]"
            style="font-size: clamp(6rem, 22vw, 18rem); white-space: nowrap;">REVIEWS</span>
    </div>

    {{-- Gold accent line top-left --}}
    <div class="absolute top-0 left-16 w-px h-28 bg-gradient-to-b from-transparent to-[#c9a84c]"></div>

    <div class="relative max-w-7xl mx-auto">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-10">
            <div class="t-hero-anim" style="animation-delay:0.1s">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-px bg-[#c9a84c]"></div>
                    <span class="font-sans text-[#c9a84c] text-xs tracking-[0.3em] uppercase">Testimoni Terpercaya</span>
                </div>
                <h1 class="font-jakarta text-[#1a2a3a] leading-none" style="font-size: clamp(3rem, 7vw, 6rem);">
                    Cerita Nyata,<br>
                    <em class="text-[#c9a84c] not-italic">Pengalaman Terbaik.</em>
                </h1>
            </div>
            <div class="t-hero-anim lg:max-w-xs" style="animation-delay:0.3s">
                <p class="font-sans text-[#8a9aaa] text-sm leading-relaxed">
                    Lebih dari <strong class="text-[#1a2a3a]">5,000+</strong> traveler dari seluruh dunia telah mempercayakan perjalanan mereka kepada Ocean Tour & Travel. Inilah sebagian kisah mereka.
                </p>
            </div>
        </div>

        {{-- Stats bar --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-0.5 mt-20 t-hero-anim" style="animation-delay:0.5s">
            <div class="bg-[#f5f7fa] p-8 text-center">
                <div class="font-jakarta text-[#c9a84c] font-bold mb-1" style="font-size: 3rem;">4.9</div>
                <div class="flex justify-center gap-0.5 mb-2">
                    @for($i = 0; $i < 5; $i++)
                        <svg class="w-3.5 h-3.5 text-[#c9a84c] fill-current" viewBox="0 0 20 20">
                        <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                        </svg>
                        @endfor
                </div>
                <p class="font-sans text-[#8a9aaa] text-xs tracking-widest uppercase">Overall Rating</p>
            </div>
            <div class="bg-[#f5f7fa] p-8 text-center">
                <div class="font-jakarta text-[#1a2a3a] font-bold mb-1" style="font-size: 3rem;">5K+</div>
                <p class="font-sans text-[#8a9aaa] text-xs tracking-widest uppercase mt-3">Happy Travelers</p>
            </div>
            <div class="bg-[#f5f7fa] p-8 text-center">
                <div class="font-jakarta text-[#1a2a3a] font-bold mb-1" style="font-size: 3rem;">15+</div>
                <p class="font-sans text-[#8a9aaa] text-xs tracking-widest uppercase mt-3">Years Experience</p>
            </div>
            <div class="bg-[#f5f7fa] p-8 text-center">
                <div class="font-jakarta text-[#1a2a3a] font-bold mb-1" style="font-size: 3rem;">30+</div>
                <p class="font-sans text-[#8a9aaa] text-xs tracking-widest uppercase mt-3">Tour Destinations</p>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================ --}}
{{-- FEATURED TESTIMONIAL (LARGE CARD) --}}
{{-- ============================================================ --}}
<section class="bg-[#1a2a3a] py-24 px-8 lg:px-16 overflow-hidden relative">
    <div class="absolute top-0 right-0 w-1/2 h-full opacity-5 pointer-events-none">
        <svg width="100%" height="100%" viewBox="0 0 600 600" fill="none">
            <circle cx="600" cy="0" r="400" stroke="#c9a84c" stroke-width="1" />
            <circle cx="600" cy="0" r="300" stroke="#c9a84c" stroke-width="1" />
            <circle cx="600" cy="0" r="200" stroke="#c9a84c" stroke-width="1" />
        </svg>
    </div>

    <div class="max-w-7xl mx-auto reveal">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-0 overflow-hidden">
            {{-- Image --}}
            <div class="lg:col-span-5 relative h-72 lg:h-auto overflow-hidden">
                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=700&h=800&fit=crop&q=85&facepad=3&faces=true"
                    alt="Featured Reviewer"
                    class="w-full h-full object-cover object-top">
                <div class="absolute inset-0 bg-gradient-to-t lg:bg-gradient-to-r from-[#1a2a3a] via-transparent to-transparent"></div>
                {{-- Quote icon overlay --}}
                <div class="absolute top-6 right-6 lg:top-8 lg:right-8">
                    <svg width="48" height="36" viewBox="0 0 48 36" fill="none">
                        <path d="M0 36V22.5C0 15.333 1.833 9.583 5.5 5.25C9.167 0.917 14.333 -1 21 0L22.5 4.5C18.5 5.167 15.583 6.917 13.75 9.75C11.917 12.583 11.083 15.667 11.25 19H21V36H0ZM27 36V22.5C27 15.333 28.833 9.583 32.5 5.25C36.167 0.917 41.333 -1 48 0L49.5 4.5C45.5 5.167 42.583 6.917 40.75 9.75C38.917 12.583 38.083 15.667 38.25 19H48V36H27Z" fill="#c9a84c" opacity="0.4" />
                    </svg>
                </div>
            </div>
            {{-- Content --}}
            <div class="lg:col-span-7 bg-[#162030] p-10 lg:p-16 flex flex-col justify-center">
                <div class="flex gap-1 mb-8">
                    @for($i = 0; $i < 5; $i++)
                        <svg class="w-5 h-5 text-[#c9a84c] fill-current" viewBox="0 0 20 20">
                        <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                        </svg>
                        @endfor
                </div>
                <blockquote class="font-jakarta text-white/90 leading-relaxed mb-10"
                    style="font-size: clamp(1.25rem, 2.5vw, 1.75rem);">
                    "Ocean Tour & Travel completely changed how I experience travel. From the moment we landed in Bali, every detail was taken care of. Our guide spoke fluent English and made us feel like locals. The private car was immaculate. I've traveled across 40 countries and this was by far the most seamless, personal, and memorable experience I've ever had."
                </blockquote>
                <div class="flex items-center gap-5">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=80&h=80&fit=crop&q=85"
                        alt="James Mitchell"
                        class="w-14 h-14 object-cover rounded-full border-2 border-[#c9a84c]/30">
                    <div>
                        <p class="font-sans text-white font-semibold text-base">James Mitchell</p>
                        <p class="font-sans text-[#c9a84c] text-xs tracking-widest uppercase mt-0.5">United Kingdom · Bali Private Tour</p>
                    </div>
                    <div class="ml-auto hidden md:block">
                        <span class="font-sans text-[#8a9aaa] text-xs tracking-widest uppercase border border-[#ffffff]/10 px-4 py-2">Featured Review</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================ --}}
{{-- FILTER TABS --}}
{{-- ============================================================ --}}
<section class="bg-white py-16 px-8 lg:px-16 border-b border-[#1a2a3a]/8">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-wrap items-center justify-between gap-6">
            <div class="flex flex-wrap gap-2" id="filter-tabs">
                <button data-filter="all" class="filter-btn active font-sans text-xs tracking-widest uppercase px-6 py-3 border transition-all duration-300 border-[#c9a84c] bg-[#c9a84c] text-white">
                    Semua
                </button>
                <button data-filter="bali" class="filter-btn font-sans text-xs tracking-widest uppercase px-6 py-3 border transition-all duration-300 border-[#1a2a3a]/15 text-[#8a9aaa] hover:border-[#c9a84c] hover:text-[#c9a84c]">
                    Bali
                </button>
                <button data-filter="lombok" class="filter-btn font-sans text-xs tracking-widest uppercase px-6 py-3 border transition-all duration-300 border-[#1a2a3a]/15 text-[#8a9aaa] hover:border-[#c9a84c] hover:text-[#c9a84c]">
                    Lombok
                </button>
                <button data-filter="gili" class="filter-btn font-sans text-xs tracking-widest uppercase px-6 py-3 border transition-all duration-300 border-[#1a2a3a]/15 text-[#8a9aaa] hover:border-[#c9a84c] hover:text-[#c9a84c]">
                    Gili Islands
                </button>
                <button data-filter="transport" class="filter-btn font-sans text-xs tracking-widest uppercase px-6 py-3 border transition-all duration-300 border-[#1a2a3a]/15 text-[#8a9aaa] hover:border-[#c9a84c] hover:text-[#c9a84c]">
                    Transport
                </button>
            </div>
            <div class="flex items-center gap-3">
                <span class="font-sans text-[#8a9aaa] text-xs tracking-widest uppercase">Sort:</span>
                <select class="font-sans text-xs text-[#1a2a3a] border border-[#1a2a3a]/15 px-4 py-2.5 bg-white focus:outline-none focus:border-[#c9a84c] cursor-pointer">
                    <option>Terbaru</option>
                    <option>Rating Tertinggi</option>
                    <option>Terpopuler</option>
                </select>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================ --}}
{{-- TESTIMONIAL MASONRY GRID --}}
{{-- ============================================================ --}}
<section class="bg-white py-20 px-8 lg:px-16">
    <div class="max-w-7xl mx-auto">
        <div class="columns-1 md:columns-2 lg:columns-3 gap-0.5" id="testimonials-grid">

            {{-- Card 1 — Bali --}}
            <div class="tcard break-inside-avoid mb-0.5 relative overflow-hidden group" data-category="bali">
                <div class="relative overflow-hidden" style="height: 260px;">
                    <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=600&h=500&fit=crop&q=85&facepad=4"
                        alt="Sarah Johnson"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#1a2a3a]/70 to-transparent"></div>
                    <div class="absolute bottom-5 left-5 right-5 flex items-center gap-3">
                        <div>
                            <p class="font-sans text-white font-semibold text-sm">Sarah Johnson</p>
                            <p class="font-sans text-[#c9a84c] text-xs tracking-widest uppercase">United States</p>
                        </div>
                        <div class="ml-auto flex gap-0.5">
                            @for($i = 0; $i < 5; $i++)<svg class="w-3 h-3 text-[#c9a84c] fill-current" viewBox="0 0 20 20">
                                <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" /></svg>@endfor
                        </div>
                    </div>
                </div>
                <div class="bg-[#f5f7fa] p-8 border-b-2 border-[#c9a84c] group-hover:bg-white transition-colors duration-300">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="font-sans text-[#c9a84c] text-[10px] tracking-widest uppercase border border-[#c9a84c]/30 px-2.5 py-1">Bali Tour</span>
                    </div>
                    <p class="font-jakarta text-[#4a5a6a] text-lg italic leading-relaxed">
                        "Amazing experience! The guides were incredibly knowledgeable and passionate. Every temple we visited had a story behind it. Highly recommend for anyone wanting an authentic Bali adventure!"
                    </p>
                    <p class="font-sans text-[#8a9aaa] text-xs mt-5 tracking-widest uppercase">March 2025</p>
                </div>
            </div>

            {{-- Card 2 — Transport (with image) --}}
            <div class="tcard break-inside-avoid mb-0.5 relative overflow-hidden group" data-category="transport">
                <div class="relative overflow-hidden" style="height: 200px;">
                    <img src="https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?w=600&h=400&fit=crop&q=85"
                        alt="Hiace Vehicle"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#1a2a3a]/70 to-transparent"></div>
                </div>
                <div class="bg-[#1a2a3a] p-8 lg:p-10 relative overflow-hidden">
                    <div class="absolute top-0 right-0 opacity-5 pointer-events-none">
                        <svg width="200" height="200" viewBox="0 0 200 200">
                            <circle cx="200" cy="0" r="150" stroke="#c9a84c" stroke-width="1" fill="none" />
                        </svg>
                    </div>
                    <div class="flex gap-0.5 mb-6">
                        @for($i = 0; $i < 5; $i++)<svg class="w-4 h-4 text-[#c9a84c] fill-current" viewBox="0 0 20 20">
                            <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" /></svg>@endfor
                    </div>
                    <p class="font-jakarta text-white/85 text-xl italic leading-relaxed mb-8">
                        "We hired the Hiace for our group of 12 people. Absolutely spotless vehicle, on-time pickup, professional driver. The Lombok tour was perfectly organized — worth every penny!"
                    </p>
                    <div class="flex items-center gap-4">
                        <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=80&h=80&fit=crop&q=85"
                            alt="Tanaka Hiroshi"
                            class="w-12 h-12 object-cover rounded-full border-2 border-[#c9a84c]/30">
                        <div>
                            <p class="font-sans text-white font-semibold text-sm">Tanaka Hiroshi</p>
                            <p class="font-sans text-[#c9a84c] text-xs tracking-widest uppercase mt-0.5">Japan · Hiace Group Tour</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card 3 — Lombok --}}
            <div class="tcard break-inside-avoid mb-0.5 relative overflow-hidden group" data-category="lombok">
                <div class="relative overflow-hidden" style="height: 220px;">
                    <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=600&h=400&fit=crop&q=85&facepad=4"
                        alt="Emma Wilson"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#1a2a3a]/70 to-transparent"></div>
                    <div class="absolute bottom-5 left-5 right-5 flex items-center gap-3">
                        <div>
                            <p class="font-sans text-white font-semibold text-sm">Emma Wilson</p>
                            <p class="font-sans text-[#c9a84c] text-xs tracking-widest uppercase">Australia</p>
                        </div>
                        <div class="ml-auto flex gap-0.5">
                            @for($i = 0; $i < 5; $i++)<svg class="w-3 h-3 text-[#c9a84c] fill-current" viewBox="0 0 20 20">
                                <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" /></svg>@endfor
                        </div>
                    </div>
                </div>
                <div class="bg-[#f5f7fa] p-8 border-b-2 border-[#c9a84c] group-hover:bg-white transition-colors duration-300">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="font-sans text-[#c9a84c] text-[10px] tracking-widest uppercase border border-[#c9a84c]/30 px-2.5 py-1">Lombok Family Tour</span>
                    </div>
                    <p class="font-jakarta text-[#4a5a6a] text-lg italic leading-relaxed">
                        "Excellent service from start to finish. The family tour package was tailored perfectly — even our kids had a blast. Will absolutely book again next trip to Indonesia!"
                    </p>
                    <p class="font-sans text-[#8a9aaa] text-xs mt-5 tracking-widest uppercase">January 2025</p>
                </div>
            </div>

            {{-- Card 4 — Gili (with image) --}}
            <div class="tcard break-inside-avoid mb-0.5 relative overflow-hidden group" data-category="gili">
                <div class="relative overflow-hidden" style="height: 220px;">
                    <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=600&h=400&fit=crop&q=85"
                        alt="Gili Islands Beach"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#1a2a3a]/70 to-transparent"></div>
                </div>
                <div class="bg-[#f5f7fa] p-8 lg:p-10 border-l-4 border-[#c9a84c] group hover:bg-white transition-colors duration-300">
                    <div class="flex items-start justify-between mb-6">
                        <div class="flex gap-0.5">
                            @for($i = 0; $i < 5; $i++)<svg class="w-4 h-4 text-[#c9a84c] fill-current" viewBox="0 0 20 20">
                                <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" /></svg>@endfor
                        </div>
                        <span class="font-sans text-[#c9a84c] text-[10px] tracking-widest uppercase border border-[#c9a84c]/30 px-2.5 py-1">Gili Islands</span>
                    </div>
                    <p class="font-jakarta text-[#4a5a6a] text-xl italic leading-relaxed mb-8">
                        "The Gili Islands snorkeling trip was a dream. Crystal clear water, colorful reefs, and the boat crew was so helpful. The transfer from Bali was seamless. 10/10!"
                    </p>
                    <div class="flex items-center gap-4">
                        <img src="https://images.unsplash.com/photo-1527980965255-d3b416303d12?w=80&h=80&fit=crop&q=85"
                            alt="Lucas Fernandez"
                            class="w-12 h-12 object-cover rounded-full border-2 border-[#c9a84c]/30">
                        <div>
                            <p class="font-sans text-[#1a2a3a] font-semibold text-sm">Lucas Fernandez</p>
                            <p class="font-sans text-[#8a9aaa] text-xs tracking-widest uppercase mt-0.5">Spain · Feb 2025</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card 5 — Bali (tall) --}}
            <div class="tcard break-inside-avoid mb-0.5 relative overflow-hidden group" data-category="bali">
                <div class="relative overflow-hidden" style="height: 340px;">
                    <img src="https://images.unsplash.com/photo-1531746020798-e6953c6e8e04?w=600&h=700&fit=crop&q=85&facepad=3"
                        alt="Mia Chen"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#1a2a3a] via-[#1a2a3a]/30 to-transparent"></div>
                    <div class="absolute inset-0 p-8 flex flex-col justify-end">
                        <div class="flex gap-0.5 mb-4">
                            @for($i = 0; $i < 5; $i++)<svg class="w-3.5 h-3.5 text-[#c9a84c] fill-current" viewBox="0 0 20 20">
                                <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" /></svg>@endfor
                        </div>
                        <p class="font-jakarta text-white text-xl italic leading-relaxed mb-6">
                            "The sunrise at Mount Batur was indescribable. Ocean Tour arranged every detail — packed breakfast, torches, a guide who knew every step. Pure magic."
                        </p>
                        <div class="flex items-center gap-3">
                            <img src="https://images.unsplash.com/photo-1531123897727-8f129e1688ce?w=80&h=80&fit=crop&q=85"
                                alt="Mia Chen"
                                class="w-10 h-10 object-cover rounded-full border-2 border-[#c9a84c]/30">
                            <div>
                                <p class="font-sans text-white font-semibold text-sm">Mia Chen</p>
                                <p class="font-sans text-[#c9a84c] text-xs tracking-widest uppercase">Singapore · Bali Trekking</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card 6 — Transport (with image) --}}
            <div class="tcard break-inside-avoid mb-0.5 relative overflow-hidden group" data-category="transport">
                <div class="relative overflow-hidden" style="height: 200px;">
                    <img src="https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?w=600&h=400&fit=crop&q=85"
                        alt="Private Car"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#1a2a3a]/50 to-transparent"></div>
                </div>
                <div class="bg-[#f5f7fa] p-8 lg:p-10 group hover:bg-white transition-colors duration-300 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-[#c9a84c]/5"></div>
                    <div class="flex gap-0.5 mb-6">
                        @for($i = 0; $i < 5; $i++)<svg class="w-4 h-4 text-[#c9a84c] fill-current" viewBox="0 0 20 20">
                            <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" /></svg>@endfor
                    </div>
                    <span class="font-sans text-[#c9a84c] text-[10px] tracking-widest uppercase border border-[#c9a84c]/30 px-2.5 py-1 inline-block mb-4">Private Car</span>
                    <p class="font-jakarta text-[#4a5a6a] text-xl italic leading-relaxed mb-8">
                        "I hired a private driver for 5 days. He was patient, knowledgeable about hidden gems, and spoke excellent English. Best decision of my Bali trip!"
                    </p>
                    <div class="flex items-center gap-4">
                        <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=80&h=80&fit=crop&q=85"
                            alt="Oliver Grant"
                            class="w-12 h-12 object-cover rounded-full border-2 border-[#1a2a3a]/20">
                        <div>
                            <p class="font-sans text-[#1a2a3a] font-semibold text-sm">Oliver Grant</p>
                            <p class="font-sans text-[#8a9aaa] text-xs tracking-widest uppercase mt-0.5">Canada · Dec 2024</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card 7 — Lombok (with image) --}}
            <div class="tcard break-inside-avoid mb-0.5 relative overflow-hidden group" data-category="lombok">
                <div class="relative overflow-hidden" style="height: 200px;">
                    <img src="https://images.unsplash.com/photo-1533106418989-88406c7cc8ca?w=600&h=400&fit=crop&q=85"
                        alt="Mount Rinjani"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#1a2a3a]/70 to-transparent"></div>
                </div>
                <div class="bg-[#1a2a3a] p-8 lg:p-10">
                    <div class="flex gap-0.5 mb-6">
                        @for($i = 0; $i < 5; $i++)<svg class="w-4 h-4 text-[#c9a84c] fill-current" viewBox="0 0 20 20">
                            <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" /></svg>@endfor
                    </div>
                    <p class="font-jakarta text-white/85 text-xl italic leading-relaxed mb-8">
                        "Rinjani basecamp trekking was challenging but Ocean Tour made it safe and enjoyable. Professional guides, quality equipment, and genuinely caring staff. Unforgettable!"
                    </p>
                    <div class="flex items-center gap-4">
                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=80&h=80&fit=crop&q=85"
                            alt="Aisha Rahman"
                            class="w-12 h-12 object-cover rounded-full border-2 border-[#c9a84c]/30">
                        <div>
                            <p class="font-sans text-white font-semibold text-sm">Aisha Rahman</p>
                            <p class="font-sans text-[#c9a84c] text-xs tracking-widest uppercase mt-0.5">Malaysia · Rinjani Trek</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card 8 — Bali (photo) --}}
            <div class="tcard break-inside-avoid mb-0.5 relative overflow-hidden group" data-category="bali">
                <div class="relative overflow-hidden" style="height: 280px;">
                    <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?w=600&h=500&fit=crop&q=85&facepad=3"
                        alt="Nina Kovacs"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#1a2a3a]/70 to-transparent"></div>
                    <div class="absolute bottom-5 left-5 right-5 flex items-center gap-3">
                        <div>
                            <p class="font-sans text-white font-semibold text-sm">Nina Kovacs</p>
                            <p class="font-sans text-[#c9a84c] text-xs tracking-widest uppercase">Hungary</p>
                        </div>
                        <div class="ml-auto flex gap-0.5">
                            @for($i = 0; $i < 5; $i++)<svg class="w-3 h-3 text-[#c9a84c] fill-current" viewBox="0 0 20 20">
                                <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" /></svg>@endfor
                        </div>
                    </div>
                </div>
                <div class="bg-[#f5f7fa] p-7 border-b-2 border-[#c9a84c] group-hover:bg-white transition-colors duration-300">
                    <span class="font-sans text-[#c9a84c] text-[10px] tracking-widest uppercase border border-[#c9a84c]/30 px-2.5 py-1 inline-block mb-4">Bali Honeymoon</span>
                    <p class="font-jakarta text-[#4a5a6a] text-lg italic leading-relaxed">
                        "Our honeymoon was perfect. Private dinner arrangements, flower-decorated villa, surprise sunset boat trip — Ocean Tour thought of everything!"
                    </p>
                    <p class="font-sans text-[#8a9aaa] text-xs mt-4 tracking-widest uppercase">April 2025</p>
                </div>
            </div>

            {{-- Card 9 — Gili (with image) --}}
            <div class="tcard break-inside-avoid mb-0.5 relative overflow-hidden group" data-category="gili">
                <div class="relative overflow-hidden" style="height: 220px;">
                    <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=600&h=400&fit=crop&q=85"
                        alt="Gili Trawangan Sunset"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#1a2a3a]/70 to-transparent"></div>
                    <div class="absolute bottom-5 left-5 right-5 flex items-center gap-3">
                        <div>
                            <p class="font-sans text-white font-semibold text-sm">Pierre Dubois</p>
                            <p class="font-sans text-[#c9a84c] text-xs tracking-widest uppercase">France</p>
                        </div>
                        <div class="ml-auto flex gap-0.5">
                            @for($i = 0; $i < 5; $i++)<svg class="w-3 h-3 text-[#c9a84c] fill-current" viewBox="0 0 20 20">
                                <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" /></svg>@endfor
                        </div>
                    </div>
                </div>
                <div class="bg-[#f5f7fa] p-8 lg:p-10 border-l-4 border-[#1a2a3a] group hover:bg-white transition-colors duration-300">
                    <div class="flex gap-0.5 mb-6">
                        @for($i = 0; $i < 5; $i++)<svg class="w-4 h-4 text-[#c9a84c] fill-current" viewBox="0 0 20 20">
                            <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" /></svg>@endfor
                    </div>
                    <p class="font-jakarta text-[#4a5a6a] text-xl italic leading-relaxed mb-8">
                        "Gili Trawangan was everything I imagined and more. No motorized vehicles, incredible sunsets, and the island-hopping tour Ocean Tour organized was the highlight of our trip."
                    </p>
                    <div class="flex items-center gap-4">
                        <img src="https://images.unsplash.com/photo-1552058544-f2b08422138a?w=80&h=80&fit=crop&q=85"
                            alt="Pierre Dubois"
                            class="w-12 h-12 object-cover rounded-full border-2 border-[#1a2a3a]/20">
                        <div>
                            <p class="font-sans text-[#1a2a3a] font-semibold text-sm">Pierre Dubois</p>
                            <p class="font-sans text-[#8a9aaa] text-xs tracking-widest uppercase mt-0.5">France · Island Hopping</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Load More --}}
        <div class="text-center mt-16 reveal">
            <button id="load-more-btn"
                class="group inline-flex items-center gap-3 border border-[#c9a84c] text-[#c9a84c] hover:bg-[#c9a84c] hover:text-white font-sans text-xs tracking-widest uppercase px-10 py-4 transition-all duration-300">
                Muat Lebih Banyak
                <svg class="w-4 h-4 transition-transform group-hover:translate-y-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
        </div>
    </div>
</section>

{{-- ============================================================ --}}
{{-- RATING BREAKDOWN SECTION --}}
{{-- ============================================================ --}}
<section class="bg-[#f5f7fa] py-24 px-8 lg:px-16">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center reveal">
            {{-- Left --}}
            <div>
                <span class="font-sans text-[#c9a84c] text-xs tracking-[0.3em] uppercase">Rating Breakdown</span>
                <h2 class="font-jakarta text-[#1a2a3a] mt-4 mb-12 leading-tight" style="font-size: clamp(2rem, 4vw, 3.5rem);">
                    Apa Kata<br><em class="text-[#c9a84c]">Traveler Kami?</em>
                </h2>

                <div class="space-y-5">
                    <div class="flex items-center gap-5">
                        <span class="font-sans text-[#1a2a3a] text-sm w-16 tracking-widest uppercase">5 ★</span>
                        <div class="flex-1 bg-[#1a2a3a]/10 h-2 relative overflow-hidden">
                            <div class="rating-bar bg-[#c9a84c] h-full" style="width: 0%; transition: width 1.5s cubic-bezier(0.22,1,0.36,1)" data-width="87%"></div>
                        </div>
                        <span class="font-sans text-[#1a2a3a] text-sm w-10 text-right">87%</span>
                    </div>
                    <div class="flex items-center gap-5">
                        <span class="font-sans text-[#1a2a3a] text-sm w-16 tracking-widest uppercase">4 ★</span>
                        <div class="flex-1 bg-[#1a2a3a]/10 h-2 relative overflow-hidden">
                            <div class="rating-bar bg-[#c9a84c]/70 h-full" style="width: 0%; transition: width 1.5s cubic-bezier(0.22,1,0.36,1)" data-width="10%"></div>
                        </div>
                        <span class="font-sans text-[#1a2a3a] text-sm w-10 text-right">10%</span>
                    </div>
                    <div class="flex items-center gap-5">
                        <span class="font-sans text-[#1a2a3a] text-sm w-16 tracking-widest uppercase">3 ★</span>
                        <div class="flex-1 bg-[#1a2a3a]/10 h-2 relative overflow-hidden">
                            <div class="rating-bar bg-[#c9a84c]/40 h-full" style="width: 0%; transition: width 1.5s cubic-bezier(0.22,1,0.36,1)" data-width="2%"></div>
                        </div>
                        <span class="font-sans text-[#1a2a3a] text-sm w-10 text-right">2%</span>
                    </div>
                    <div class="flex items-center gap-5">
                        <span class="font-sans text-[#1a2a3a] text-sm w-16 tracking-widest uppercase">2 ★</span>
                        <div class="flex-1 bg-[#1a2a3a]/10 h-2 relative overflow-hidden">
                            <div class="rating-bar bg-[#1a2a3a]/20 h-full" style="width: 0%; transition: width 1.5s cubic-bezier(0.22,1,0.36,1)" data-width="1%"></div>
                        </div>
                        <span class="font-sans text-[#1a2a3a] text-sm w-10 text-right">1%</span>
                    </div>
                    <div class="flex items-center gap-5">
                        <span class="font-sans text-[#1a2a3a] text-sm w-16 tracking-widest uppercase">1 ★</span>
                        <div class="flex-1 bg-[#1a2a3a]/10 h-2 relative overflow-hidden">
                            <div class="rating-bar bg-[#1a2a3a]/10 h-full" style="width: 0%; transition: width 1.5s cubic-bezier(0.22,1,0.36,1)" data-width="0%"></div>
                        </div>
                        <span class="font-sans text-[#1a2a3a] text-sm w-10 text-right">0%</span>
                    </div>
                </div>
            </div>

            {{-- Right — Category scores --}}
            <div class="grid grid-cols-2 gap-0.5">
                <div class="bg-white p-8 text-center group hover:bg-[#c9a84c] transition-all duration-500 cursor-default">
                    <div class="font-jakarta text-[#c9a84c] group-hover:text-white font-bold mb-3 transition-colors duration-300" style="font-size: 3rem;">4.9</div>
                    <p class="font-sans text-[#8a9aaa] group-hover:text-white/70 text-xs tracking-widest uppercase transition-colors duration-300">Tour Quality</p>
                </div>
                <div class="bg-white p-8 text-center group hover:bg-[#c9a84c] transition-all duration-500 cursor-default">
                    <div class="font-jakarta text-[#c9a84c] group-hover:text-white font-bold mb-3 transition-colors duration-300" style="font-size: 3rem;">4.8</div>
                    <p class="font-sans text-[#8a9aaa] group-hover:text-white/70 text-xs tracking-widest uppercase transition-colors duration-300">Guide Service</p>
                </div>
                <div class="bg-white p-8 text-center group hover:bg-[#c9a84c] transition-all duration-500 cursor-default">
                    <div class="font-jakarta text-[#c9a84c] group-hover:text-white font-bold mb-3 transition-colors duration-300" style="font-size: 3rem;">5.0</div>
                    <p class="font-sans text-[#8a9aaa] group-hover:text-white/70 text-xs tracking-widest uppercase transition-colors duration-300">Vehicle Quality</p>
                </div>
                <div class="bg-white p-8 text-center group hover:bg-[#c9a84c] transition-all duration-500 cursor-default">
                    <div class="font-jakarta text-[#c9a84c] group-hover:text-white font-bold mb-3 transition-colors duration-300" style="font-size: 3rem;">4.9</div>
                    <p class="font-sans text-[#8a9aaa] group-hover:text-white/70 text-xs tracking-widest uppercase transition-colors duration-300">Value for Money</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================ --}}
{{-- HORIZONTAL SCROLL MARQUEE --}}
{{-- ============================================================ --}}
<section class="bg-[#c9a84c] py-7 overflow-hidden relative">
    <div class="marquee-track flex gap-12 whitespace-nowrap">
        @php
        $marqueeItems = [
        '⭐ Bali Paradise Tours',
        '⭐ Lombok Hidden Gems',
        '⭐ Gili Island Hopping',
        '⭐ Private Car Hire',
        '⭐ Group Tours',
        '⭐ Honeymoon Packages',
        '⭐ Sunrise Trekking',
        '⭐ Snorkeling Adventures',
        ];
        @endphp
        @foreach(array_merge($marqueeItems, $marqueeItems, $marqueeItems) as $item)
        <span class="font-sans text-white/90 text-xs tracking-[0.2em] uppercase font-medium shrink-0">{{ $item }}</span>
        @endforeach
    </div>
</section>

{{-- ============================================================ --}}
{{-- WRITE REVIEW CTA --}}
{{-- ============================================================ --}}
<section class="bg-white py-24 px-8 lg:px-16 overflow-hidden relative">
    <div class="absolute top-0 left-0 w-px h-full bg-[#c9a84c]/10"></div>
    <div class="absolute top-0 right-0 w-px h-full bg-[#c9a84c]/10"></div>

    <div class="max-w-3xl mx-auto text-center reveal">
        <span class="font-sans text-[#c9a84c] text-xs tracking-[0.3em] uppercase">Bagikan Pengalaman</span>
        <h2 class="font-jakarta text-[#1a2a3a] mt-5 mb-6 leading-tight" style="font-size: clamp(2rem, 5vw, 4rem);">
            Sudah Berpetualang<br>Bersama Kami?
        </h2>
        <p class="font-sans text-[#8a9aaa] text-sm leading-relaxed mb-10 max-w-lg mx-auto">
            Cerita Anda menginspirasi traveler lainnya. Bagikan pengalaman bersama Ocean Tour & Travel dan bantu kami terus berkembang.
        </p>
        <a href="https://wa.me/6281234567890"
            class="group inline-flex items-center gap-3 bg-[#c9a84c] hover:bg-[#b8943d] text-white font-sans text-xs tracking-widest uppercase px-10 py-4 transition-all duration-300">
            Tulis Review Sekarang
            <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
            </svg>
        </a>
    </div>
</section>

{{-- ============================================================ --}}
{{-- STYLES --}}
{{-- ============================================================ --}}
<style>
    /* Page hero animation */
    .t-hero-anim {
        opacity: 0;
        transform: translateY(28px);
        animation: tHeroFadeUp 0.9s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    @keyframes tHeroFadeUp {
        to {
            opacity: 1;
            transform: translateY(0);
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

    /* Filter transition for testimonial cards */
    .tcard {
        transition: opacity 0.4s ease, transform 0.4s ease;
    }

    .tcard.hidden-card {
        display: none;
    }

    /* Marquee */
    .marquee-track {
        animation: marquee 30s linear infinite;
        width: max-content;
    }

    @keyframes marquee {
        0% {
            transform: translateX(0);
        }

        100% {
            transform: translateX(-33.33%);
        }
    }

    .marquee-track:hover {
        animation-play-state: paused;
    }

    /* Active filter button */
    .filter-btn.active {
        border-color: #c9a84c !important;
        background-color: #c9a84c !important;
        color: white !important;
    }
</style>

<script>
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

    // Rating bar animation on scroll
    const ratingBars = document.querySelectorAll('.rating-bar');
    const barObs = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                const targetWidth = e.target.getAttribute('data-width');
                setTimeout(() => {
                    e.target.style.width = targetWidth;
                }, 200);
                barObs.unobserve(e.target);
            }
        });
    }, {
        threshold: 0.3
    });
    ratingBars.forEach(bar => barObs.observe(bar));

    // Filter tabs
    const filterBtns = document.querySelectorAll('.filter-btn');
    const cards = document.querySelectorAll('.tcard');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            // Update active state
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const filter = btn.getAttribute('data-filter');
            cards.forEach(card => {
                const cat = card.getAttribute('data-category');
                if (filter === 'all' || cat === filter) {
                    card.classList.remove('hidden-card');
                } else {
                    card.classList.add('hidden-card');
                }
            });
        });
    });

    // Load more (demo)
    document.getElementById('load-more-btn').addEventListener('click', function() {
        this.textContent = 'Semua Review Telah Dimuat';
        this.disabled = true;
        this.classList.replace('border-[#c9a84c]', 'border-[#8a9aaa]');
        this.style.opacity = '0.5';
        this.style.cursor = 'default';
    });
</script>

@endsection