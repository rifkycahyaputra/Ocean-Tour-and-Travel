@extends('main')

@section('content')

{{-- ============================================================ --}}
{{-- TOUR HERO --}}
{{-- ============================================================ --}}
<section id="tour-hero" class="relative h-[55vh] min-h-[420px] flex items-end overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img
            src="https://images.unsplash.com/photo-1604999333679-b86d54738315?w=1920&h=800&fit=crop&q=90"
            alt="{{ __('tour.explore_paradise') }}"
            class="w-full h-full object-cover scale-105"
            id="tour-hero-img">
        <div class="absolute inset-0 bg-gradient-to-t from-white via-white/50 to-transparent"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-white/70 via-transparent to-transparent"></div>
    </div>

    <div class="relative z-20 w-full px-8 lg:px-16 pb-16">
        <div class="flex items-center gap-3 mb-3 tour-hero-anim" style="animation-delay:0.1s">
            <a href="{{ route('home') }}" class="font-sans text-[#8a9aaa] text-xs tracking-[0.2em] uppercase hover:text-[#c9a84c] transition-colors">{{ __('tour.home') }}</a>
            <span class="text-[#c9a84c]">/</span>
            <span class="font-sans text-[#1a2a3a] text-xs tracking-[0.2em] uppercase">{{ __('tour.tour_packages') }}</span>
        </div>
        <h1 class="font-jakarta text-[#1a2a3a] leading-none mb-3 tour-hero-anim" style="animation-delay:0.2s; font-size: clamp(3rem, 7vw, 6rem);">
            {{ __('tour.explore_paradise') }}
        </h1>
        <p class="font-sans text-[#4a5a6a] text-base max-w-lg leading-relaxed tour-hero-anim" style="animation-delay:0.35s">
                        {{ __('tour.hero_description') }}
        </p>
    </div>
</section>

{{-- ============================================================ --}}
{{-- STATS BAR --}}
{{-- ============================================================ --}}
<section class="bg-[#1a2a3a] py-0">
    <div class="max-w-7xl mx-auto grid grid-cols-2 md:grid-cols-4 divide-x divide-white/10">
        <div class="px-10 py-7 text-center">
            <div class="font-jakarta text-[#c9a84c] text-3xl font-bold">29+</div>
            <div class="font-sans text-white/50 text-xs tracking-widest uppercase mt-1">{{ __('tour.tour_packages_stat') }}</div>
        </div>
        <div class="px-10 py-7 text-center">
            <div class="font-jakarta text-[#c9a84c] text-3xl font-bold">3</div>
            <div class="font-sans text-white/50 text-xs tracking-widest uppercase mt-1">{{ __('tour.destinations_stat') }}</div>
        </div>
        <div class="px-10 py-7 text-center">
            <div class="font-jakarta text-[#c9a84c] text-3xl font-bold">5K+</div>
            <div class="font-sans text-white/50 text-xs tracking-widest uppercase mt-1">{{ __('tour.happy_travelers_stat') }}</div>
        </div>
        <div class="px-10 py-7 text-center">
            <div class="font-jakarta text-[#c9a84c] text-3xl font-bold">4.9</div>
            <div class="font-sans text-white/50 text-xs tracking-widest uppercase mt-1">{{ __('tour.avg_rating_stat') }}</div>
        </div>
    </div>
</section>

