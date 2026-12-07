@forelse ($tours as $tour)
<div class="tour-card group bg-white overflow-hidden cursor-pointer reveal"
    data-destination="{{ strtolower($tour->destination) }}"
    data-price="{{ $tour->active_price?->active_amount ?? '' }}"
    data-rating="{{ $tour->rating }}"
    data-name="{{ strtolower($tour->localized_name) }}">

    {{-- Image --}}
    <div class="relative overflow-hidden" style="height: 280px;">
        <img src="{{ $tour->image_url }}"
            alt="{{ $tour->localized_name }}"
            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
            loading="lazy">

        <div class="absolute inset-0 bg-gradient-to-t from-[#1a2a3a]/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

        <div class="absolute top-5 left-5 flex flex-col gap-2">
            @if($tour->localized_badge)
            <span class="bg-[#c9a84c] text-white font-sans text-[10px] tracking-widest uppercase px-3 py-1.5">
                {{ $tour->localized_badge }}
            </span>
            @endif
            <span class="bg-white/90 text-[#1a2a3a] font-sans text-[10px] tracking-widest uppercase px-3 py-1.5">
                {{ $tour->destination }}
            </span>
        </div>

        <div class="absolute top-5 right-5">
            <div class="bg-[#1a2a3a]/80 text-white font-sans text-xs px-3 py-1.5 flex items-center gap-1.5">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ $tour->localized_duration }}
            </div>
        </div>

        <div class="absolute bottom-5 left-0 right-0 flex justify-center opacity-0 group-hover:opacity-100 translate-y-3 group-hover:translate-y-0 transition-all duration-500">
            <a href="{{ route('tours.show', $tour->slug) }}"
                class="bg-white text-[#1a2a3a] font-sans text-xs tracking-widest uppercase px-6 py-2.5 hover:bg-[#c9a84c] hover:text-white transition-colors duration-300">
                {{ __('tour.quick_view') }}
            </a>
        </div>
    </div>

    {{-- Content --}}
    <div class="p-7 border-b border-l border-r border-[#1a2a3a]/5 group-hover:border-[#c9a84c]/20 transition-colors duration-300">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-1.5">
                <div class="flex gap-0.5">
                    @for ($i = 1; $i <= 5; $i++)
                        <svg class="w-3.5 h-3.5 {{ $i <= round($tour->rating) ? 'text-[#c9a84c]' : 'text-[#ddd]' }} fill-current" viewBox="0 0 20 20">
                        <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                        </svg>
                        @endfor
                </div>
                <span class="font-sans text-[#4a5a6a] text-xs">
                    {{ number_format($tour->rating, 1) }} ({{ $tour->reviews_count }} {{ __('tour.reviews') }})
                </span>
            </div>
            <div class="flex items-center gap-1.5 font-sans text-[#8a9aaa] text-xs">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                {{ __('tour.max_guests', ['count' => $tour->max_pax]) }}
            </div>
        </div>

        <h3 class="font-jakarta text-[#1a2a3a] text-xl font-bold mb-2 group-hover:text-[#c9a84c] transition-colors duration-300 leading-snug">
            {{ $tour->localized_name }}
        </h3>

        <p class="font-sans text-[#8a9aaa] text-sm leading-relaxed mb-5 line-clamp-2">
            {{ $tour->localized_short_description }}
        </p>

        <div class="flex flex-wrap gap-2 mb-6">
            @foreach (array_slice(explode(',', $tour->localized_includes), 0, 3) as $inc)
            <span class="font-sans text-[#4a5a6a] text-[10px] tracking-widest uppercase bg-[#f5f7fa] px-2.5 py-1 border border-[#1a2a3a]/5">
                {{ trim($inc) }}
            </span>
            @endforeach
            @if (count(explode(',', $tour->localized_includes)) > 3)
            <span class="font-sans text-[#c9a84c] text-[10px] tracking-widest uppercase bg-[#c9a84c]/5 px-2.5 py-1 border border-[#c9a84c]/20">
                +{{ count(explode(',', $tour->localized_includes)) - 3 }} {{ __('tour.more') }}
            </span>
            @endif
        </div>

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
            <a href="{{ route('tours.show', $tour->slug) }}"
                class="group/btn inline-flex items-center gap-2 bg-[#1a2a3a] hover:bg-[#c9a84c] text-white font-sans text-xs tracking-widest uppercase px-6 py-3.5 transition-all duration-300">
                {{ __('tour.book_now') }}
                <svg class="w-3.5 h-3.5 transition-transform group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>
    </div>
</div>
@empty
<div class="col-span-3 py-28 text-center">
    <div class="font-jakarta text-[#1a2a3a]/10 text-8xl font-bold mb-6">:(</div>
    <p class="font-sans text-[#8a9aaa] text-sm tracking-widest uppercase">{{ __('tour.empty') }}</p>
    <button onclick="resetFilters()" class="mt-6 font-sans text-xs tracking-widest uppercase text-[#c9a84c] border border-[#c9a84c] px-6 py-2.5 hover:bg-[#c9a84c] hover:text-white transition-all duration-300">
        {{ __('tour.reset_filter') }}
    </button>
</div>
@endforelse
