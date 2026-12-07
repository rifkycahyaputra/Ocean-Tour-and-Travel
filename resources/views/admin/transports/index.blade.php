@extends('layout.admin')

@section('title', 'Manajemen Transportasi')

@section('content')
<div class="mx-auto max-w-7xl space-y-6 p-4 sm:p-6 lg:p-8">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#c9a84c]">Armada</p>
            <h1 class="mt-2 text-2xl font-bold text-[#1a2a3a]">Manajemen Transportasi</h1>
            <p class="mt-1 text-sm text-gray-500">Kelola kendaraan, tarif IDR/USD, dan ketersediaan.</p>
        </div>
        <a href="{{ route('admin.transports.create') }}" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-[#1a2a3a] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#243c54] focus:outline-none focus:ring-2 focus:ring-[#c9a84c] focus:ring-offset-2">
            <i class="fa-solid fa-plus" aria-hidden="true"></i><span>Tambah kendaraan</span>
        </a>
    </div>

    @if (session('status'))
        <div role="status" class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
    @endif
    @if (session('warning'))
        <div role="alert" class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">{{ session('warning') }}</div>
    @endif

    <form method="GET" action="{{ route('admin.transports.index') }}" class="grid gap-3 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-[minmax(220px,1fr)_180px_160px_auto_auto] lg:items-end">
        <div>
            <label for="transport-search" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-gray-600">Cari kendaraan</label>
            <input id="transport-search" name="q" type="search" value="{{ request('q') }}" placeholder="Nama atau slug" class="min-h-11 w-full rounded-lg border border-gray-300 px-3.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">
        </div>
        <div>
            <label for="transport-category" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-gray-600">Kategori</label>
            <select id="transport-category" name="category" class="min-h-11 w-full rounded-lg border border-gray-300 bg-white px-3 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">
                <option value="">Semua kategori</option>
                @foreach (\App\Models\Transport::CATEGORIES as $category)
                    <option value="{{ $category }}" @selected(request('category') === $category)>{{ str($category)->replace('_', ' ')->title() }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="transport-status" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-gray-600">Status</label>
            <select id="transport-status" name="status" class="min-h-11 w-full rounded-lg border border-gray-300 bg-white px-3 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">
                <option value="">Semua status</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
            </select>
        </div>
        <button type="submit" class="min-h-11 rounded-lg bg-[#c9a84c] px-5 text-sm font-semibold text-white transition hover:bg-[#b8943f] focus:outline-none focus:ring-2 focus:ring-[#1a2a3a] focus:ring-offset-2">Terapkan filter</button>
        <a href="{{ route('admin.transports.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg border border-gray-300 px-5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/50">Reset</a>
    </form>

    @if ($transports->isEmpty())
        <div class="rounded-2xl border border-dashed border-gray-300 bg-white px-6 py-14 text-center shadow-sm">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 text-gray-400"><i class="fa-solid fa-van-shuttle text-xl" aria-hidden="true"></i></div>
            <h2 class="mt-4 text-base font-semibold text-[#1a2a3a]">Belum ada kendaraan</h2>
            <p class="mt-1 text-sm text-gray-500">Tambahkan kendaraan untuk mulai menampilkan armada.</p>
            <a href="{{ route('admin.transports.create') }}" class="mt-5 inline-flex min-h-10 items-center rounded-lg bg-[#1a2a3a] px-4 text-sm font-semibold text-white hover:bg-[#243c54]">Tambah kendaraan</a>
        </div>
    @else
        {{-- Mobile cards keep actions and prices readable without horizontal scrolling. --}}
        <div class="space-y-3 md:hidden">
            @foreach ($transports as $transport)
                <article class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                    <div class="flex gap-3 p-4">
                        <img src="{{ $transport->image_url }}" alt="Foto {{ $transport->name }}" class="h-20 w-24 shrink-0 rounded-lg bg-gray-100 object-cover">
                        <div class="min-w-0 flex-1">
                            <h2 class="truncate font-semibold text-[#1a2a3a]">{{ $transport->name }}</h2>
                            <p class="mt-0.5 text-xs text-gray-500">{{ str($transport->category)->replace('_', ' ')->title() }} @if ($transport->seat_capacity !== null) · {{ $transport->seat_capacity }} kursi @endif · Urutan {{ $transport->sort_order }}</p>
                            <div class="mt-2 flex flex-wrap gap-2 text-xs">
                                <span class="rounded-full bg-gray-100 px-2.5 py-1 font-medium text-gray-700">IDR Rp {{ number_format((float) $transport->price_per_day, 0, ',', '.') }}</span>
                                @if($transport->price_usd !== null)
                                    <span class="rounded-full bg-green-50 px-2.5 py-1 font-medium text-green-800">USD ${{ number_format((float) $transport->price_usd, 2, '.', ',') }} · Available</span>
                                @else
                                    <span class="rounded-full bg-amber-50 px-2.5 py-1 font-medium text-amber-800">USD Not Set</span>
                                @endif
                            </div>
                            <div class="mt-2"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $transport->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">{{ $transport->is_active ? 'Active' : 'Inactive' }}</span></div>
                        </div>
                    </div>
                    <div class="flex items-center justify-end gap-2 border-t border-gray-100 bg-gray-50 px-4 py-3">
                        <a href="{{ route('admin.transports.edit', $transport) }}" class="inline-flex min-h-10 items-center gap-2 rounded-lg border border-gray-300 bg-white px-3 text-sm font-medium text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/50"><i class="fa-solid fa-pen" aria-hidden="true"></i><span>Edit</span></a>
                        <form method="POST" action="{{ route('admin.transports.status', $transport) }}">@csrf @method('PATCH')<button type="submit" class="inline-flex min-h-10 items-center gap-2 rounded-lg border border-gray-300 bg-white px-3 text-sm font-medium text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/50">{{ $transport->is_active ? 'Set inactive' : 'Set active' }}</button></form>
                        <form method="POST" action="{{ route('admin.transports.destroy', $transport) }}" onsubmit="return confirm('Hapus kendaraan ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" aria-label="Hapus {{ $transport->name }}" class="inline-flex min-h-10 items-center gap-2 rounded-lg border border-red-200 bg-white px-3 text-sm font-medium text-red-700 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-300"><i class="fa-solid fa-trash" aria-hidden="true"></i><span>Hapus</span></button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="hidden overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm md:block">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1050px] text-left text-sm">
                    <caption class="sr-only">Daftar kendaraan, harga, dan status publikasi</caption>
                    <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                        <tr><th scope="col" class="px-4 py-3">Kendaraan</th><th scope="col" class="px-4 py-3">Kategori</th><th scope="col" class="px-4 py-3">Kapasitas</th><th scope="col" class="px-4 py-3">Harga IDR</th><th scope="col" class="px-4 py-3">Harga USD</th><th scope="col" class="px-4 py-3">Urutan</th><th scope="col" class="px-4 py-3">Status</th><th scope="col" class="px-4 py-3">Aksi</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($transports as $transport)
                            <tr class="align-middle hover:bg-gray-50/70">
                                <td class="px-4 py-3"><div class="flex items-center gap-3"><img src="{{ $transport->image_url }}" alt="Foto {{ $transport->name }}" class="h-12 w-16 shrink-0 rounded-lg bg-gray-100 object-cover"><div><p class="font-semibold text-[#1a2a3a]">{{ $transport->name }}</p><p class="mt-0.5 text-xs text-gray-500">{{ $transport->slug }}</p></div></div></td>
                                <td class="px-4 py-3">{{ str($transport->category)->replace('_', ' ')->title() }}</td>
                                <td class="px-4 py-3">{{ $transport->seat_capacity !== null ? $transport->seat_capacity.' kursi' : '—' }}</td>
                                <td class="whitespace-nowrap px-4 py-3 font-medium text-[#1a2a3a]">Rp {{ number_format((float) $transport->price_per_day, 0, ',', '.') }}</td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    @if ($transport->price_usd !== null)<span class="font-medium text-[#1a2a3a]">${{ number_format((float) $transport->price_usd, 2, '.', ',') }}</span><span class="ml-2 rounded-full bg-green-50 px-2 py-1 text-[11px] font-semibold text-green-800">Available</span>@else
                                        <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-800">Not Set</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center tabular-nums">{{ $transport->sort_order }}</td>
                                <td class="px-4 py-3"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $transport->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">{{ $transport->is_active ? 'Active' : 'Inactive' }}</span></td>
                                <td class="px-4 py-3"><div class="flex items-center gap-2"><a href="{{ route('admin.transports.edit', $transport) }}" aria-label="Edit {{ $transport->name }}" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/50"><i class="fa-solid fa-pen" aria-hidden="true"></i></a><form method="POST" action="{{ route('admin.transports.status', $transport) }}">@csrf @method('PATCH')<button type="submit" aria-label="Set {{ $transport->name }} {{ $transport->is_active ? 'inactive' : 'active' }}" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/50"><i class="fa-solid fa-power-off" aria-hidden="true"></i></button></form><form method="POST" action="{{ route('admin.transports.destroy', $transport) }}" onsubmit="return confirm('Hapus kendaraan ini?')">@csrf @method('DELETE')<button type="submit" aria-label="Hapus {{ $transport->name }}" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-red-200 text-red-700 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-300"><i class="fa-solid fa-trash" aria-hidden="true"></i></button></form></div></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="rounded-xl bg-white px-4 py-3 shadow-sm">{{ $transports->links() }}</div>
    @endif
</div>
@endsection
