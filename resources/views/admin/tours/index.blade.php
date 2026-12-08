@extends('layout.admin')

@section('title', 'Kelola Tour')
@section('page-title', 'Kelola Tour')

@section('content')
<div class="max-w-7xl mx-auto flex flex-col gap-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-semibold text-[#1a2a3a]">Paket Tour</h2>
            <p class="mt-1 text-sm text-[#1a2a3a]/55">Kelola informasi dan status paket tour.</p>
        </div>
        <a href="{{ route('admin.tours.create') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#1a2a3a] px-4 py-2.5 text-sm font-medium text-white hover:bg-[#243c54]">
            <i class="fa-solid fa-plus"></i>
            Tambah Tour
        </a>
    </div>

    @if (session('status'))
        <div role="status" class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
    @endif

    @if (session('reviewLinkUrl'))
        <section class="rounded-xl border border-[#c9a84c]/30 bg-[#fffdf6] p-4 sm:p-5">
            <p class="text-sm font-semibold text-[#1a2a3a]">Review link for {{ session('reviewLinkTourName') }}</p>
            <div class="mt-3 flex flex-col gap-2 sm:flex-row">
                <input id="new-review-link" type="text" readonly value="{{ session('reviewLinkUrl') }}" class="min-w-0 flex-1 rounded-lg border border-[#d9dee5] bg-white px-3 py-2.5 text-sm text-[#1a2a3a]">
                <button type="button" data-copy-review-link class="rounded-lg bg-[#1a2a3a] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#243c54]">Copy Link</button>
            </div>
            <p id="review-link-toast" role="status" aria-live="polite" class="mt-2 hidden text-sm text-emerald-700">Link copied.</p>
            <p class="mt-2 text-xs text-[#1a2a3a]/60">This link can submit one review. Anyone with the link can use it.</p>
        </section>
    @endif

    @error('delete')
        <div role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $message }}</div>
    @enderror

    <div class="rounded-xl border border-[#e5e7eb] bg-white p-4 sm:p-5">
        <form method="GET" action="{{ route('admin.tours.index') }}" class="flex flex-col gap-3 sm:flex-row">
            <label for="tour-search" class="sr-only">Cari tour</label>
            <input id="tour-search" name="q" type="search" value="{{ $search }}" placeholder="Cari nama, slug, atau destinasi..."
                class="min-w-0 flex-1 rounded-lg border border-[#d9dee5] px-4 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">
            <button type="submit" class="rounded-lg border border-[#1a2a3a] px-5 py-2.5 text-sm font-medium text-[#1a2a3a] hover:bg-[#1a2a3a] hover:text-white">Cari</button>
            @if ($search !== '')
                <a href="{{ route('admin.tours.index') }}" class="rounded-lg px-4 py-2.5 text-center text-sm text-[#1a2a3a]/65 hover:bg-gray-50">Reset</a>
            @endif
        </form>
    </div>

    <div class="overflow-hidden rounded-xl border border-[#e5e7eb] bg-white">
        @if ($tours->isEmpty())
            <div class="px-6 py-16 text-center">
                <i class="fa-solid fa-map-location-dot text-3xl text-[#1a2a3a]/20"></i>
                <h3 class="mt-4 font-semibold text-[#1a2a3a]">{{ $search !== '' ? 'Tour tidak ditemukan' : 'Belum ada paket tour' }}</h3>
                <p class="mt-1 text-sm text-[#1a2a3a]/55">{{ $search !== '' ? 'Coba kata kunci lain.' : 'Buat paket tour pertama untuk mulai mengelola katalog.' }}</p>
                @if ($search === '')
                    <a href="{{ route('admin.tours.create') }}" class="mt-5 inline-flex rounded-lg bg-[#c9a84c] px-4 py-2 text-sm font-medium text-white hover:bg-[#b8943f]">Tambah Tour</a>
                @endif
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px] text-left">
                    <thead class="bg-[#f8f9fb] text-xs uppercase tracking-wide text-[#1a2a3a]/55">
                        <tr>
                            <th class="px-5 py-4 font-semibold">Tour</th>
                            <th class="px-5 py-4 font-semibold">Destinasi</th>
                            <th class="px-5 py-4 font-semibold">Detail</th>
                            <th class="px-5 py-4 font-semibold">Relasi</th>
                            <th class="px-5 py-4 font-semibold">Status</th>
                            <th class="px-5 py-4 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#edf0f3]">
                        @foreach ($tours as $tour)
                            <tr class="align-top text-sm">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $tour->image_url }}" alt="" class="h-12 w-16 rounded-md object-cover" loading="lazy">
                                        <div class="min-w-0">
                                            <p class="font-semibold text-[#1a2a3a]">{{ $tour->name }}</p>
                                            <p class="mt-0.5 text-xs text-[#1a2a3a]/50">/{{ $tour->slug }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 capitalize text-[#1a2a3a]/75">{{ $tour->destination }}</td>
                                <td class="px-5 py-4 text-[#1a2a3a]/75">
                                    <p>{{ $tour->duration }}</p>
                                    <p class="mt-1 text-xs text-[#1a2a3a]/50">Maks. {{ $tour->max_pax }} peserta</p>
                                </td>
                                <td class="px-5 py-4 text-xs leading-5 text-[#1a2a3a]/65">
                                    <p>Harga: {{ $tour->prices_count }}</p>
                                    <p>Itinerary: {{ $tour->itineraries_count }}</p>
                                    <p>Gallery: {{ $tour->galleries_count }}</p>
                                    <p>Review: {{ $tour->reviews_count }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    @if ($tour->is_active)
                                        <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">Aktif</span>
                                    @else
                                        <span class="inline-flex rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex justify-end gap-2">
                                        <form method="POST" action="{{ route('admin.tours.review-links.store', $tour) }}">
                                            @csrf
                                            <button type="submit" class="whitespace-nowrap rounded-md border border-[#c9a84c] px-3 py-1.5 text-xs font-medium text-[#8a6b20] hover:bg-[#c9a84c]/10">Link Testimoni</button>
                                        </form>
                                        <a href="{{ route('admin.tours.pricing.edit', $tour) }}" class="rounded-md border border-[#c9a84c] px-3 py-1.5 text-xs font-medium text-[#8a6b20] hover:bg-[#c9a84c]/10">Harga</a>
                                        <a href="{{ route('admin.tours.itinerary.index', $tour) }}" class="rounded-md border border-[#d9dee5] px-3 py-1.5 text-xs font-medium text-[#1a2a3a] hover:bg-gray-50">Itinerary</a>
                                        <a href="{{ route('admin.tours.gallery.index', $tour) }}" class="rounded-md border border-[#d9dee5] px-3 py-1.5 text-xs font-medium text-[#1a2a3a] hover:bg-gray-50">Gallery</a>
                                        <a href="{{ route('admin.tours.edit', $tour) }}" class="rounded-md border border-[#d9dee5] px-3 py-1.5 text-xs font-medium text-[#1a2a3a] hover:bg-gray-50">Edit</a>
                                        <form method="POST" action="{{ route('admin.tours.status', $tour) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="is_active" value="{{ $tour->is_active ? 0 : 1 }}">
                                            <button type="submit" class="rounded-md border border-[#d9dee5] px-3 py-1.5 text-xs font-medium text-[#1a2a3a] hover:bg-gray-50">
                                                {{ $tour->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.tours.destroy', $tour) }}" onsubmit="return confirm('Hapus tour ini? Tour yang memiliki harga, itinerary, gallery, atau review tidak dapat dihapus.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-md border border-red-200 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-50">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-[#edf0f3] px-5 py-4">
                {{ $tours->links() }}
            </div>
        @endif
    </div>
</div>

@if (session('reviewLinkUrl'))
    <script>
        document.querySelector('[data-copy-review-link]')?.addEventListener('click', async () => {
            const link = document.getElementById('new-review-link');
            const toast = document.getElementById('review-link-toast');
            try {
                await navigator.clipboard.writeText(link.value);
            } catch (error) {
                link.select();
                document.execCommand('copy');
            }
            toast.classList.remove('hidden');
            window.setTimeout(() => toast.classList.add('hidden'), 3000);
        });
    </script>
@endif
@endsection
