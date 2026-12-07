@extends('layout.admin')

@section('title', 'Kelola Itinerary')
@section('page-title', 'Kelola Itinerary')

@section('content')
<div class="mx-auto flex max-w-6xl flex-col gap-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <a href="{{ route('admin.tours.index') }}" class="text-sm text-[#8a9aaa] hover:text-[#1a2a3a]">&larr; Kembali ke daftar tour</a>
            <h2 class="mt-3 text-xl font-semibold text-[#1a2a3a]">Itinerary — {{ $tour->name }}</h2>
            <p class="mt-1 text-sm text-[#1a2a3a]/55">Aktivitas dikelompokkan berdasarkan hari perjalanan.</p>
        </div>
        <a href="{{ route('admin.tours.itinerary.create', $tour) }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#1a2a3a] px-4 py-2.5 text-sm font-medium text-white hover:bg-[#243c54]">
            <i class="fa-solid fa-plus"></i>
            Tambah Aktivitas
        </a>
    </div>

    @if ($itinerariesByDay->isEmpty())
        <div class="rounded-xl border border-[#e5e7eb] bg-white px-6 py-16 text-center">
            <i class="fa-solid fa-route text-3xl text-[#1a2a3a]/20"></i>
            <h3 class="mt-4 font-semibold text-[#1a2a3a]">Belum ada itinerary</h3>
            <p class="mt-1 text-sm text-[#1a2a3a]/55">Tambahkan aktivitas perjalanan pertama untuk tour ini.</p>
            <a href="{{ route('admin.tours.itinerary.create', $tour) }}" class="mt-5 inline-flex rounded-lg bg-[#c9a84c] px-4 py-2 text-sm font-medium text-white hover:bg-[#b8943f]">Tambah Aktivitas</a>
        </div>
    @else
        <div class="flex flex-col gap-5">
            @foreach ($itinerariesByDay as $dayNumber => $activities)
                <section class="overflow-hidden rounded-xl border border-[#e5e7eb] bg-white">
                    <header class="border-b border-[#edf0f3] bg-[#f8f9fb] px-5 py-4">
                        <h3 class="font-semibold text-[#1a2a3a]">Hari {{ $dayNumber }}</h3>
                    </header>
                    <div class="divide-y divide-[#edf0f3]">
                        @foreach ($activities as $itinerary)
                            <article class="flex flex-col gap-4 px-5 py-5 sm:flex-row sm:items-start sm:justify-between">
                                <div class="min-w-0">
                                    <h4 class="font-semibold text-[#1a2a3a]">{{ $itinerary->title }}</h4>
                                    @if ($itinerary->description)
                                        <p class="mt-2 whitespace-pre-line text-sm leading-6 text-[#1a2a3a]/65">{{ $itinerary->description }}</p>
                                    @else
                                        <p class="mt-2 text-sm italic text-[#1a2a3a]/40">Tidak ada deskripsi.</p>
                                    @endif
                                </div>
                                <div class="flex shrink-0 gap-2 sm:justify-end">
                                    <a href="{{ route('admin.tours.itinerary.edit', [$tour, $itinerary]) }}" class="rounded-md border border-[#d9dee5] px-3 py-1.5 text-xs font-medium text-[#1a2a3a] hover:bg-gray-50">Edit</a>
                                    <form method="POST" action="{{ route('admin.tours.itinerary.destroy', [$tour, $itinerary]) }}" onsubmit="return confirm('Hapus aktivitas itinerary ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-md border border-red-200 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-50">Hapus</button>
                                    </form>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>
        <p class="text-xs text-[#1a2a3a]/45">Urutan hari memakai kolom hari. Urutan aktivitas dalam hari mengikuti urutan pencatatan; skema belum menyediakan kolom pengurutan manual.</p>
    @endif
</div>
@endsection
