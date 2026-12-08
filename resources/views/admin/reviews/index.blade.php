@extends('layout.admin')

@section('title', 'Review Management')
@section('page-title', 'Review Management')

@section('content')
<div class="mx-auto flex max-w-7xl flex-col gap-6">
    <div>
        <h2 class="text-xl font-semibold text-[#1a2a3a]">Review</h2>
        <p class="mt-1 text-sm text-[#1a2a3a]/55">Tinjau, publikasikan, atau hapus review pelanggan.</p>
    </div>

    @if ($newReviewsCount > 0)
        <div role="status" class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
            <span class="font-semibold">{{ $newReviewsCount }} review baru.</span> Review masuk dan langsung dipublikasikan.
        </div>
    @endif

    @if ($errors->any())
        <div role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="GET" action="{{ route('admin.reviews.index') }}" class="grid grid-cols-1 gap-3 rounded-xl border border-[#e5e7eb] bg-white p-4 sm:grid-cols-2 lg:grid-cols-6">
        <label class="sr-only" for="review-search">Cari nama reviewer atau komentar</label>
        <input id="review-search" name="q" type="search" value="{{ $filters['q'] }}" placeholder="Nama reviewer atau komentar"
            class="min-w-0 rounded-lg border border-[#d9dee5] px-3 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">
        <label class="sr-only" for="review-tour">Filter tour</label>
        <select id="review-tour" name="tour_id" class="rounded-lg border border-[#d9dee5] px-3 py-2.5 text-sm text-[#1a2a3a]">
            <option value="">Semua tour</option>
            @foreach ($tours as $tour)
                <option value="{{ $tour->id }}" @selected((string) $filters['tour_id'] === (string) $tour->id)>{{ $tour->name }}</option>
            @endforeach
        </select>
        <label class="sr-only" for="review-rating">Filter rating</label>
        <select id="review-rating" name="rating" class="rounded-lg border border-[#d9dee5] px-3 py-2.5 text-sm text-[#1a2a3a]">
            <option value="">Semua rating</option>
            @foreach (range(5, 1) as $rating)
                <option value="{{ $rating }}" @selected((string) $filters['rating'] === (string) $rating)>{{ $rating }} bintang</option>
            @endforeach
        </select>
        <label class="sr-only" for="review-status">Filter status publikasi</label>
        <select id="review-status" name="status" class="rounded-lg border border-[#d9dee5] px-3 py-2.5 text-sm text-[#1a2a3a]">
            <option value="">Semua status</option>
            <option value="approved" @selected($filters['status'] === 'approved')>Dipublikasikan</option>
            <option value="pending" @selected($filters['status'] === 'pending')>Menunggu moderasi</option>
        </select>
        <label class="sr-only" for="review-media">Filter media</label>
        <select id="review-media" name="media" class="rounded-lg border border-[#d9dee5] px-3 py-2.5 text-sm text-[#1a2a3a]">
            <option value="">Semua media</option>
            <option value="photos" @selected($filters['media'] === 'photos')>Dengan foto</option>
            <option value="videos" @selected($filters['media'] === 'videos')>Dengan video</option>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 rounded-lg bg-[#1a2a3a] px-4 py-2.5 text-sm font-medium text-white hover:bg-[#243c54]">Terapkan</button>
            @if (collect($filters)->contains(fn ($value) => $value !== '' && $value !== null))
                <a href="{{ route('admin.reviews.index') }}" class="rounded-lg px-3 py-2.5 text-sm text-[#1a2a3a]/65 hover:bg-gray-50">Reset</a>
            @endif
        </div>
    </form>

    <section class="overflow-hidden rounded-xl border border-[#e5e7eb] bg-white">
        @if ($reviews->isEmpty())
            <div class="px-6 py-16 text-center">
                <i class="fa-solid fa-star text-3xl text-[#1a2a3a]/20"></i>
                <h3 class="mt-4 font-semibold text-[#1a2a3a]">Review tidak ditemukan</h3>
                <p class="mt-1 text-sm text-[#1a2a3a]/55">Belum ada review yang sesuai dengan pencarian atau filter ini.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[950px] text-left">
                    <thead class="bg-[#f8f9fb] text-xs uppercase tracking-wide text-[#1a2a3a]/55">
                        <tr>
                            <th class="px-5 py-4 font-semibold">Reviewer</th>
                            <th class="px-5 py-4 font-semibold">Tour</th>
                            <th class="px-5 py-4 font-semibold">Rating</th>
                            <th class="px-5 py-4 font-semibold">Komentar</th>
                            <th class="px-5 py-4 font-semibold">Media</th>
                            <th class="px-5 py-4 font-semibold">Status</th>
                            <th class="px-5 py-4 font-semibold">Tanggal</th>
                            <th class="px-5 py-4 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#edf0f3]">
                        @foreach ($reviews as $review)
                            <tr class="align-top text-sm">
                                <td class="px-5 py-4 font-medium text-[#1a2a3a]">{{ $review->customer?->name ?? 'Pelanggan tidak tersedia' }}<span class="mt-1 block text-xs font-normal text-[#1a2a3a]/50">{{ $review->customer?->country }}</span></td>
                                <td class="px-5 py-4 text-[#1a2a3a]/70">{{ $review->tour?->name ?? 'Tour tidak tersedia' }}</td>
                                <td class="whitespace-nowrap px-5 py-4" aria-label="{{ $review->rating }} dari 5 bintang">
                                    <span class="text-[#c9a84c]">{{ str_repeat('★', max(0, min(5, $review->rating))) }}</span><span class="text-[#d9dee5]">{{ str_repeat('★', 5 - max(0, min(5, $review->rating))) }}</span>
                                    <span class="ml-1 text-xs text-[#1a2a3a]/55">{{ $review->rating }}/5</span>
                                </td>
                                <td class="max-w-xs px-5 py-4 text-[#1a2a3a]/65">{{ $review->comment ? \Illuminate\Support\Str::limit($review->comment, 120) : 'Tanpa komentar.' }}</td>
                                <td class="px-5 py-4 text-xs text-[#1a2a3a]/65">{{ $review->media_count }}</td>
                                <td class="px-5 py-4">
                                    @if ($review->is_approved)
                                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">Dipublikasikan</span>
                                    @else
                                        <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-700">Menunggu moderasi</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-xs text-[#1a2a3a]/65">{{ $review->created_at?->format('d M Y') ?? '—' }}</td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('admin.reviews.show', $review) }}" class="rounded-md border border-[#d9dee5] px-3 py-1.5 text-xs font-medium text-[#1a2a3a] hover:bg-gray-50">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-[#edf0f3] px-5 py-4">{{ $reviews->links() }}</div>
        @endif
    </section>
</div>
@endsection