{{-- ============================================================ --}}
{{-- FILTER + TOUR LIST --}}
{{-- ============================================================ --}}
<section class="bg-[#f5f7fa] py-20 px-8 lg:px-16">
    <div class="max-w-7xl mx-auto">

        {{-- Filter Bar --}}
        <div class="flex flex-col lg:flex-row gap-5 items-start lg:items-center justify-between mb-14 reveal">
            {{-- Left: Filter Tabs --}}
            <div class="flex flex-wrap gap-0.5">
                <button class="filter-btn active font-sans text-xs tracking-widest uppercase px-6 py-3 transition-all duration-300" data-filter="all">
                    {{ __('tour.all_tours') }}
                </button>
                <button class="filter-btn font-sans text-xs tracking-widest uppercase px-6 py-3 transition-all duration-300" data-filter="bali">
                    Bali
                </button>
                <button class="filter-btn font-sans text-xs tracking-widest uppercase px-6 py-3 transition-all duration-300" data-filter="lombok">
                    Lombok
                </button>
                <button class="filter-btn font-sans text-xs tracking-widest uppercase px-6 py-3 transition-all duration-300" data-filter="gili">
                    {{ __('tour.gili_islands') }}
                </button>
            </div>

            {{-- Right: Sort & Search --}}
            <div class="flex items-center gap-3">
                <div class="relative">
                    <input type="text" id="searchInput" placeholder="{{ __('tour.search_placeholder') }}"
                        class="bg-white border border-[#1a2a3a]/10 text-[#1a2a3a] font-sans text-sm px-5 py-3 pr-10 focus:outline-none focus:border-[#c9a84c] placeholder:text-[#8a9aaa] transition-colors duration-300 w-48">
                    <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-[#8a9aaa]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <select id="sortSelect" class="bg-white border border-[#1a2a3a]/10 text-[#4a5a6a] font-sans text-xs tracking-widest uppercase px-5 py-3 focus:outline-none focus:border-[#c9a84c] transition-colors duration-300 cursor-pointer appearance-none pr-8">
                    <option value="newest">{{ __('tour.newest') }}</option>
                    <option value="price_asc">{{ __('tour.price_low_to_high') }}</option>
                    <option value="price_desc">{{ __('tour.price_high_to_low') }}</option>
                    <option value="rating">{{ __('tour.top_rated') }}</option>
                </select>
            </div>
        </div>

        {{-- Result Count --}}
        <div class="mb-8 reveal">
            <p class="font-sans text-[#8a9aaa] text-sm">
                {{ __('tour.showing') }} <span id="tour-count" class="text-[#c9a84c] font-semibold"><?= $total_tours ?></span> {{ __('tour.tour_packages') }}
            </p>
        </div>

        {{-- Tour Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-0.5" id="tour-grid">

            <?php if (! empty($tours)) { ?>
                <?php foreach ($tours as $tour) { ?>
                    <div class="tour-card group bg-white overflow-hidden cursor-pointer reveal"
                        data-destination="<?= htmlspecialchars(strtolower($tour['destination'])) ?>"
                        data-price="<?= e($tour->active_price?->active_amount ?? '') ?>"
                        data-rating="<?= $tour['rating'] ?>"
                        data-name="<?= htmlspecialchars(strtolower($tour->localized_name)) ?>">

                        {{-- Image --}}
                        <div class="relative overflow-hidden" style="height: 280px;">
                            <img src="<?= htmlspecialchars($tour['image_url']) ?>"
                                alt="<?= htmlspecialchars($tour->localized_name) ?>"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">

                            {{-- Overlay --}}
                            <div class="absolute inset-0 bg-gradient-to-t from-[#1a2a3a]/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

                            {{-- Badges --}}
                            <div class="absolute top-5 left-5 flex flex-col gap-2">
                                <?php if (! empty($tour->localized_badge)) { ?>
                                    <span class="bg-[#c9a84c] text-white font-sans text-[10px] tracking-widest uppercase px-3 py-1.5">
                                        <?= htmlspecialchars($tour->localized_badge) ?>
                                    </span>
                                <?php } ?>
                                <span class="bg-white/90 text-[#1a2a3a] font-sans text-[10px] tracking-widest uppercase px-3 py-1.5">
                                    <?= htmlspecialchars($tour['destination']) ?>
                                </span>
                            </div>

                            {{-- Duration badge top right --}}
                            <div class="absolute top-5 right-5">
                                <div class="bg-[#1a2a3a]/80 text-white font-sans text-xs px-3 py-1.5 flex items-center gap-1.5">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <?= htmlspecialchars($tour->localized_duration) ?>
                                </div>
                            </div>

                            {{-- Quick view on hover --}}
                            <div class="absolute bottom-5 left-0 right-0 flex justify-center opacity-0 group-hover:opacity-100 translate-y-3 group-hover:translate-y-0 transition-all duration-500">
                                <a href="<?= route('tours.show', ['slug' => $tour['slug']]) ?>"
                                    class="bg-white text-[#1a2a3a] font-sans text-xs tracking-widest uppercase px-6 py-2.5 hover:bg-[#c9a84c] hover:text-white transition-colors duration-300">
                                    {{ __('tour.quick_view') }}
                                </a>
                            </div>
                        </div>

                        {{-- Content --}}
                        <div class="p-7 border-b border-l border-r border-[#1a2a3a]/5 group-hover:border-[#c9a84c]/20 transition-colors duration-300">
                            {{-- Rating + Reviews --}}
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center gap-1.5">
                                    <div class="flex gap-0.5">
                                        <?php $rating = round($tour['rating']); ?>
                                        <?php for ($i = 1; $i <= 5; $i++) { ?>
                                            <svg class="w-3.5 h-3.5 <?= $i <= $rating ? 'text-[#c9a84c]' : 'text-[#ddd]' ?> fill-current" viewBox="0 0 20 20">
                                                <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                            </svg>
                                        <?php } ?>
                                    </div>
                                    <span class="font-sans text-[#4a5a6a] text-xs"><?= number_format($tour['rating'], 1) ?> (<?= $tour['reviews_count'] ?> <?= e(__('tour.reviews')) ?>)</span>
                                </div>
                                <div class="flex items-center gap-1.5 font-sans text-[#8a9aaa] text-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    {{ __('tour.max_guests', ['count' => $tour['max_pax']]) }}
                                </div>
                            </div>

                            {{-- Title --}}
                            <h3 class="font-jakarta text-[#1a2a3a] text-xl font-bold mb-2 group-hover:text-[#c9a84c] transition-colors duration-300 leading-snug">
                                <?= htmlspecialchars($tour->localized_name) ?>
                            </h3>

                            {{-- Description --}}
                            <p class="font-sans text-[#8a9aaa] text-sm leading-relaxed mb-5 line-clamp-2">
                                <?= htmlspecialchars($tour->localized_short_description) ?>
                            </p>

                            {{-- Includes --}}
                            <div class="flex flex-wrap gap-2 mb-6">
                                <?php $includes = explode(',', $tour->localized_includes); ?>
                                <?php foreach (array_slice($includes, 0, 3) as $inc) { ?>
                                    <span class="font-sans text-[#4a5a6a] text-[10px] tracking-widest uppercase bg-[#f5f7fa] px-2.5 py-1 border border-[#1a2a3a]/5">
                                        <?= htmlspecialchars(trim($inc)) ?>
                                    </span>
                                <?php } ?>
                                <?php if (count($includes) > 3) { ?>
                                    <span class="font-sans text-[#c9a84c] text-[10px] tracking-widest uppercase bg-[#c9a84c]/5 px-2.5 py-1 border border-[#c9a84c]/20">
                                        +<?= count($includes) - 3 ?> <?= e(__('tour.more')) ?>
                                    </span>
                                <?php } ?>
                            </div>

                            {{-- Price + CTA --}}
                            <div class="flex items-end justify-between">
                                <div>
                                    @if($tour->active_price?->has_discount)
                                        <div class="font-sans text-[#8a9aaa] text-xs line-through mb-0.5">
                                            {{ $tour->active_price->formatted_original_amount }}
                                        </div>
                                    @endif
                                    <div class="font-sans text-[#8a9aaa] text-xs tracking-widest uppercase mb-0.5">{{ __('tour.from') }}</div>
                                    @if($tour->active_price)
                                        <div class="font-jakarta text-[#1a2a3a] text-2xl font-bold">{{ $tour->active_price->formatted_amount }}</div>
                                        <div class="font-sans text-[#8a9aaa] text-xs">/ {{ __('tour.per_person') }}</div>
                                    @else
                                        <div class="font-sans text-amber-700 text-xs">{{ __('tour.price_on_request') }}</div>
                                    @endif
                                </div>
                                <a href="<?= route('tours.show', ['slug' => $tour['slug']]) ?>"
                                    class="group/btn inline-flex items-center gap-2 bg-[#1a2a3a] hover:bg-[#c9a84c] text-white font-sans text-xs tracking-widest uppercase px-6 py-3.5 transition-all duration-300">
                                    {{ __('tour.book_now') }}
                                    <svg class="w-3.5 h-3.5 transition-transform group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php } ?>

            <?php } else { ?>
                {{-- Empty State --}}
                <div class="col-span-3 py-28 text-center">
                    <div class="font-jakarta text-[#1a2a3a]/10 text-8xl font-bold mb-6">404</div>
                    <p class="font-sans text-[#8a9aaa] text-sm tracking-widest uppercase">{{ __('tour.none_available') }}</p>
                </div>
            <?php } ?>

        </div>

        {{-- Load More Button --}}
        <div class="flex justify-center mt-16 reveal">
            <button id="load-more-btn"
                style="{{ $total_pages <= 1 ? 'display:none' : '' }}"
                class="group inline-flex items-center gap-3 border-2 border-[#1a2a3a] text-[#1a2a3a] hover:bg-[#1a2a3a] hover:text-white font-sans text-xs tracking-widest uppercase px-12 py-4 transition-all duration-300">
                <span class="btn-text">{{ __('tour.load_more') }}</span>
                <svg class="w-4 h-4 btn-icon transition-transform group-hover:translate-y-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
                {{-- Spinner (hidden by default) --}}
                <svg class="btn-spinner w-4 h-4 animate-spin hidden" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z" />
                </svg>
            </button>
        </div>

    </div>
</section>

{{-- ============================================================ --}}
{{-- FEATURED / HIGHLIGHT BANNER --}}
{{-- ============================================================ --}}
<section class="bg-white py-24 px-8 lg:px-16 overflow-hidden">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-5 gap-0.5 reveal">

        {{-- Big Left Card --}}
        <div class="lg:col-span-3 group relative overflow-hidden cursor-pointer" style="height:480px;">
            <img src="https://images.unsplash.com/photo-1570521462033-3015e76e7432?w=900&h=700&fit=crop&q=85"
                alt="{{ __('tour.bali_signature') }}"
                class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
            <div class="absolute inset-0 bg-gradient-to-t from-[#1a2a3a] via-[#1a2a3a]/30 to-transparent"></div>
            <div class="absolute top-6 left-6">
                <span class="bg-[#c9a84c] text-white font-sans text-[10px] tracking-widest uppercase px-3 py-1.5">{{ __('tour.editors_pick') }}</span>
            </div>
            <div class="absolute bottom-0 left-0 right-0 p-8">
                <p class="font-sans text-white/60 text-xs tracking-widest uppercase mb-2">Bali · {{ __('tour.full_day') }}</p>
                <h3 class="font-jakarta text-white text-3xl font-bold mb-3">{{ __('tour.bali_signature') }}</h3>
                <div class="flex items-center justify-between">
                    <div>
                        <div class="font-sans text-white/60 text-xs mb-0.5">{{ __('tour.from') }}</div>
                        @if($featuredTours->get('bali-signature-temple-culture')?->active_price?->has_discount)
                            <div class="font-sans text-white/60 text-xs line-through">{{ $featuredTours->get('bali-signature-temple-culture')->active_price->formatted_original_amount }}</div>
                        @endif
                        @if($featuredTours->get('bali-signature-temple-culture')?->active_price)
                            <div class="font-jakarta text-[#c9a84c] text-2xl font-bold">{{ $featuredTours->get('bali-signature-temple-culture')->active_price->formatted_amount }}</div>
                        @else
                            <div class="font-sans text-white/70 text-xs">{{ __('tour.price_on_request') }}</div>
                        @endif
                    </div>
                    <a href="{{ route('tours.show', ['slug' => 'bali-signature-temple-culture']) }}"
                        class="group/btn inline-flex items-center gap-2 border border-white/30 text-white hover:bg-[#c9a84c] hover:border-[#c9a84c] font-sans text-xs tracking-widest uppercase px-6 py-3 transition-all duration-300">
                        {{ __('tour.explore') }}
                        <svg class="w-3.5 h-3.5 transition-transform group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        {{-- Right Stack --}}
        <div class="lg:col-span-2 flex flex-col gap-0.5">
            <div class="group relative overflow-hidden cursor-pointer flex-1" style="min-height:235px;">
                <img src="https://images.unsplash.com/photo-1588883652390-45b5f693eda2?w=600&h=400&fit=crop&q=85"
                    alt="Lombok"
                    class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-[#1a2a3a] via-[#1a2a3a]/20 to-transparent"></div>
                <div class="absolute top-5 left-5">
                    <span class="bg-white/10 backdrop-blur-sm border border-white/20 text-white font-sans text-[10px] tracking-widest uppercase px-3 py-1">Lombok</span>
                </div>
                <div class="absolute bottom-0 left-0 right-0 p-6">
                    <h3 class="font-jakarta text-white text-xl font-bold mb-1">{{ __('tour.lombok_trekking') }}</h3>
                    @if($featuredTours->get('lombok-trekking-waterfall')?->active_price?->has_discount)
                        <div class="font-sans text-white/60 text-xs line-through">{{ $featuredTours->get('lombok-trekking-waterfall')->active_price->formatted_original_amount }}</div>
                    @endif
                    @if($featuredTours->get('lombok-trekking-waterfall')?->active_price)
                        <div class="font-jakarta text-[#c9a84c] text-lg font-bold">{{ $featuredTours->get('lombok-trekking-waterfall')->active_price->formatted_amount }}</div>
                    @else
                        <div class="font-sans text-white/70 text-xs">{{ __('tour.price_on_request') }}</div>
                    @endif
                </div>
            </div>
            <div class="group relative overflow-hidden cursor-pointer flex-1" style="min-height:235px;">
                <img src="https://images.unsplash.com/photo-1545569341-9eb8b30979d9?w=600&h=400&fit=crop&q=85"
                    alt="Gili"
                    class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-[#1a2a3a] via-[#1a2a3a]/20 to-transparent"></div>
                <div class="absolute top-5 left-5">
                    <span class="bg-white/10 backdrop-blur-sm border border-white/20 text-white font-sans text-[10px] tracking-widest uppercase px-3 py-1">{{ __('tour.gili_islands') }}</span>
                </div>
                <div class="absolute bottom-0 left-0 right-0 p-6">
                    <h3 class="font-jakarta text-white text-xl font-bold mb-1">{{ __('tour.gili_snorkeling') }}</h3>
                    @if($featuredTours->get('gili-snorkeling-island-hopping')?->active_price?->has_discount)
                        <div class="font-sans text-white/60 text-xs line-through">{{ $featuredTours->get('gili-snorkeling-island-hopping')->active_price->formatted_original_amount }}</div>
                    @endif
                    @if($featuredTours->get('gili-snorkeling-island-hopping')?->active_price)
                        <div class="font-jakarta text-[#c9a84c] text-lg font-bold">{{ $featuredTours->get('gili-snorkeling-island-hopping')->active_price->formatted_amount }}</div>
                    @else
                        <div class="font-sans text-white/70 text-xs">{{ __('tour.price_on_request') }}</div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</section>

{{-- ============================================================ --}}
{{-- CTA STRIP --}}
{{-- ============================================================ --}}
<section class="bg-[#c9a84c] py-16 px-8 lg:px-16">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-6 reveal">
        <div>
            <h3 class="font-jakarta text-white text-2xl lg:text-3xl font-bold mb-1">{{ __('tour.not_found_title') }}</h3>
            <p class="font-sans text-white/70 text-sm">{{ __('tour.not_found_description') }}</p>
        </div>
        <a href="https://wa.me/6281234567890" target="_blank"
            class="group inline-flex items-center gap-3 bg-white text-[#c9a84c] hover:bg-[#1a2a3a] hover:text-white font-sans font-semibold text-xs tracking-widest uppercase px-10 py-4 transition-all duration-300 whitespace-nowrap flex-shrink-0">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
            </svg>
            {{ __('tour.contact_whatsapp') }}
            <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
            </svg>
        </a>
    </div>
</section>

<style>
    /* Hero animation */
    .tour-hero-anim {
        opacity: 0;
        transform: translateY(24px);
        animation: tourFadeUp 0.9s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    #load-more-btn.loading .btn-text {
        display: none;
    }

    #load-more-btn.loading .btn-icon {
        display: none;
    }

    #load-more-btn.loading .btn-spinner {
        display: block;
    }

    @keyframes tourFadeUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Filter buttons */
    .filter-btn {
        background: white;
        color: #8a9aaa;
        border: 1px solid rgba(26, 42, 58, 0.08);
    }

    .filter-btn:hover,
    .filter-btn.active {
        background: #c9a84c;
        color: white;
        border-color: #c9a84c;
    }

    /* Line clamp */
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Reveal */
    .reveal {
        opacity: 0;
        transform: translateY(40px);
        transition: opacity 0.9s cubic-bezier(0.22, 1, 0.36, 1), transform 0.9s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .reveal.visible {
        opacity: 1;
        transform: translateY(0);
    }

    /* Tour card hover shadow */
    .tour-card {
        transition: box-shadow 0.4s ease, transform 0.4s ease;
        box-shadow: 0 1px 3px rgba(26, 42, 58, 0.04);
    }

    .tour-card:hover {
        box-shadow: 0 20px 60px rgba(26, 42, 58, 0.12);
        transform: translateY(-4px);
    }

    /* Tour card hidden */
    .tour-card.hidden-card {
        display: none;
    }
</style>

<script>
    // ============================================================
    // State
    // ============================================================
    const state = {
        filter: '{{ $current_filter }}',
        sort: '{{ $current_sort }}',
        search: '',
        page: 1,
        loading: false,
        lastPage: {{ $total_pages }},  // Fix this line
    };

    const grid = document.getElementById('tour-grid');
    const tourCount = document.getElementById('tour-count');
    const loadMoreBtn = document.getElementById('load-more-btn');

    // ============================================================
    // Skeleton loader HTML
    // ============================================================
    function skeletonHTML(count = 6) {
        return Array.from({
            length: count
        }, () => `
        <div class="bg-white overflow-hidden animate-pulse">
            <div class="bg-[#e8ecf0]" style="height:280px;"></div>
            <div class="p-7">
                <div class="h-3 bg-[#e8ecf0] rounded w-1/3 mb-4"></div>
                <div class="h-5 bg-[#e8ecf0] rounded w-3/4 mb-2"></div>
                <div class="h-4 bg-[#e8ecf0] rounded w-full mb-1"></div>
                <div class="h-4 bg-[#e8ecf0] rounded w-5/6 mb-6"></div>
                <div class="flex justify-between items-end">
                    <div class="h-8 bg-[#e8ecf0] rounded w-1/3"></div>
                    <div class="h-10 bg-[#e8ecf0] rounded w-1/4"></div>
                </div>
            </div>
        </div>
    `).join('');
    }

    // ============================================================
    // Fetch tours via AJAX
    // ============================================================
    let searchTimer;

    async function fetchTours(append = false) {
        if (state.loading) return;
        state.loading = true;

        if (!append) {
            grid.innerHTML = skeletonHTML(9);
            window.scrollTo({
                top: grid.offsetTop - 120,
                behavior: 'smooth'
            });
        } else {
            loadMoreBtn?.classList.add('loading');
        }

        const params = new URLSearchParams({
            filter: state.filter,
            sort: state.sort,
            search: state.search,
            page: state.page,
        });

        try {
            const filterUrl = @js(route('tours.filter'));
            const res = await fetch(`${filterUrl}?${params}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            const data = await res.json();

            if (append) {
                // Load more — append ke grid
                const temp = document.createElement('div');
                temp.innerHTML = data.html;
                [...temp.children].forEach(card => {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(30px)';
                    grid.appendChild(card);
                    // Trigger reflow lalu animate
                    requestAnimationFrame(() => {
                        card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    });
                });
            } else {
                grid.innerHTML = data.html;
            }

            // Update count
            tourCount.textContent = data.total;

            // Update load more button
            state.lastPage = data.last_page;
            updateLoadMore(data.has_more);

            // Update URL tanpa reload
            const url = new URL(window.location);
            url.searchParams.set('filter', state.filter);
            url.searchParams.set('sort', state.sort);
            if (state.search) url.searchParams.set('search', state.search);
            else url.searchParams.delete('search');
            url.searchParams.set('page', state.page);
            window.history.replaceState({}, '', url);

        } catch (err) {
            console.error('Fetch error:', err);
            grid.innerHTML = `<div class="col-span-3 py-20 text-center font-sans text-[#8a9aaa] text-sm">
            {{ __('tour.load_error') }} <button onclick="fetchTours()" class="text-[#c9a84c] underline">{{ __('tour.retry') }}</button>
        </div>`;
        } finally {
            state.loading = false;
            loadMoreBtn?.classList.remove('loading');
        }
    }

    // ============================================================
    // Load More button
    // ============================================================
    function updateLoadMore(hasMore) {
        if (!loadMoreBtn) return;
        loadMoreBtn.style.display = hasMore ? 'inline-flex' : 'none';
    }

    loadMoreBtn?.addEventListener('click', () => {
        state.page++;
        fetchTours(true);
    });

    // ============================================================
    // Filter tabs
    // ============================================================
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            state.filter = btn.dataset.filter;
            state.page = 1;
            fetchTours();
        });
    });

    // ============================================================
    // Search — debounce 400ms
    // ============================================================
    document.getElementById('searchInput').addEventListener('input', (e) => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            state.search = e.target.value.trim();
            state.page = 1;
            fetchTours();
        }, 400);
    });

    // ============================================================
    // Sort
    // ============================================================
    document.getElementById('sortSelect').addEventListener('change', (e) => {
        state.sort = e.target.value;
        state.page = 1;
        fetchTours();
    });

    // ============================================================
    // Reset helper (dipanggil dari empty state)
    // ============================================================
    function resetFilters() {
        state.filter = 'all';
        state.sort = 'newest';
        state.search = '';
        state.page = 1;
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        document.querySelector('[data-filter="all"]').classList.add('active');
        document.getElementById('searchInput').value = '';
        document.getElementById('sortSelect').value = 'newest';
        fetchTours();
    }

    // ============================================================
    // Scroll reveal (re-run setelah AJAX inject HTML)
    // ============================================================
    const revealObs = new IntersectionObserver((entries) => {
        entries.forEach((e, i) => {
            if (e.isIntersecting) {
                setTimeout(() => e.target.classList.add('visible'), i * 70);
                revealObs.unobserve(e.target);
            }
        });
    }, {
        threshold: 0.08,
        rootMargin: '0px 0px -40px 0px'
    });

    // Re-observe setelah inject
    const gridObs = new MutationObserver(() => {
        document.querySelectorAll('.reveal:not(.visible)').forEach(el => revealObs.observe(el));
    });
    gridObs.observe(grid, {
        childList: true
    });

    // Initial observe
    document.querySelectorAll('.reveal').forEach(el => revealObs.observe(el));
</script>

@endsection
