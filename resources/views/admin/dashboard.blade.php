@extends('layout.admin')

@section('title', __('dashboard.title'))
@section('page-title', __('dashboard.title'))

@section('content')
<div class="mx-auto flex max-w-7xl flex-col gap-7">
    <header class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h2 class="text-2xl font-semibold text-[#1a2a3a]">{{ __('dashboard.title') }}</h2>
            <p class="mt-1 text-sm text-[#1a2a3a]/55">{{ __('dashboard.description') }}</p>
        </div>
        <p class="text-sm text-[#1a2a3a]/55">{{ $currentDate }}</p>
    </header>

    <section aria-label="{{ __('dashboard.tour_metrics') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <article class="rounded-xl border border-[#e5e7eb] bg-white p-5">
            <h3 class="text-sm font-semibold text-[#1a2a3a]/65">{{ __('dashboard.tour_metrics') }}</h3>
            <p class="mt-3 text-3xl font-semibold text-[#1a2a3a]">{{ number_format($totalTours) }}</p>
            <div class="mt-4 flex flex-wrap gap-x-5 gap-y-2 text-sm">
                <span><span class="font-medium text-emerald-700">{{ number_format($activeTours) }}</span> {{ __('dashboard.active') }}</span>
                <span><span class="font-medium text-[#1a2a3a]/55">{{ number_format($inactiveTours) }}</span> {{ __('dashboard.inactive') }}</span>
            </div>
        </article>

        <article class="rounded-xl border border-[#e5e7eb] bg-white p-5">
            <h3 class="text-sm font-semibold text-[#1a2a3a]/65">{{ __('dashboard.review_metrics') }}</h3>
            <p class="mt-3 text-3xl font-semibold text-[#1a2a3a]">{{ number_format($totalReviews) }}</p>
            <div class="mt-4 flex flex-wrap gap-x-5 gap-y-2 text-sm">
                <span><span class="font-medium text-amber-700">{{ number_format($pendingReviews) }}</span> {{ __('dashboard.pending') }}</span>
                <span><span class="font-medium text-emerald-700">{{ number_format($approvedReviews) }}</span> {{ __('dashboard.approved') }}</span>
            </div>
            <p class="mt-2 text-sm text-[#1a2a3a]/55">
                {{ $averageReviewRating !== null ? number_format((float) $averageReviewRating, 1).' · '.__('dashboard.average_rating') : __('dashboard.no_rating') }}
            </p>
        </article>
    </section>

    <section>
        <h2 class="mb-3 text-base font-semibold text-[#1a2a3a]">{{ __('dashboard.quick_actions') }}</h2>
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-6">
            <a href="{{ route('admin.tours.create') }}" class="rounded-xl border border-[#e5e7eb] bg-white p-4 transition hover:border-[#c9a84c] hover:bg-[#fffdf7]">
                <i class="fa-solid fa-plus mb-3 text-[#8a6b20]" aria-hidden="true"></i>
                <span class="block text-sm font-semibold text-[#1a2a3a]">{{ __('dashboard.add_tour') }}</span>
            </a>
            <a href="{{ route('admin.tours.index') }}" class="rounded-xl border border-[#e5e7eb] bg-white p-4 transition hover:border-[#c9a84c] hover:bg-[#fffdf7]">
                <i class="fa-solid fa-map mb-3 text-[#8a6b20]" aria-hidden="true"></i>
                <span class="block text-sm font-semibold text-[#1a2a3a]">{{ __('dashboard.manage_tours') }}</span>
            </a>
            <a href="{{ route('admin.tours.index') }}" class="rounded-xl border border-[#e5e7eb] bg-white p-4 transition hover:border-[#c9a84c] hover:bg-[#fffdf7]">
                <i class="fa-solid fa-tags mb-3 text-[#8a6b20]" aria-hidden="true"></i>
                <span class="block text-sm font-semibold text-[#1a2a3a]">{{ __('dashboard.manage_pricing') }}</span>
                <span class="mt-1 block text-xs text-[#1a2a3a]/50">{{ __('dashboard.choose_tour') }}</span>
            </a>
            <a href="{{ route('admin.tours.index') }}" class="rounded-xl border border-[#e5e7eb] bg-white p-4 transition hover:border-[#c9a84c] hover:bg-[#fffdf7]">
                <i class="fa-solid fa-route mb-3 text-[#8a6b20]" aria-hidden="true"></i>
                <span class="block text-sm font-semibold text-[#1a2a3a]">{{ __('dashboard.manage_itinerary') }}</span>
                <span class="mt-1 block text-xs text-[#1a2a3a]/50">{{ __('dashboard.choose_tour') }}</span>
            </a>
            <a href="{{ route('admin.tours.index') }}" class="rounded-xl border border-[#e5e7eb] bg-white p-4 transition hover:border-[#c9a84c] hover:bg-[#fffdf7]">
                <i class="fa-regular fa-images mb-3 text-[#8a6b20]" aria-hidden="true"></i>
                <span class="block text-sm font-semibold text-[#1a2a3a]">{{ __('dashboard.manage_gallery') }}</span>
                <span class="mt-1 block text-xs text-[#1a2a3a]/50">{{ __('dashboard.choose_tour') }}</span>
            </a>
            <a href="{{ route('admin.reviews.index') }}" class="rounded-xl border border-[#e5e7eb] bg-white p-4 transition hover:border-[#c9a84c] hover:bg-[#fffdf7]">
                <i class="fa-solid fa-star mb-3 text-[#8a6b20]" aria-hidden="true"></i>
                <span class="block text-sm font-semibold text-[#1a2a3a]">{{ __('dashboard.manage_reviews') }}</span>
            </a>
        </div>
    </section>

    <section class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        <div class="overflow-hidden rounded-xl border border-[#e5e7eb] bg-white">
            <header class="flex items-center justify-between border-b border-[#edf0f3] px-5 py-4">
                <h2 class="font-semibold text-[#1a2a3a]">{{ __('dashboard.recent_tours') }}</h2>
                <a href="{{ route('admin.tours.index') }}" class="text-sm font-medium text-[#8a6b20] hover:underline">{{ __('dashboard.view_all') }}</a>
            </header>
            @if ($recentTours->isEmpty())
                <p class="px-5 py-8 text-sm text-[#1a2a3a]/55">{{ __('dashboard.empty_tours') }}</p>
            @else
                <ul class="divide-y divide-[#edf0f3]">
                    @foreach ($recentTours as $tour)
                        <li class="flex flex-col gap-2 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="min-w-0">
                                <p class="truncate font-medium text-[#1a2a3a]">{{ $tour->name }}</p>
                                <p class="mt-1 text-xs text-[#1a2a3a]/55">{{ __('dashboard.destination') }}: {{ ucfirst($tour->destination) }} · {{ $tour->created_at?->locale(app()->getLocale())->translatedFormat('d M Y') }}</p>
                            </div>
                            <div class="flex shrink-0 items-center gap-3">
                                @if ($tour->is_active)
                                    <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">{{ __('dashboard.active') }}</span>
                                @else
                                    <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">{{ __('dashboard.inactive') }}</span>
                                @endif
                                <a href="{{ route('admin.tours.edit', $tour) }}" class="text-sm font-medium text-[#8a6b20] hover:underline">{{ __('dashboard.edit') }}</a>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="overflow-hidden rounded-xl border border-[#e5e7eb] bg-white">
            <header class="flex items-center justify-between border-b border-[#edf0f3] px-5 py-4">
                <h2 class="font-semibold text-[#1a2a3a]">{{ __('dashboard.recent_reviews') }}</h2>
                <a href="{{ route('admin.reviews.index') }}" class="text-sm font-medium text-[#8a6b20] hover:underline">{{ __('dashboard.view_all') }}</a>
            </header>
            @if ($recentReviews->isEmpty())
                <p class="px-5 py-8 text-sm text-[#1a2a3a]/55">{{ __('dashboard.empty_reviews') }}</p>
            @else
                <ul class="divide-y divide-[#edf0f3]">
                    @foreach ($recentReviews as $review)
                        <li>
                            <a href="{{ route('admin.reviews.show', $review) }}" class="flex flex-col gap-3 px-5 py-4 transition hover:bg-[#f8f9fb] sm:flex-row sm:items-center sm:justify-between">
                                <div class="min-w-0">
                                    <p class="font-medium text-[#1a2a3a]">{{ $review->customer?->name ?? __('dashboard.unknown_customer') }} <span class="font-normal text-[#1a2a3a]/45">· {{ $review->tour?->name ?? __('dashboard.unknown_tour') }}</span></p>
                                    <p class="mt-1 truncate text-sm text-[#1a2a3a]/55">{{ $review->comment ? \Illuminate\Support\Str::limit($review->comment, 120) : __('dashboard.no_comment') }}</p>
                                    <p class="mt-1 text-xs text-[#1a2a3a]/45">{{ $review->created_at?->locale(app()->getLocale())->translatedFormat('d M Y') }}</p>
                                </div>
                                <div class="flex shrink-0 items-center gap-3">
                                    <span class="text-sm font-semibold text-[#8a6b20]">★ {{ $review->rating }}/5</span>
                                    @if ($review->is_approved)
                                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">{{ __('dashboard.published') }}</span>
                                    @else
                                        <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-700">{{ __('dashboard.not_published') }}</span>
                                    @endif
                                </div>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>
</div>
@endsection
