<!DOCTYPE html>
<html lang="{{ $locale = request()->route('locale') }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Traveler Reviews · {{ $tour->localized_name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f5f6f8] text-[#172b3d] antialiased">
    <header class="border-b border-white/10 bg-[#14283a] text-white">
        <div class="mx-auto max-w-6xl px-4 py-7 sm:px-6 sm:py-10">
            <a href="{{ route('tours.show', ['locale' => $locale, 'slug' => $tour->slug]) }}" class="text-sm text-white/60 hover:text-white">← {{ $locale === 'en' ? 'Back to tour' : 'Kembali ke tour' }}</a>
            <div class="mt-6 flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <div><p class="text-xs font-semibold uppercase tracking-[.22em] text-[#d7bc70]">{{ $locale === 'en' ? 'Traveler reviews' : 'Ulasan traveler' }}</p><h1 class="mt-2 text-2xl font-semibold sm:text-3xl">{{ $tour->localized_name }}</h1></div>
                <div class="flex items-center gap-3 rounded-2xl border border-white/10 bg-white/5 px-4 py-3">
                    <span class="text-3xl font-semibold text-[#e1c978]">{{ $averageRating !== null ? number_format((float) $averageRating, 1) : '—' }}</span>
                    <div><div class="text-xl tracking-wide text-[#e1c978]" aria-label="{{ $averageRating ? number_format((float) $averageRating, 1).' out of 5' : 'No rating yet' }}">{{ $averageRating !== null ? str_repeat('★', (int) round($averageRating)) : '☆☆☆☆☆' }}</div><p class="text-xs text-white/55">{{ number_format($totalReviews) }} {{ $locale === 'en' ? 'reviews' : 'ulasan' }}</p></div>
                </div>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-7 sm:px-6 sm:py-10">
        <section class="grid gap-5 rounded-2xl border border-slate-200 bg-white p-5 sm:grid-cols-[minmax(0,1fr)_240px] sm:p-7">
            <div class="space-y-3" aria-label="Rating distribution">
                @foreach (range(5, 1) as $star)
                    @php($count = $ratingDistribution[$star])
                    @php($percent = $totalReviews > 0 ? (int) round($count / $totalReviews * 100) : 0)
                    <div class="flex items-center gap-3 text-xs">
                        <span class="w-14 shrink-0 text-slate-600">{{ $star }} {{ $locale === 'en' ? 'stars' : 'bintang' }}</span>
                        <div class="h-2 flex-1 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-[#c9a84c]" style="width: {{ $percent }}%"></div></div>
                        <span class="w-10 text-right text-slate-500">{{ $count }}</span>
                    </div>
                @endforeach
            </div>
            <div class="flex flex-col justify-center rounded-xl bg-[#f8f7f2] p-4 text-sm text-slate-600">
                <p class="font-semibold text-[#172b3d]">{{ $locale === 'en' ? 'Real trips. Real experiences.' : 'Perjalanan nyata. Pengalaman nyata.' }}</p>
                <p class="mt-2 text-xs leading-5">{{ $locale === 'en' ? 'Reviews are shared by customers who received a one-time review link from our team.' : 'Ulasan dibagikan oleh pelanggan yang menerima link satu kali dari tim kami.' }}</p>
            </div>
        </section>

        @php($filters = ['all' => $locale === 'en' ? 'All' : 'Semua', '5' => '5 ★', '4' => '4 ★', '3' => '3 ★', '2' => '2 ★', '1' => '1 ★', 'with_photos' => $locale === 'en' ? 'With Photos' : 'Dengan Foto', 'with_videos' => $locale === 'en' ? 'With Videos' : 'Dengan Video'])
        <nav aria-label="Review filters" class="mt-6 flex gap-2 overflow-x-auto pb-2">
            @foreach ($filters as $value => $label)
                <a href="{{ route('tours.reviews', ['locale' => $locale, 'slug' => $tour->slug, 'filter' => $value]) }}" @class(['shrink-0 rounded-full border px-4 py-2 text-xs font-semibold transition', 'border-[#14283a] bg-[#14283a] text-white' => $filter === $value, 'border-slate-200 bg-white text-slate-600 hover:border-[#c9a84c]' => $filter !== $value])>{{ $label }}</a>
            @endforeach
        </nav>

        @if (session('helpfulStatus'))
            <p role="status" class="mt-3 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('helpfulStatus') }}</p>
        @endif

        <section class="mt-4 space-y-4">
            @forelse ($reviews as $review)
                <article class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="grid h-11 w-11 place-items-center rounded-full bg-[#edf1f4] font-semibold text-[#456074]">{{ strtoupper(mb_substr($review->customer?->name ?? 'T', 0, 1)) }}</div>
                            <div><p class="font-semibold">{{ $review->customer?->name ?? ($locale === 'en' ? 'Traveler' : 'Traveler') }}</p><p class="mt-0.5 text-xs text-slate-500">{{ $review->customer?->country }}@if($review->customer?->country) · @endif{{ $review->created_at?->locale($locale)->translatedFormat('d M Y') }}</p></div>
                        </div>
                        <div class="text-right"><p class="tracking-wider text-[#b3913f]" aria-label="{{ $review->rating }} out of 5 stars">{{ str_repeat('★', $review->rating) }}<span class="text-slate-200">{{ str_repeat('★', 5 - $review->rating) }}</span></p><p class="mt-1 text-xs text-slate-500">{{ $review->rating }}/5</p></div>
                    </div>
                    <p class="mt-5 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $review->comment }}</p>

                    @if ($review->media->isNotEmpty())
                        <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4">
                            @foreach ($review->media as $media)
                                @if ($media->type === 'image')
                                    <button type="button" data-lightbox-src="{{ $media->url }}" aria-label="{{ $locale === 'en' ? 'Open review photo' : 'Buka foto ulasan' }}" class="overflow-hidden rounded-xl border border-slate-200 bg-slate-50 text-left">
                                        <img src="{{ $media->url }}" alt="{{ $locale === 'en' ? 'Customer review photo' : 'Foto ulasan pelanggan' }}" loading="lazy" class="aspect-square w-full object-cover transition hover:scale-[1.02]">
                                    </button>
                                @else
                                    <video controls preload="none" poster="{{ $media->thumbnail_url }}" class="aspect-square w-full rounded-xl border border-slate-200 bg-black object-cover" aria-label="{{ $locale === 'en' ? 'Customer review video' : 'Video ulasan pelanggan' }}">
                                        <source src="{{ $media->url }}" type="video/mp4">
                                        {{ $locale === 'en' ? 'Your browser does not support video playback.' : 'Browser Anda tidak mendukung pemutaran video.' }}
                                    </video>
                                @endif
                            @endforeach
                        </div>
                    @endif

                    <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4">
                        <p class="text-xs text-slate-500">{{ $locale === 'en' ? 'Was this helpful?' : 'Apakah ulasan ini membantu?' }}</p>
                        <form method="POST" action="{{ route('customer-reviews.helpful', $review) }}">
                            @csrf
                            <button type="submit" class="rounded-full border border-slate-200 px-3.5 py-2 text-xs font-semibold text-slate-600 hover:border-[#c9a84c] hover:text-[#755d27]">👍 {{ $locale === 'en' ? 'Helpful' : 'Membantu' }} · {{ number_format($review->helpful_votes_count) }}</button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-5 py-14 text-center">
                    <p class="text-lg font-semibold">{{ $locale === 'en' ? 'No reviews match this filter yet.' : 'Belum ada ulasan untuk filter ini.' }}</p>
                    <p class="mt-2 text-sm text-slate-500">{{ $locale === 'en' ? 'Try another filter or check back soon.' : 'Coba filter lain atau kunjungi kembali nanti.' }}</p>
                </div>
            @endforelse
        </section>
        <div class="mt-6">{{ $reviews->links() }}</div>
    </main>

    <dialog id="review-lightbox" class="m-auto max-h-[92vh] max-w-[94vw] rounded-xl bg-transparent p-0 backdrop:bg-black/85">
        <button type="button" data-lightbox-close class="absolute right-2 top-2 z-10 rounded-full bg-black/60 px-3 py-2 text-sm font-semibold text-white">Close</button>
        <img id="review-lightbox-image" src="" alt="Customer review photo enlarged" class="max-h-[92vh] max-w-[94vw] rounded-xl object-contain">
    </dialog>
    <script>
        const lightbox = document.getElementById('review-lightbox');
        document.querySelectorAll('[data-lightbox-src]').forEach(button => button.addEventListener('click', () => {
            document.getElementById('review-lightbox-image').src = button.dataset.lightboxSrc;
            lightbox.showModal();
        }));
        document.querySelector('[data-lightbox-close]').addEventListener('click', () => lightbox.close());
        lightbox.addEventListener('click', event => { if (event.target === lightbox) lightbox.close(); });
        lightbox.addEventListener('close', () => { document.getElementById('review-lightbox-image').src = ''; });
    </script>
</body>
</html>
