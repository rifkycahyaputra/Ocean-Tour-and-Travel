@php
    $englishFeatures = old('features.en');
    $indonesianFeatures = old('features.id');
    $englishFeaturesValue = is_string($englishFeatures) ? $englishFeatures : implode("\n", data_get($transport->features, 'en', []));
    $indonesianFeaturesValue = is_string($indonesianFeatures) ? $indonesianFeatures : implode("\n", data_get($transport->features, 'id', []));
@endphp

<form id="transport-form" method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    @if ($errors->any())
        <div role="alert" class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="font-semibold">Periksa kembali isian berikut:</p>
            <ul class="mt-2 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <section aria-labelledby="vehicle-information-heading" class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-7">
        <div class="mb-6 border-b border-gray-100 pb-4">
            <h2 id="vehicle-information-heading" class="text-lg font-semibold text-[#1a2a3a]">A. Informasi Kendaraan</h2>
            <p class="mt-1 text-sm text-gray-500">Nama, kategori, kapasitas, dan informasi yang dilihat pelanggan.</p>
        </div>

        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700">Nama kendaraan <span class="text-red-600">*</span></label>
                <input id="name" name="name" value="{{ old('name', $transport->name) }}" required maxlength="200" autocomplete="off" class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">
                @error('name')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="slug" class="mb-1.5 block text-sm font-medium text-gray-700">Slug <span class="text-red-600">*</span></label>
                <input id="slug" name="slug" value="{{ old('slug', $transport->slug) }}" required maxlength="220" pattern="[A-Za-z0-9_-]+" aria-describedby="slug-help" class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">
                <p id="slug-help" class="mt-1 text-xs text-gray-500">Gunakan huruf, angka, tanda hubung, atau garis bawah.</p>
                @error('slug')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="category" class="mb-1.5 block text-sm font-medium text-gray-700">Kategori <span class="text-red-600">*</span></label>
                <select id="category" name="category" required class="w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">
                    <option value="">Pilih kategori</option>
                    @foreach (\App\Models\Transport::CATEGORIES as $category)
                        <option value="{{ $category }}" @selected(old('category', $transport->category) === $category)>{{ str($category)->replace('_', ' ')->title() }}</option>
                    @endforeach
                </select>
                @error('category')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="seat_capacity" class="mb-1.5 block text-sm font-medium text-gray-700">Kapasitas kursi <span class="font-normal text-gray-500">(opsional)</span></label>
                <input id="seat_capacity" name="seat_capacity" type="number" min="1" max="65535" value="{{ old('seat_capacity', $transport->seat_capacity) }}" aria-describedby="capacity-help" class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">
                <p id="capacity-help" class="mt-1 text-xs text-gray-500">Kosongkan jika kapasitas belum diketahui.</p>
                @error('seat_capacity')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="badge" class="mb-1.5 block text-sm font-medium text-gray-700">Badge <span class="font-normal text-gray-500">(opsional)</span></label>
                <select id="badge" name="badge" class="w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">
                    <option value="">Tanpa badge</option>
                    <option value="vip" @selected(old('badge', $transport->badge) === 'vip')>VIP</option>
                    <option value="tour_group" @selected(old('badge', $transport->badge) === 'tour_group')>Tour Group</option>
                </select>
                @error('badge')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="md:col-span-2">
                <label for="description_id" class="mb-1.5 block text-sm font-medium text-gray-700">Deskripsi Indonesia</label>
                <textarea id="description_id" name="description[id]" rows="3" maxlength="3000" class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">{{ old('description.id', data_get($transport->description, 'id')) }}</textarea>
                @error('description.id')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="md:col-span-2">
                <label for="description_en" class="mb-1.5 block text-sm font-medium text-gray-700">Deskripsi English</label>
                <textarea id="description_en" name="description[en]" rows="3" maxlength="3000" class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">{{ old('description.en', data_get($transport->description, 'en')) }}</textarea>
                @error('description.en')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="features_id" class="mb-1.5 block text-sm font-medium text-gray-700">Fasilitas Indonesia</label>
                <textarea id="features_id" name="features[id]" rows="4" aria-describedby="features-id-help" class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">{{ $indonesianFeaturesValue }}</textarea>
                <p id="features-id-help" class="mt-1 text-xs text-gray-500">Satu fasilitas per baris, contoh: AC, Driver.</p>
                @error('features.id')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="features_en" class="mb-1.5 block text-sm font-medium text-gray-700">Fasilitas English</label>
                <textarea id="features_en" name="features[en]" rows="4" aria-describedby="features-en-help" class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">{{ $englishFeaturesValue }}</textarea>
                <p id="features-en-help" class="mt-1 text-xs text-gray-500">One feature per line, e.g. Air conditioning, Driver.</p>
                @error('features.en')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>
    </section>

    <section aria-labelledby="transport-pricing-heading" class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-7">
        <div class="mb-6 border-b border-gray-100 pb-4">
            <h2 id="transport-pricing-heading" class="text-lg font-semibold text-[#1a2a3a]">B. Harga</h2>
            <p class="mt-1 text-sm text-gray-500">Tarif Full Day. Harga USD dimasukkan manual dan tidak dikonversi dari IDR.</p>
        </div>
        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label for="price_per_day" class="mb-1.5 block text-sm font-medium text-gray-700">Harga per hari (IDR) <span class="text-red-600">*</span></label>
                <div class="flex rounded-lg shadow-sm"><span class="inline-flex items-center rounded-l-lg border border-r-0 border-gray-300 bg-gray-50 px-3 text-sm font-medium text-gray-500">Rp</span><input id="price_per_day" name="price_per_day" type="number" min="0.01" step="0.01" value="{{ old('price_per_day', $transport->price_per_day) }}" required class="min-w-0 flex-1 rounded-r-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20"></div>
                @error('price_per_day')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="price_usd" class="mb-1.5 block text-sm font-medium text-gray-700">Harga per hari (USD) <span class="font-normal text-gray-500">(opsional)</span></label>
                <div class="flex rounded-lg shadow-sm"><span class="inline-flex items-center rounded-l-lg border border-r-0 border-gray-300 bg-gray-50 px-3 text-sm font-medium text-gray-500">$</span><input id="price_usd" name="price_usd" type="number" min="0" step="0.01" value="{{ old('price_usd', $transport->price_usd) }}" aria-describedby="price-usd-help" class="min-w-0 flex-1 rounded-r-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20"></div>
                <p id="price-usd-help" class="mt-1 text-xs text-gray-500">Masukkan tarif USD secara manual. Jika kosong, storefront English menampilkan “Price on Request”.</p>
                @error('price_usd')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>
    </section>

    <section aria-labelledby="transport-image-heading" class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-7">
        <div class="mb-6 border-b border-gray-100 pb-4">
            <h2 id="transport-image-heading" class="text-lg font-semibold text-[#1a2a3a]">C. Foto Kendaraan</h2>
            <p class="mt-1 text-sm text-gray-500">Pilih foto kendaraan yang sesuai. Format JPEG, PNG, atau WebP; maksimal 5 MB.</p>
        </div>
        <div class="grid gap-6 md:grid-cols-[minmax(0,1fr)_240px] md:items-start">
            <div>
                <label for="image" class="mb-1.5 block text-sm font-medium text-gray-700">{{ $transport->exists ? 'Ganti foto (opsional)' : 'Upload foto' }}{{ $transport->exists ? '' : ' *' }}</label>
                <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp" @required(!$transport->exists) aria-describedby="image-help" class="block w-full rounded-lg border border-gray-300 text-sm file:mr-4 file:border-0 file:bg-gray-50 file:px-4 file:py-2.5 file:text-sm file:font-medium file:text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/30">
                <p id="image-help" class="mt-1.5 text-xs text-gray-500">Foto saat ini tetap digunakan jika tidak memilih file baru.</p>
                @error('image')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <p class="mb-1.5 text-sm font-medium text-gray-700">{{ $transport->exists ? 'Preview foto' : 'Preview foto baru' }}</p>
                <img id="image-preview" src="{{ $transport->exists ? $transport->image_url : '' }}" alt="Preview foto {{ $transport->name ?: 'kendaraan' }}" @class(['hidden' => !$transport->exists, 'aspect-[4/3] w-full rounded-xl border border-gray-200 bg-gray-50 object-cover'])>
                <div id="image-preview-empty" @class(['flex aspect-[4/3] items-center justify-center rounded-xl border border-dashed border-gray-300 bg-gray-50 px-4 text-center text-sm text-gray-500' => !$transport->exists, 'hidden' => $transport->exists])>Preview foto akan muncul di sini.</div>
            </div>
        </div>
    </section>

    <section aria-labelledby="publication-heading" class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-7">
        <div class="mb-6 border-b border-gray-100 pb-4">
            <h2 id="publication-heading" class="text-lg font-semibold text-[#1a2a3a]">D. Publikasi</h2>
            <p class="mt-1 text-sm text-gray-500">Atur visibilitas kendaraan dan posisi urutannya.</p>
        </div>
        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label for="is_active" class="mb-1.5 block text-sm font-medium text-gray-700">Status kendaraan</label>
                <select id="is_active" name="is_active" required class="w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">
                    <option value="1" @selected((string) old('is_active', (int) $transport->is_active) === '1')>Active — tampil di storefront</option>
                    <option value="0" @selected((string) old('is_active', (int) $transport->is_active) === '0')>Inactive — disembunyikan</option>
                </select>
                @error('is_active')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="sort_order" class="mb-1.5 block text-sm font-medium text-gray-700">Urutan tampil</label>
                <input id="sort_order" name="sort_order" type="number" min="0" max="4294967295" value="{{ old('sort_order', $transport->sort_order) }}" required class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">
                @error('sort_order')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>
    </section>

    <div class="sticky bottom-0 z-10 -mx-4 flex flex-col-reverse gap-3 border-t border-gray-200 bg-white/95 p-4 backdrop-blur sm:static sm:mx-0 sm:flex-row sm:justify-end sm:rounded-xl sm:border-0 sm:bg-transparent sm:p-0 sm:backdrop-blur-none">
        <a href="{{ route('admin.transports.index') }}" class="rounded-lg border border-gray-300 px-5 py-2.5 text-center text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/40">Batal</a>
        <button type="submit" class="rounded-lg bg-[#1a2a3a] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#243c54] focus:outline-none focus:ring-2 focus:ring-[#c9a84c] focus:ring-offset-2">Simpan kendaraan</button>
    </div>
</form>

<script>
    (() => {
        const input = document.getElementById('image');
        const preview = document.getElementById('image-preview');
        const emptyState = document.getElementById('image-preview-empty');
        let objectUrl = null;

        input?.addEventListener('change', () => {
            const file = input.files?.[0];
            if (!file) return;

            if (objectUrl) URL.revokeObjectURL(objectUrl);
            objectUrl = URL.createObjectURL(file);
            preview.src = objectUrl;
            preview.classList.remove('hidden');
            emptyState.classList.add('hidden');
        });

        window.addEventListener('pagehide', () => {
            if (objectUrl) URL.revokeObjectURL(objectUrl);
        }, { once: true });
    })();
</script>
