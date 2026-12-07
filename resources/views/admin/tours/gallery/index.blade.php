@extends('layout.admin')

@section('title', 'Kelola Gallery')
@section('page-title', 'Kelola Gallery')

@section('content')
<div class="mx-auto flex max-w-6xl flex-col gap-6">
    <div>
        <a href="{{ route('admin.tours.index') }}" class="text-sm text-[#8a9aaa] hover:text-[#1a2a3a]">&larr; Kembali ke daftar tour</a>
        <h2 class="mt-3 text-xl font-semibold text-[#1a2a3a]">Gallery — {{ $tour->name }}</h2>
        <p class="mt-1 text-sm text-[#1a2a3a]/55">Gambar utama tour tidak berubah saat gallery dikelola.</p>
    </div>

    @if (session('status'))
        <div role="status" class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
    @endif
    @if (session('warning'))
        <div role="alert" class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">{{ session('warning') }}</div>
    @endif
    @if ($errors->any())
        <div role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <p class="font-semibold">Gallery belum berhasil disimpan:</p>
            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="rounded-xl border border-[#e5e7eb] bg-white p-5 sm:p-6">
        <h3 class="font-semibold text-[#1a2a3a]">Unggah foto</h3>
        <p class="mt-1 text-sm text-[#1a2a3a]/55">JPEG, JPG, PNG, atau WebP; maksimal 5 MB per foto dan 10 foto per unggahan.</p>
        <p class="mt-1 text-xs text-[#1a2a3a]/45">Batas gallery saat ini {{ $maximumImages }} foto mengikuti rentang kolom urutan pada database.</p>
        <form method="POST" action="{{ route('admin.tours.gallery.store', $tour) }}" enctype="multipart/form-data" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-end">
            @csrf
            <div class="min-w-0 flex-1">
                <label for="gallery-images" class="mb-1.5 block text-sm font-medium text-[#1a2a3a]">Pilih satu atau beberapa foto</label>
                <input id="gallery-images" name="images[]" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple required
                    class="block w-full rounded-lg border border-[#d9dee5] px-3 py-2 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-[#f1f3f6] file:px-3 file:py-1.5 file:text-sm file:font-medium file:text-[#1a2a3a]">
            </div>
            <button id="upload-submit" type="submit" class="rounded-lg bg-[#1a2a3a] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#243c54]">Unggah Foto</button>
        </form>
    </section>

    <section class="overflow-hidden rounded-xl border border-[#e5e7eb] bg-white">
        @if ($galleries->isEmpty())
            <div class="px-6 py-14 text-center">
                <i class="fa-regular fa-images text-3xl text-[#1a2a3a]/20"></i>
                <h3 class="mt-4 font-semibold text-[#1a2a3a]">Belum ada foto gallery</h3>
                <p class="mt-1 text-sm text-[#1a2a3a]/55">Foto paket akan tampil di halaman detail publik setelah diunggah.</p>
            </div>
        @else
            <form id="gallery-order-form" method="POST" action="{{ route('admin.tours.gallery.order', $tour) }}">
                @csrf
                @method('PUT')
                <div class="flex flex-col gap-4 border-b border-[#edf0f3] px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="font-semibold text-[#1a2a3a]">Foto gallery ({{ $galleries->count() }})</h3>
                        <p class="mt-1 text-xs text-[#1a2a3a]/50">Gunakan tombol naik/turun, lalu simpan urutan.</p>
                    </div>
                    <button type="submit" class="rounded-lg border border-[#c9a84c] px-4 py-2 text-sm font-medium text-[#8a6b20] hover:bg-[#c9a84c]/10">Simpan Urutan</button>
                </div>
                <ol id="gallery-order-list" class="divide-y divide-[#edf0f3]">
                    @foreach ($galleries as $gallery)
                        <li class="gallery-order-item flex flex-col gap-4 px-5 py-4 sm:flex-row sm:items-center" data-gallery-id="{{ $gallery->id }}">
                            <input type="hidden" name="image_ids[]" value="{{ $gallery->id }}">
                            <img src="{{ $gallery->image_url }}" alt="{{ $gallery->caption ?? $tour->name }}" loading="lazy" class="h-24 w-full rounded-lg bg-gray-100 object-cover sm:h-20 sm:w-28">
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-[#1a2a3a]">{{ $gallery->caption ?: 'Foto '.$loop->iteration }}</p>
                                <p class="mt-1 text-xs text-[#1a2a3a]/45">Urutan {{ $loop->iteration }}</p>
                                <a href="{{ $gallery->image_url }}" target="_blank" rel="noopener noreferrer" class="mt-1 block break-all text-xs text-[#8a6b20] hover:underline">{{ $gallery->image_url }}</a>
                            </div>
                            <div class="flex items-center gap-2 sm:justify-end">
                                <button type="button" data-move="up" aria-label="Pindahkan ke atas" class="rounded-md border border-[#d9dee5] px-3 py-1.5 text-sm text-[#1a2a3a] hover:bg-gray-50">↑</button>
                                <button type="button" data-move="down" aria-label="Pindahkan ke bawah" class="rounded-md border border-[#d9dee5] px-3 py-1.5 text-sm text-[#1a2a3a] hover:bg-gray-50">↓</button>
                                <button type="submit" form="delete-gallery-{{ $gallery->id }}" class="rounded-md border border-red-200 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-50">Hapus</button>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </form>

            @foreach ($galleries as $gallery)
                <form method="POST" action="{{ route('admin.tours.gallery.caption', [$tour, $gallery]) }}" class="mx-5 my-4 rounded-lg border border-blue-200 bg-blue-50/50 p-4">
                    @csrf
                    @method('PATCH')
                    <p class="mb-3 text-sm font-semibold text-blue-950">Caption multilingual — {{ $gallery->image_url }}</p>
                    <label for="caption-{{ $gallery->id }}" class="mb-1 block text-xs font-medium text-[#1a2a3a]">Caption Indonesia</label>
                    <input id="caption-{{ $gallery->id }}" name="caption" value="{{ $gallery->caption }}" maxlength="200" class="mb-3 w-full rounded-lg border border-[#d9dee5] bg-white px-3 py-2 text-sm">
                    <label for="caption-en-{{ $gallery->id }}" class="mb-1 block text-xs font-medium text-blue-950">Caption English</label>
                    <input id="caption-en-{{ $gallery->id }}" name="caption_en" value="{{ $gallery->caption_en }}" maxlength="200" class="w-full rounded-lg border border-blue-200 bg-white px-3 py-2 text-sm">
                    <button type="submit" class="mt-3 rounded-md bg-[#1a2a3a] px-3 py-1.5 text-xs font-medium text-white">Simpan Caption</button>
                </form>
                <form id="delete-gallery-{{ $gallery->id }}" method="POST" action="{{ route('admin.tours.gallery.destroy', [$tour, $gallery]) }}" onsubmit="return confirm('Hapus foto gallery ini? Gambar utama tour tidak akan dihapus.')">
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach
        @endif
    </section>
</div>

<script>
    const orderForm = document.querySelector('#gallery-order-form');
    if (orderForm) {
        document.querySelectorAll('[data-move]').forEach((button) => {
            button.addEventListener('click', () => {
                const row = button.closest('.gallery-order-item');
                const list = row.parentElement;

                if (button.dataset.move === 'up' && row.previousElementSibling) {
                    list.insertBefore(row, row.previousElementSibling);
                } else if (button.dataset.move === 'down' && row.nextElementSibling) {
                    list.insertBefore(row.nextElementSibling, row);
                }
            });
        });

        orderForm.addEventListener('submit', (event) => {
            const button = event.currentTarget.querySelector('button[type="submit"]');
            button.disabled = true;
            button.textContent = 'Menyimpan...';
        });
    }

        document.querySelector('#upload-submit').form.addEventListener('submit', (event) => {
            const button = document.querySelector('#upload-submit');
            button.disabled = true;
            button.textContent = 'Mengunggah...';
        });
</script>
@endsection
