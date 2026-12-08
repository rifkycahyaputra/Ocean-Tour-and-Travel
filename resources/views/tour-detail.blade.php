@extends('main')

@section('content')

{{-- ============================================================ --}}
{{-- HERO — Full Immersive with Gallery Peek --}}
{{-- ============================================================ --}}
<section id="detail-hero" class="relative h-[90vh] min-h-[600px] overflow-hidden">

    {{-- Main Hero Image --}}
    <div class="absolute inset-0 z-0" id="hero-bg">
        @if($tour->safe_image_url)
        <img
            src="{{ $tour->safe_image_url }}"
            alt="{{ $tour->localized_name }}"
            class="w-full h-full object-cover scale-[1.04] hero-zoom-img">
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-[#0a1520] via-[#0a1520]/40 to-transparent"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-[#0a1520]/60 via-transparent to-transparent"></div>
    </div>

    {{-- Floating Thumbnail Strip --}}
    <div class="absolute right-8 top-1/2 -translate-y-1/2 z-30 flex flex-col gap-2.5 hidden lg:flex" id="gallery-strip">
        @foreach($galleries->take(4) as $i => $g)
        <div class="gallery-thumb relative overflow-hidden cursor-pointer border-2 transition-all duration-300"
            style="width:72px;height:52px;border-color:{{ $loop->first ? '#c9a84c' : 'rgba(255,255,255,0.15)' }}"
            data-src="{{ $g->safe_image_url }}"
            data-index="{{ $loop->index }}">
            <img src="{{ $g->safe_image_url }}" alt="" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-[#0a1520]/40 hover:bg-transparent transition-all duration-300"></div>
        </div>
        @endforeach
        @if($galleries->count() > 4)
        <a href="#gallery-section"
            class="bg-[#c9a84c]/20 border border-[#c9a84c]/40 text-[#c9a84c] font-sans text-[9px] tracking-widest uppercase flex items-center justify-center transition-all duration-300 hover:bg-[#c9a84c] hover:text-white"
            style="width:72px;height:52px;">
            +{{ $galleries->count() - 4 }}<br>{{ __('tour_detail.photos') }}
        </a>
        @endif
    </div>

    {{-- Breadcrumb --}}
    <div class="absolute top-10 left-8 lg:left-16 z-20 flex items-center gap-3 detail-anim" style="animation-delay:0.1s">
        <a href="{{ route('home') }}" class="font-sans text-white/50 text-xs tracking-[0.2em] uppercase hover:text-[#c9a84c] transition-colors">{{ __('tour_detail.home') }}</a>
        <span class="text-[#c9a84c]">/</span>
        <a href="{{ route('tours.index') }}" class="font-sans text-white/50 text-xs tracking-[0.2em] uppercase hover:text-[#c9a84c] transition-colors">{{ __('tour_detail.tour_packages') }}</a>
        <span class="text-[#c9a84c]">/</span>
        <span class="font-sans text-white/80 text-xs tracking-[0.2em] uppercase">{{ $tour->localized_name }}</span>
    </div>

    {{-- Hero Content --}}
    <div class="absolute bottom-0 left-0 right-0 z-20 px-8 lg:px-16 pb-16">
        <div class="max-w-3xl">

            {{-- Destination + Duration Badges --}}
            <div class="flex items-center gap-3 mb-5 detail-anim" style="animation-delay:0.2s">
                <span class="bg-[#c9a84c] text-white font-sans text-[10px] tracking-widest uppercase px-4 py-1.5">
                    {{ ucfirst($tour->destination) }}
                </span>
                @if($tour->localized_badge)
                <span class="bg-white/10 backdrop-blur-sm border border-white/20 text-white font-sans text-[10px] tracking-widest uppercase px-4 py-1.5">
                    {{ $tour->localized_badge }}
                </span>
                @endif
                <div class="flex items-center gap-1.5 text-white/60 font-sans text-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    {{ $tour->localized_duration }}
                </div>
            </div>

            {{-- Title --}}
            <h1 class="font-jakarta text-white leading-none mb-5 detail-anim" style="animation-delay:0.3s; font-size:clamp(2.4rem,5.5vw,4.5rem);">
                {{ $tour->localized_name }}
            </h1>

            {{-- Rating Row --}}
            <div class="flex items-center gap-6 detail-anim" style="animation-delay:0.45s">
                <div class="flex items-center gap-2">
                    <div class="flex gap-0.5">
                        @for($i = 1; $i <= 5; $i++)
                            <svg class="w-4 h-4 {{ $i <= round($tour->reviews_avg_rating ?? $tour->rating) ? 'text-[#c9a84c]' : 'text-white/20' }} fill-current" viewBox="0 0 20 20">
                            <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                            </svg>
                            @endfor
                    </div>
                    <span class="font-sans text-white/70 text-sm">
                        {{ number_format($tour->reviews_avg_rating ?? $tour->rating, 1) }}
                        <span class="text-white/40">({{ $tour->reviews_count }} {{ __('tour_detail.reviews') }})</span>
                    </span>
                </div>
                <div class="flex items-center gap-1.5 text-white/50 font-sans text-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    {{ __('tour_detail.max_pax', ['count' => $tour->max_pax]) }}
                </div>
            </div>

        </div>
    </div>

    {{-- Scroll cue --}}
    <div class="absolute bottom-6 right-8 lg:right-16 z-20 flex flex-col items-center gap-2 detail-anim" style="animation-delay:0.6s">
        <div class="scroll-line"></div>
        <span class="font-sans text-white/30 text-[9px] tracking-[0.3em] uppercase">{{ __('tour_detail.scroll') }}</span>
    </div>

</section>


{{-- ============================================================ --}}
{{-- STICKY BOOKING BAR (Desktop) --}}
{{-- ============================================================ --}}
<div id="sticky-bar"
    class="fixed top-0 left-0 right-0 z-50 bg-[#0a1520]/95 backdrop-blur-md border-b border-white/5 translate-y-[-100%] transition-transform duration-500 hidden lg:block">
    <div class="max-w-7xl mx-auto px-8 py-4 flex items-center justify-between">
        <div>
            <p class="font-sans text-white/40 text-[10px] tracking-widest uppercase mb-0.5">{{ __('tour_detail.tour_package') }}</p>
            <h2 class="font-jakarta text-white text-lg font-bold">{{ $tour->localized_name }}</h2>
        </div>
        <div class="flex items-center gap-8">
            <div class="flex items-center gap-1.5">
                <div class="flex gap-0.5">
                    @for($i = 1; $i <= 5; $i++)
                            <svg class="w-3 h-3 {{ $i <= round($tour->reviews_avg_rating ?? $tour->rating) ? 'text-[#c9a84c]' : 'text-white/20' }} fill-current" viewBox="0 0 20 20">
                        <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                        </svg>
                        @endfor
                </div>
                <span class="font-sans text-white/50 text-xs">{{ number_format($tour->reviews_avg_rating ?? $tour->rating, 1) }}</span>
            </div>
            <div>
                <div class="font-sans text-white/40 text-[10px] tracking-widest uppercase">{{ __('tour_detail.from') }}</div>
                <div class="font-jakarta text-[#c9a84c] text-xl font-bold">{{ $tour->active_price?->formatted_amount ?? __('tour.price_on_request') }}</div>
            </div>
            <a href="#booking-section"
                class="bg-[#c9a84c] hover:bg-[#b8943f] text-white font-sans text-xs tracking-widest uppercase px-8 py-3.5 transition-all duration-300">
                {{ __('tour_detail.book_this_tour') }}
            </a>
        </div>
    </div>
</div>


{{-- ============================================================ --}}
{{-- MAIN CONTENT LAYOUT --}}
{{-- ============================================================ --}}
<div class="bg-[#f5f7fa]">
    <div class="max-w-7xl mx-auto px-8 lg:px-16 py-20">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">


            {{-- ========================================================== --}}
            {{-- LEFT COLUMN — Main Content --}}
            {{-- ========================================================== --}}
            <div class="lg:col-span-2 space-y-16">

                {{-- OVERVIEW --}}
                <div class="reveal-up">
                    <div class="flex items-center gap-4 mb-7">
                        <div class="h-px flex-1 bg-[#1a2a3a]/8"></div>
                        <span class="font-sans text-[#c9a84c] text-[10px] tracking-[0.3em] uppercase">{{ __('tour_detail.overview') }}</span>
                        <div class="h-px flex-1 bg-[#1a2a3a]/8"></div>
                    </div>
                    <h2 class="font-jakarta text-[#1a2a3a] text-3xl font-bold mb-5 leading-snug">
                        {{ __('tour_detail.about_this_tour') }}
                    </h2>
                    <div class="font-sans text-[#4a5a6a] text-[15px] leading-relaxed space-y-4">
                        <p>{{ $tour->localized_description }}</p>
                    </div>

                    {{-- Key Facts Bar --}}
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-0.5 mt-10">
                        <div class="bg-white px-6 py-5 border border-[#1a2a3a]/5">
                            <svg class="w-5 h-5 text-[#c9a84c] mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div class="font-jakarta text-[#1a2a3a] text-sm font-bold">{{ $tour->localized_duration }}</div>
                            <div class="font-sans text-[#8a9aaa] text-[10px] tracking-widest uppercase mt-0.5">{{ __('tour_detail.duration') }}</div>
                        </div>
                        <div class="bg-white px-6 py-5 border border-[#1a2a3a]/5">
                            <svg class="w-5 h-5 text-[#c9a84c] mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <div class="font-jakarta text-[#1a2a3a] text-sm font-bold">{{ __('tour_detail.max_pax', ['count' => $tour->max_pax]) }}</div>
                            <div class="font-sans text-[#8a9aaa] text-[10px] tracking-widest uppercase mt-0.5">{{ __('tour_detail.group_size') }}</div>
                        </div>
                        <div class="bg-white px-6 py-5 border border-[#1a2a3a]/5">
                            <svg class="w-5 h-5 text-[#c9a84c] mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <div class="font-jakarta text-[#1a2a3a] text-sm font-bold">{{ ucfirst($tour->destination) }}</div>
                            <div class="font-sans text-[#8a9aaa] text-[10px] tracking-widest uppercase mt-0.5">{{ __('tour_detail.destination') }}</div>
                        </div>
                        <div class="bg-white px-6 py-5 border border-[#1a2a3a]/5">
                            <svg class="w-5 h-5 text-[#c9a84c] mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                            </svg>
                            <div class="font-jakarta text-[#1a2a3a] text-sm font-bold">{{ $tour->language ?? __('tour_detail.language_value') }}</div>
                            <div class="font-sans text-[#8a9aaa] text-[10px] tracking-widest uppercase mt-0.5">{{ __('tour_detail.language') }}</div>
                        </div>
                    </div>
                </div>

                {{-- INCLUDES / EXCLUDES --}}
                <div class="reveal-up">
                    <div class="flex items-center gap-4 mb-7">
                        <div class="h-px flex-1 bg-[#1a2a3a]/8"></div>
                        <span class="font-sans text-[#c9a84c] text-[10px] tracking-[0.3em] uppercase">{{ __('tour_detail.whats_included') }}</span>
                        <div class="h-px flex-1 bg-[#1a2a3a]/8"></div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-0.5">
                        {{-- Includes --}}
                        <div class="bg-white p-8 border border-[#1a2a3a]/5">
                            <h3 class="font-jakarta text-[#1a2a3a] text-base font-bold mb-6 flex items-center gap-2">
                                <span class="w-5 h-5 rounded-full bg-[#c9a84c]/10 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-3 h-3 text-[#c9a84c]" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                </span>
                                {{ __('tour_detail.whats_included') }}
                            </h3>
                            <ul class="space-y-3">
                                @foreach(explode(',', $tour->localized_includes) as $inc)
                                <li class="flex items-start gap-3 font-sans text-[#4a5a6a] text-sm">
                                    <svg class="w-4 h-4 text-[#c9a84c] mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                    {{ trim($inc) }}
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        {{-- Excludes --}}
                        @if($tour->localized_excludes)
                        <div class="bg-white p-8 border border-[#1a2a3a]/5">
                            <h3 class="font-jakarta text-[#1a2a3a] text-base font-bold mb-6 flex items-center gap-2">
                                <span class="w-5 h-5 rounded-full bg-red-50 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-3 h-3 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </span>
                                {{ __('tour_detail.whats_excluded') }}
                            </h3>
                            <ul class="space-y-3">
                                @foreach(explode(',', $tour->localized_excludes) as $exc)
                                <li class="flex items-start gap-3 font-sans text-[#8a9aaa] text-sm">
                                    <svg class="w-4 h-4 text-red-300 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                    {{ trim($exc) }}
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- ITINERARY --}}
                @if($itineraries->count())
                <div class="reveal-up">
                    <div class="flex items-center gap-4 mb-7">
                        <div class="h-px flex-1 bg-[#1a2a3a]/8"></div>
                        <span class="font-sans text-[#c9a84c] text-[10px] tracking-[0.3em] uppercase">{{ __('tour_detail.day_by_day') }}</span>
                        <div class="h-px flex-1 bg-[#1a2a3a]/8"></div>
                    </div>
                    <h2 class="font-jakarta text-[#1a2a3a] text-3xl font-bold mb-8">{{ __('tour_detail.itinerary') }}</h2>
                    <div class="space-y-0.5">
                        @foreach($itineraries as $day)
                        <div class="itinerary-item bg-white border border-[#1a2a3a]/5 overflow-hidden">
                            <button class="itinerary-toggle w-full flex items-center justify-between px-8 py-6 text-left group" onclick="toggleItinerary(this)">
                                <div class="flex items-center gap-5">
                                    <div class="w-12 h-12 bg-[#1a2a3a] flex items-center justify-center flex-shrink-0 transition-all duration-300 group-hover:bg-[#c9a84c]">
                                        <span class="font-jakarta text-white text-sm font-bold">{{ str_pad($day->day_number, 2, '0', STR_PAD_LEFT) }}</span>
                                    </div>
                                    <div>
                                        <div class="font-sans text-[#8a9aaa] text-[10px] tracking-widest uppercase mb-0.5">{{ __('tour_detail.day', ['count' => $day->day_number]) }}</div>
                                        <h4 class="font-jakarta text-[#1a2a3a] text-lg font-bold group-hover:text-[#c9a84c] transition-colors duration-300">{{ $day->localized_title }}</h4>
                                    </div>
                                </div>
                                <svg class="itinerary-chevron w-5 h-5 text-[#c9a84c] flex-shrink-0 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div class="itinerary-body hidden">
                                <div class="px-8 pb-7 pl-[6.25rem]">
                                    @if($day->safe_image_url)
                                    <div class="mb-5 overflow-hidden" style="height:200px;">
                                        <img src="{{ $day->safe_image_url }}" alt="{{ $day->localized_title }}" class="w-full h-full object-cover">
                                    </div>
                                    @endif
                                    <p class="font-sans text-[#4a5a6a] text-sm leading-relaxed mb-5">{{ $day->localized_description }}</p>
                                    @if($day->activities)
                                    <div class="flex flex-wrap gap-2">
                                        @foreach(explode(',', $day->activities) as $act)
                                        <span class="font-sans text-[#4a5a6a] text-[10px] tracking-widest uppercase bg-[#f5f7fa] px-3 py-1.5 border border-[#1a2a3a]/5">{{ trim($act) }}</span>
                                        @endforeach
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- GALLERY --}}
                @if($galleries->count())
                <div id="gallery-section" class="reveal-up">
                    <div class="flex items-center gap-4 mb-7">
                        <div class="h-px flex-1 bg-[#1a2a3a]/8"></div>
                        <span class="font-sans text-[#c9a84c] text-[10px] tracking-[0.3em] uppercase">{{ __('tour_detail.gallery') }}</span>
                        <div class="h-px flex-1 bg-[#1a2a3a]/8"></div>
                    </div>
                    <h2 class="font-jakarta text-[#1a2a3a] text-3xl font-bold mb-8">{{ __('tour_detail.destination_photos') }}</h2>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-0.5">
                        @foreach($galleries as $g)
                        <button type="button" class="gallery-grid-item relative overflow-hidden group cursor-pointer w-full border-0 bg-transparent p-0 text-left" style="height:200px;"
                            data-gallery-open data-src="{{ $g->safe_image_url }}" data-caption="{{ $g->localized_caption }}" data-index="{{ $loop->index }}">
                            <img src="{{ $g->safe_image_url }}" alt="{{ $tour->localized_name }}"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            <div class="absolute inset-0 bg-[#1a2a3a]/0 group-hover:bg-[#1a2a3a]/40 transition-all duration-500 flex items-center justify-center">
                                <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition-all duration-300 scale-75 group-hover:scale-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" />
                                </svg>
                            </div>
                        </button>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- REVIEWS --}}
                <div class="mb-4 flex justify-end">
                    <a href="{{ route('tours.reviews', ['locale' => request()->route('locale'), 'slug' => $tour->slug]) }}" class="inline-flex items-center gap-2 border-b border-[#c9a84c] pb-1 font-sans text-xs font-semibold tracking-wide text-[#755d27] hover:text-[#1a2a3a]">{{ app()->getLocale() === 'en' ? 'Browse all reviews and media' : 'Lihat semua ulasan dan media' }} <span aria-hidden="true">→</span></a>
                </div>
                @if($reviews->count())
                <div class="reveal-up">
                    <div class="flex items-center gap-4 mb-7">
                        <div class="h-px flex-1 bg-[#1a2a3a]/8"></div>
                        <span class="font-sans text-[#c9a84c] text-[10px] tracking-[0.3em] uppercase">{{ __('tour_detail.testimonials') }}</span>
                        <div class="h-px flex-1 bg-[#1a2a3a]/8"></div>
                    </div>

                    {{-- Review Summary --}}
                    <div class="bg-[#1a2a3a] p-8 mb-0.5 flex flex-col md:flex-row items-center gap-8">
                        <div class="text-center flex-shrink-0">
                            <div class="font-jakarta text-[#c9a84c] font-bold leading-none mb-2" style="font-size:5rem;">
                                {{ number_format($tour->reviews_avg_rating ?? $tour->rating, 1) }}
                            </div>
                            <div class="flex justify-center gap-0.5 mb-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-5 h-5 {{ $i <= round($tour->reviews_avg_rating ?? $tour->rating) ? 'text-[#c9a84c]' : 'text-white/15' }} fill-current" viewBox="0 0 20 20">
                                    <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                    </svg>
                                    @endfor
                            </div>
                            <div class="font-sans text-white/40 text-xs tracking-widest uppercase">{{ $tour->reviews_count }} {{ __('tour_detail.reviews') }}</div>
                        </div>
                        <div class="flex-1 space-y-2.5 w-full">
                            @foreach([5, 4, 3, 2, 1] as $bar)
                            @php($count = $reviews->where('rating', $bar)->count())
                            @php($pct = $reviews->count() ? round($count / $reviews->count() * 100) : 0)
                            <div class="flex items-center gap-3">
                                <span class="font-sans text-white/50 text-xs w-3">{{ $bar }}</span>
                                <div class="flex-1 bg-white/5 h-1.5">
                                    <div class="h-full bg-[#c9a84c] transition-all duration-1000" style="width:{{ $pct }}%"></div>
                                </div>
                                <span class="font-sans text-white/30 text-xs w-6">{{ $pct }}%</span>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Review Cards --}}
                    <div class="space-y-0.5">
                        @foreach($reviews as $review)
                        <div class="bg-white p-7 border border-[#1a2a3a]/5">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-11 h-11 bg-[#1a2a3a] flex items-center justify-center flex-shrink-0">
                                        <span class="font-jakarta text-white text-sm font-bold">
                                            {{ strtoupper(substr($review->customer->name ?? 'U', 0, 1)) }}
                                        </span>
                                    </div>
                                    <div>
                                        <div class="font-jakarta text-[#1a2a3a] text-sm font-bold">{{ $review->customer->name ?? __('tour_detail.anonymous') }}</div>
                                        <div class="font-sans text-[#8a9aaa] text-xs mt-0.5">{{ $review->created_at->format('d M Y') }}</div>
                                    </div>
                                </div>
                                <div class="flex gap-0.5">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-3.5 h-3.5 {{ $i <= $review->rating ? 'text-[#c9a84c]' : 'text-[#ddd]' }} fill-current" viewBox="0 0 20 20">
                                        <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                        </svg>
                                        @endfor
                                </div>
                            </div>
                            <p class="font-sans text-[#4a5a6a] text-sm leading-relaxed">{{ $review->comment }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

            </div>


            {{-- ========================================================== --}}
            {{-- RIGHT COLUMN — Sticky Booking Card --}}
            {{-- ========================================================== --}}
            <div class="lg:col-span-1">
                <div class="sticky top-28 space-y-0.5" id="booking-section">

                    {{-- Price Card --}}
                    <div class="bg-[#1a2a3a] p-8">
                        @if($tour->active_price?->has_discount)
                        <div class="flex items-center gap-2 mb-2">
                            <span class="font-sans text-white/30 text-sm line-through">{{ $tour->active_price->formatted_original_amount }}</span>
                            <span class="bg-[#c9a84c] text-white font-sans text-[9px] tracking-widest uppercase px-2 py-1">
                                {{ __('tour_detail.save') }} {{ round((1 - $tour->active_price->active_amount/$tour->active_price->active_original_amount)*100) }}%
                            </span>
                        </div>
                        @endif
                        <div class="font-sans text-white/40 text-[10px] tracking-widest uppercase mb-1">{{ __('tour_detail.from') }}</div>
                        <div class="font-jakarta text-[#c9a84c] font-bold leading-none mb-1" style="font-size:2.8rem;">
                            {{ $tour->active_price?->formatted_amount ?? __('tour.price_on_request') }}
                        </div>
                        @if($tour->active_price)<div class="font-sans text-white/30 text-xs">/ {{ __('tour_detail.per_person') }}</div>@endif
                    </div>

                    {{-- Booking Form --}}
                    <div class="bg-white p-8 border border-[#1a2a3a]/5">
                        <h3 class="font-jakarta text-[#1a2a3a] text-lg font-bold mb-6">{{ __('tour_detail.book_now') }}</h3>

                        <form method="POST" action="{{ route('tours.booking.whatsapp', ['tourId' => $tour->id]) }}" id="tour-booking-form">
                            @csrf
                        <div class="space-y-4">
                            <div>
                                <label class="font-sans text-[#8a9aaa] text-[10px] tracking-widest uppercase block mb-2">{{ __('tour_detail.full_name') }}</label>
                                <input type="text" placeholder="{{ __('tour_detail.enter_your_name') }}"
                                    class="w-full bg-[#f5f7fa] border border-[#1a2a3a]/8 text-[#1a2a3a] font-sans text-sm px-5 py-3.5 focus:outline-none focus:border-[#c9a84c] placeholder:text-[#8a9aaa] transition-colors duration-300">
                            </div>
                            <div>
                                <label class="font-sans text-[#8a9aaa] text-[10px] tracking-widest uppercase block mb-2">{{ __('tour_detail.whatsapp_number') }}</label>
                                <input type="tel" placeholder="+62 ..."
                                    class="w-full bg-[#f5f7fa] border border-[#1a2a3a]/8 text-[#1a2a3a] font-sans text-sm px-5 py-3.5 focus:outline-none focus:border-[#c9a84c] placeholder:text-[#8a9aaa] transition-colors duration-300">
                            </div>
                            <div>
                                <label class="font-sans text-[#8a9aaa] text-[10px] tracking-widest uppercase block mb-2">{{ __('tour_detail.tour_date') }}</label>
                                <input type="date"
                                    class="w-full bg-[#f5f7fa] border border-[#1a2a3a]/8 text-[#4a5a6a] font-sans text-sm px-5 py-3.5 focus:outline-none focus:border-[#c9a84c] transition-colors duration-300">
                            </div>
                            <div>
                                <label class="font-sans text-[#8a9aaa] text-[10px] tracking-widest uppercase block mb-2">{{ __('tour_detail.number_of_participants') }}</label>
                                <div class="flex items-center gap-0.5">
                                    <button type="button" @disabled(!$tour->active_price) class="pax-btn bg-[#f5f7fa] border border-[#1a2a3a]/8 text-[#1a2a3a] w-12 h-12 flex items-center justify-center text-lg hover:bg-[#1a2a3a] hover:text-white transition-all duration-300" onclick="changePax(-1)">−</button>
                                    <input type="number" id="pax-input" name="participants" value="2" min="1" max="{{ $tour->max_pax }}" @disabled(!$tour->active_price)
                                        class="flex-1 bg-[#f5f7fa] border border-[#1a2a3a]/8 text-[#1a2a3a] font-jakarta font-bold text-center text-base h-12 focus:outline-none focus:border-[#c9a84c] transition-colors duration-300">
                                    <button type="button" @disabled(!$tour->active_price) class="pax-btn bg-[#f5f7fa] border border-[#1a2a3a]/8 text-[#1a2a3a] w-12 h-12 flex items-center justify-center text-lg hover:bg-[#c9a84c] hover:text-white hover:border-[#c9a84c] transition-all duration-300" onclick="changePax(1)">+</button>
                                </div>
                                @error('participants')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Price Summary --}}
                        <div class="border-t border-[#1a2a3a]/8 mt-6 pt-5 mb-6" id="price-summary">
                            @if($tour->active_price)
                            <div class="flex justify-between font-sans text-sm mb-2">
                                <span class="text-[#8a9aaa]">{{ $tour->active_price->formatted_amount }} × <span id="summary-pax">2</span> {{ __('tour_detail.pax') }}</span>
                                <span class="text-[#1a2a3a] font-semibold" id="summary-total">{{ $tour->active_price->formatAmountForLocale((float) $tour->active_price->active_amount * 2, app()->getLocale()) }}</span>
                            </div>
                            <div class="flex justify-between font-jakarta text-base mt-3">
                                <span class="text-[#1a2a3a] font-bold">{{ __('tour_detail.total') }}</span>
                                <span class="text-[#c9a84c] font-bold" id="grand-total">{{ $tour->active_price->formatAmountForLocale((float) $tour->active_price->active_amount * 2, app()->getLocale()) }}</span>
                            </div>
                            @else
                                <p class="text-amber-700 text-sm">{{ __('tour.price_on_request') }}</p>
                            @endif
                            @error('booking')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" id="whatsapp-booking-submit" @disabled(!$tour->active_price)
                            class="group w-full inline-flex items-center justify-center gap-3 bg-[#c9a84c] hover:bg-[#b8943f] text-white font-sans text-xs tracking-widest uppercase px-8 py-4 transition-all duration-300">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                            </svg>
                            {{ __('tour_detail.book_via_whatsapp') }}
                            <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </button>
                        </form>
                        <button class="mt-0.5 w-full inline-flex items-center justify-center gap-2 border-2 border-[#1a2a3a] text-[#1a2a3a] hover:bg-[#1a2a3a] hover:text-white font-sans text-xs tracking-widest uppercase px-8 py-4 transition-all duration-300">
                            {{ __('tour_detail.request_custom_tour') }}
                        </button>
                    </div>

                    {{-- Trust Badges --}}
                    <div class="bg-white p-6 border border-[#1a2a3a]/5">
                        <div class="space-y-3.5">
                            <div class="flex items-center gap-3">
                                <svg class="w-4 h-4 text-[#c9a84c] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                                <span class="font-sans text-[#4a5a6a] text-xs">{{ __('tour_detail.secure_payment') }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg class="w-4 h-4 text-[#c9a84c] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                                <span class="font-sans text-[#4a5a6a] text-xs">{{ __('tour_detail.free_reschedule') }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg class="w-4 h-4 text-[#c9a84c] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                                <span class="font-sans text-[#4a5a6a] text-xs">{{ __('tour_detail.whatsapp_support') }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg class="w-4 h-4 text-[#c9a84c] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                                </svg>
                                <span class="font-sans text-[#4a5a6a] text-xs">{{ __('tour_detail.professional_guide') }}</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

@if($related_tours->count())
<section class="bg-white py-24 px-8 lg:px-16">
    <div class="max-w-7xl mx-auto">
        <div class="flex items-center gap-4 mb-4 reveal-up">
            <div class="h-px w-12 bg-[#c9a84c]"></div>
            <span class="font-sans text-[#c9a84c] text-[10px] tracking-[0.3em] uppercase">{{ __('tour_detail.you_may_also_like') }}</span>
        </div>
        <div class="flex items-end justify-between mb-12 reveal-up">
            <h2 class="font-jakarta text-[#1a2a3a] text-3xl lg:text-4xl font-bold">{{ __('tour_detail.similar_tours') }}</h2>
                        <a href="{{ route('tours.index', ['filter' => $tour->destination]) }}"
                class="group hidden md:inline-flex items-center gap-2 font-sans text-[#8a9aaa] text-xs tracking-widest uppercase hover:text-[#c9a84c] transition-colors duration-300">
                {{ __('tour_detail.see_all') }}
                <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-0.5 reveal-up">
            @foreach($related_tours as $related)
            <div class="tour-card group bg-white overflow-hidden cursor-pointer">
                <div class="relative overflow-hidden" style="height:260px;">
                    <img src="{{ $related->galleries->first()?->safe_image_url ?? $related->safe_image_url ?? 'https://images.unsplash.com/photo-1604999333679-b86d54738315?w=800&h=500&fit=crop' }}"
                        alt="{{ $related->localized_name }}"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#1a2a3a]/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="absolute top-5 left-5">
                        <span class="bg-white/90 text-[#1a2a3a] font-sans text-[10px] tracking-widest uppercase px-3 py-1.5">{{ ucfirst($related->destination) }}</span>
                    </div>
                    <div class="absolute top-5 right-5">
                        <div class="bg-[#1a2a3a]/80 text-white font-sans text-xs px-3 py-1.5 flex items-center gap-1.5">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ $related->duration }}
                        </div>
                    </div>
                    <div class="absolute bottom-5 left-0 right-0 flex justify-center opacity-0 group-hover:opacity-100 translate-y-3 group-hover:translate-y-0 transition-all duration-500">
                        <a href="{{ route('tours.show', ['slug' => $related->slug]) }}"
                            class="bg-white text-[#1a2a3a] font-sans text-xs tracking-widest uppercase px-6 py-2.5 hover:bg-[#c9a84c] hover:text-white transition-colors duration-300">
                            {{ __('tour_detail.quick_view') }}
                        </a>
                    </div>
                </div>
                <div class="p-7 border-b border-l border-r border-[#1a2a3a]/5 group-hover:border-[#c9a84c]/20 transition-colors duration-300">
                    <div class="flex items-center gap-1 mb-3">
                        @for($i = 1; $i <= 5; $i++)
                            <svg class="w-3 h-3 {{ $i <= round($related->rating) ? 'text-[#c9a84c]' : 'text-[#ddd]' }} fill-current" viewBox="0 0 20 20">
                            <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                            </svg>
                            @endfor
                            <span class="font-sans text-[#8a9aaa] text-xs ml-1">{{ number_format($related->rating, 1) }}</span>
                    </div>
                    <h3 class="font-jakarta text-[#1a2a3a] text-xl font-bold mb-4 group-hover:text-[#c9a84c] transition-colors duration-300 leading-snug">{{ $related->localized_name }}</h3>
                    <div class="flex items-end justify-between">
                        <div>
                            <div class="font-sans text-[#8a9aaa] text-xs tracking-widest uppercase mb-0.5">{{ __('tour_detail.from') }}</div>
                            @if($related->active_price)
                                <div class="font-jakarta text-[#1a2a3a] text-xl font-bold">{{ $related->active_price->formatted_amount }}</div>
                                <div class="font-sans text-[#8a9aaa] text-xs">/ {{ __('tour_detail.per_person') }}</div>
                            @else
                                <div class="font-sans text-amber-700 text-xs">{{ __('tour.price_on_request') }}</div>
                            @endif
                        </div>
                        <a href="{{ route('tours.show', ['slug' => $related->slug]) }}"
                            class="group/btn inline-flex items-center gap-2 bg-[#1a2a3a] hover:bg-[#c9a84c] text-white font-sans text-xs tracking-widest uppercase px-5 py-3 transition-all duration-300">
                            {{ __('tour_detail.book') }}
                            <svg class="w-3 h-3 transition-transform group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif


