@extends('layout.admin')

@section('title', 'Kelola Harga Tour')
@section('page-title', 'Kelola Harga Tour')

@section('content')
<div class="mx-auto flex max-w-5xl flex-col gap-6">
    <div>
        <a href="{{ route('admin.tours.index') }}" class="text-sm text-[#8a9aaa] hover:text-[#1a2a3a]">&larr; Kembali ke daftar tour</a>
        <h2 class="mt-3 text-xl font-semibold text-[#1a2a3a]">Harga WNI/WNA — {{ $tour->name }}</h2>
        <p class="mt-1 text-sm text-[#1a2a3a]/55">WNI menggunakan IDR. WNA menggunakan USD yang dimasukkan manual oleh Admin. Harga kosong berarti belum tersedia.</p>
        @unless ($tour->is_active)
            <p class="mt-3 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">Tour ini nonaktif. Mengisi harga tidak akan mengaktifkan tour atau membuatnya dapat dipesan.</p>
        @endunless
    </div>

    @if ($errors->any())
        <div role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <p class="font-semibold">Periksa kembali isian harga:</p>
            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.tours.pricing.update', $tour) }}" class="flex flex-col gap-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
            @php($wniPrice = $prices->get('wni'))
            <section class="rounded-xl border border-[#e5e7eb] bg-white p-5 sm:p-6">
                <div class="flex items-center justify-between gap-3">
                    <h3 class="font-semibold text-[#1a2a3a]">WNI — Warga Negara Indonesia · IDR</h3>
                    @if ($wniPrice?->amount !== null)
                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">Harga tersedia</span>
                    @else
                        <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">Harga belum tersedia</span>
                    @endif
                </div>
                <div class="mt-5 space-y-4">
                    <div>
                        <label for="wni-amount" class="mb-1.5 block text-sm font-medium text-[#1a2a3a]">Sale price (IDR)</label>
                        <div class="flex overflow-hidden rounded-lg border border-[#d9dee5]"><span class="flex items-center bg-gray-50 px-3 text-sm text-gray-500">Rp</span><input id="wni-amount" name="prices[wni][amount]" type="number" min="0.01" max="9999999999.99" step="0.01" value="{{ old('prices.wni.amount', $wniPrice?->amount) }}" inputmode="decimal" placeholder="Kosongkan untuk menghapus harga WNI" class="min-w-0 flex-1 border-0 px-3 py-2.5 text-sm focus:outline-none focus:ring-0"></div>
                        @error('prices.wni.amount')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="wni-original" class="mb-1.5 block text-sm font-medium text-[#1a2a3a]">Original price (IDR, optional)</label>
                        <div class="flex overflow-hidden rounded-lg border border-[#d9dee5]"><span class="flex items-center bg-gray-50 px-3 text-sm text-gray-500">Rp</span><input id="wni-original" name="prices[wni][original_amount]" type="number" min="0.01" max="9999999999.99" step="0.01" value="{{ old('prices.wni.original_amount', $wniPrice?->original_amount) }}" inputmode="decimal" placeholder="Opsional" class="min-w-0 flex-1 border-0 px-3 py-2.5 text-sm focus:outline-none focus:ring-0"></div>
                        @error('prices.wni.original_amount')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </section>

            @php($wnaPrice = $prices->get('wna'))
            <section class="rounded-xl border border-blue-200 bg-blue-50/50 p-5 sm:p-6">
                <div class="flex items-center justify-between gap-3">
                    <h3 class="font-semibold text-blue-950">WNA — Foreign Visitor · USD</h3>
                    @if ($wnaPrice?->amount_usd !== null)
                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">Price available</span>
                    @else
                        <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">Price on Request</span>
                    @endif
                </div>
                <p class="mt-2 text-xs text-blue-900/70">Masukkan harga USD secara manual. Tidak ada konversi kurs; nilai kosong berarti harga belum ditentukan.</p>
                <div class="mt-5 space-y-4">
                    <div>
                        <label for="wna-amount-usd" class="mb-1.5 block text-sm font-medium text-blue-950">Sale price (USD)</label>
                        <div class="flex overflow-hidden rounded-lg border border-blue-200"><span class="flex items-center bg-white px-3 text-sm text-gray-500">$</span><input id="wna-amount-usd" name="prices[wna][amount_usd]" type="number" min="0.01" max="9999999999.99" step="0.01" value="{{ old('prices.wna.amount_usd', $wnaPrice?->amount_usd) }}" inputmode="decimal" placeholder="Leave blank if not set" class="min-w-0 flex-1 border-0 px-3 py-2.5 text-sm focus:outline-none focus:ring-0"></div>
                        @error('prices.wna.amount_usd')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="wna-original-usd" class="mb-1.5 block text-sm font-medium text-blue-950">Original price (USD, optional)</label>
                        <div class="flex overflow-hidden rounded-lg border border-blue-200"><span class="flex items-center bg-white px-3 text-sm text-gray-500">$</span><input id="wna-original-usd" name="prices[wna][original_amount_usd]" type="number" min="0.01" max="9999999999.99" step="0.01" value="{{ old('prices.wna.original_amount_usd', $wnaPrice?->original_amount_usd) }}" inputmode="decimal" placeholder="Optional" class="min-w-0 flex-1 border-0 px-3 py-2.5 text-sm focus:outline-none focus:ring-0"></div>
                        @error('prices.wna.original_amount_usd')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </section>
        </div>

        <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">
            <a href="{{ route('admin.tours.index') }}" class="rounded-lg border border-[#d9dee5] px-5 py-2.5 text-center text-sm font-medium text-[#1a2a3a] hover:bg-gray-50">Kembali</a>
            <button type="submit" class="rounded-lg bg-[#1a2a3a] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#243c54]">Simpan Harga</button>
        </div>
    </form>
</div>
@endsection