{{-- ============================================================ --}}
{{-- LIGHTBOX --}}
{{-- ============================================================ --}}
<div id="lightbox" class="fixed inset-0 z-[999] bg-[#0a1520]/95 backdrop-blur-sm hidden items-center justify-center" role="dialog" aria-modal="true" aria-label="{{ __('tour_detail.tour_photo_gallery') }}">
    <button type="button" data-lightbox-close class="absolute top-6 right-6 text-white/50 hover:text-white transition-colors z-10" aria-label="{{ __('tour_detail.close_gallery') }}">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>
    <button type="button" data-gallery-previous class="absolute left-4 md:left-8 text-white/80 hover:text-white text-4xl z-10" aria-label="{{ __('tour_detail.previous_photo') }}">‹</button>
    <img id="lightbox-img" src="" alt="" class="max-w-[90vw] max-h-[85vh] object-contain">
    <button type="button" data-gallery-next class="absolute right-4 md:right-8 text-white/80 hover:text-white text-4xl z-10" aria-label="{{ __('tour_detail.next_photo') }}">›</button>
    <p id="lightbox-caption" class="absolute bottom-6 left-16 right-16 text-center text-white/80 text-sm"></p>
</div>


<style>
    /* Hero animations */
    .detail-anim {
        opacity: 0;
        transform: translateY(20px);
        animation: detailFadeUp 0.9s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    @keyframes detailFadeUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .hero-zoom-img {
        animation: heroZoom 8s ease-out forwards;
    }

    @keyframes heroZoom {
        from {
            transform: scale(1.04);
        }

        to {
            transform: scale(1);
        }
    }

    /* Scroll indicator */
    .scroll-line {
        width: 1px;
        height: 48px;
        background: linear-gradient(to bottom, rgba(201, 168, 76, 0.8), transparent);
        animation: scrollPulse 2s ease-in-out infinite;
    }

    @keyframes scrollPulse {

        0%,
        100% {
            opacity: 0.3;
            transform: scaleY(1);
        }

        50% {
            opacity: 1;
            transform: scaleY(1.2);
        }
    }

    /* Reveal */
    .reveal-up {
        opacity: 0;
        transform: translateY(32px);
        transition: opacity 0.8s cubic-bezier(0.22, 1, 0.36, 1), transform 0.8s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .reveal-up.visible {
        opacity: 1;
        transform: translateY(0);
    }

    /* Tour card hover */
    .tour-card {
        transition: box-shadow 0.4s ease, transform 0.4s ease;
        box-shadow: 0 1px 3px rgba(26, 42, 58, 0.04);
    }

    .tour-card:hover {
        box-shadow: 0 20px 60px rgba(26, 42, 58, 0.12);
        transform: translateY(-4px);
    }

    /* Gallery thumb active */
    .gallery-thumb.active {
        border-color: #c9a84c !important;
    }

    /* Itinerary body transition */
    .itinerary-body {
        overflow: hidden;
        transition: max-height 0.4s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .itinerary-body.open {
        display: block;
    }

    .itinerary-chevron.open {
        transform: rotate(180deg);
    }

    /* Line clamp */
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>

<script>
    const heroImg = document.querySelector('#hero-bg img');
    document.querySelectorAll('.gallery-thumb').forEach(thumb => {
        thumb.addEventListener('click', () => {
            document.querySelectorAll('.gallery-thumb').forEach(t => t.classList.remove('active'));
            thumb.classList.add('active');
            if (heroImg) {
                heroImg.style.opacity = '0';
                heroImg.style.transition = 'opacity 0.4s ease';
                setTimeout(() => {
                    heroImg.src = thumb.dataset.src;
                    heroImg.style.opacity = '1';
                }, 400);
            }
        });
    });

    function toggleItinerary(btn) {
        const body = btn.nextElementSibling;
        const chevron = btn.querySelector('.itinerary-chevron');
        const isOpen = body.classList.contains('open');

        // Close all
        document.querySelectorAll('.itinerary-body').forEach(b => b.classList.remove('open', 'hidden'));
        document.querySelectorAll('.itinerary-chevron').forEach(c => c.classList.remove('open'));
        document.querySelectorAll('.itinerary-body').forEach(b => {
            if (!b.classList.contains('open')) b.classList.add('hidden');
        });

        if (!isOpen) {
            body.classList.remove('hidden');
            body.classList.add('open');
            chevron.classList.add('open');
        }
    }

    // Open first item by default
    const firstToggle = document.querySelector('.itinerary-toggle');
    if (firstToggle) toggleItinerary(firstToggle);

    // ============================================================
    // Pax counter + price calculator
    // ============================================================
    const basePrice = @json($tour->active_price ? (float) $tour->active_price->active_amount : null);
    const paxInput = document.getElementById('pax-input');
    const summaryPax = document.getElementById('summary-pax');
    const summaryTotal = document.getElementById('summary-total');
    const grandTotal = document.getElementById('grand-total');

    function formatPrice(n) {
        const locale = @json(app()->getLocale());
        return new Intl.NumberFormat(locale === 'en' ? 'en-US' : 'id-ID', {
            style: 'currency',
            currency: locale === 'en' ? 'USD' : 'IDR',
            minimumFractionDigits: locale === 'en' ? 2 : 0,
            maximumFractionDigits: locale === 'en' ? 2 : 0,
        }).format(n);
    }

    function updatePrice() {
        if (basePrice === null) return;
        const pax = parseInt(paxInput?.value) || 1;
        const total = basePrice * pax;
        if (summaryPax) summaryPax.textContent = pax;
        if (summaryTotal) summaryTotal.textContent = formatPrice(total);
        if (grandTotal) grandTotal.textContent = formatPrice(total);
    }

    function changePax(delta) {
        if (!paxInput) return;
        const max = parseInt(paxInput.max) || 20;
        paxInput.value = Math.max(1, Math.min(max, parseInt(paxInput.value) + delta));
        updatePrice();
    }

    paxInput?.addEventListener('input', updatePrice);

    document.getElementById('tour-booking-form')?.addEventListener('submit', () => {
        const submitButton = document.getElementById('whatsapp-booking-submit');
        if (submitButton) {
            submitButton.disabled = true;
            submitButton.setAttribute('aria-busy', 'true');
        }
    });

    // ============================================================
    // Lightbox
    // ============================================================
    const lightbox = document.getElementById('lightbox');
    const lightboxImage = document.getElementById('lightbox-img');
    const lightboxCaption = document.getElementById('lightbox-caption');
    const galleryItems = Array.from(document.querySelectorAll('[data-gallery-open]'));
    let activeGalleryIndex = 0;

    function showGalleryImage(index) {
        if (galleryItems.length === 0) return;

        activeGalleryIndex = (index + galleryItems.length) % galleryItems.length;
        const item = galleryItems[activeGalleryIndex];
        const imageUrl = new URL(item.dataset.src, window.location.origin);

        if (!['http:', 'https:'].includes(imageUrl.protocol)) return;

        lightboxImage.src = imageUrl.href;
        lightboxImage.alt = item.querySelector('img')?.alt ?? '';
        lightboxCaption.textContent = item.dataset.caption ?? '';
        lightbox.classList.remove('hidden');
        lightbox.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeGallery() {
        lightbox.classList.add('hidden');
        lightbox.classList.remove('flex');
        lightboxCaption.textContent = '';
        document.body.style.overflow = '';
    }

    document.addEventListener('click', event => {
        const galleryButton = event.target.closest('[data-gallery-open]');
        if (galleryButton) {
            showGalleryImage(Number(galleryButton.dataset.index));
            return;
        }

        if (event.target === lightbox || event.target.closest('[data-lightbox-close]')) {
            closeGallery();
            return;
        }

        if (event.target.closest('[data-gallery-previous]')) {
            showGalleryImage(activeGalleryIndex - 1);
        } else if (event.target.closest('[data-gallery-next]')) {
            showGalleryImage(activeGalleryIndex + 1);
        }
    });

    document.addEventListener('keydown', event => {
        if (lightbox.classList.contains('hidden')) return;

        if (event.key === 'Escape') closeGallery();
        if (event.key === 'ArrowLeft') showGalleryImage(activeGalleryIndex - 1);
        if (event.key === 'ArrowRight') showGalleryImage(activeGalleryIndex + 1);
    });

    // ============================================================
    // Sticky bar on scroll
    // ============================================================
    const stickyBar = document.getElementById('sticky-bar');
    window.addEventListener('scroll', () => {
        if (!stickyBar) return;
        if (window.scrollY > 500) {
            stickyBar.style.transform = 'translateY(0)';
        } else {
            stickyBar.style.transform = 'translateY(-100%)';
        }
    });

    // ============================================================
    // Scroll reveal
    // ============================================================
    const revealObs = new IntersectionObserver((entries) => {
        entries.forEach((e, i) => {
            if (e.isIntersecting) {
                setTimeout(() => e.target.classList.add('visible'), i * 80);
                revealObs.unobserve(e.target);
            }
        });
    }, {
        threshold: 0.07,
        rootMargin: '0px 0px -40px 0px'
    });

    document.querySelectorAll('.reveal-up').forEach(el => revealObs.observe(el));
</script>

@endsection
