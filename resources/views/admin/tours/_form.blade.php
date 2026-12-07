<form method="POST" action="{{ $action }}" class="rounded-xl border border-[#e5e7eb] bg-white p-5 sm:p-7">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    @if ($errors->any())
        <div role="alert" class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <p class="font-semibold">Periksa kembali isian berikut:</p>
            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div>
            <label for="name" class="mb-1.5 block text-sm font-medium text-[#1a2a3a]">Nama tour <span class="text-red-600">*</span></label>
            <input id="name" name="name" value="{{ old('name', $tour->name) }}" required maxlength="200"
                class="w-full rounded-lg border border-[#d9dee5] px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">
            @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="rounded-lg border border-blue-200 bg-blue-50/50 p-3">
            <label for="name_en" class="mb-1.5 block text-sm font-medium text-blue-950">Tour name — English</label>
            <input id="name_en" name="name_en" value="{{ old('name_en', $tour->name_en) }}" maxlength="200"
                class="w-full rounded-lg border border-blue-200 bg-white px-3.5 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            <p class="mt-1 text-xs text-blue-900/70">Wajib diisi agar paket memiliki judul English.</p>
            @error('name_en')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="slug" class="mb-1.5 block text-sm font-medium text-[#1a2a3a]">Slug URL <span class="text-red-600">*</span></label>
            <input id="slug" name="slug" value="{{ old('slug', $tour->slug) }}" required maxlength="220" pattern="[a-z0-9]+(-[a-z0-9]+)*" placeholder="contoh: bali-volcano-tour"
                class="w-full rounded-lg border border-[#d9dee5] px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">
            @error('slug')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="destination" class="mb-1.5 block text-sm font-medium text-[#1a2a3a]">Destinasi <span class="text-red-600">*</span></label>
            <select id="destination" name="destination" required class="w-full rounded-lg border border-[#d9dee5] bg-white px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">
                @foreach (['bali' => 'Bali', 'lombok' => 'Lombok', 'gili' => 'Gili'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('destination', $tour->destination) === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('destination')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="duration" class="mb-1.5 block text-sm font-medium text-[#1a2a3a]">Durasi <span class="text-red-600">*</span></label>
            <input id="duration" name="duration" value="{{ old('duration', $tour->duration) }}" required maxlength="50" placeholder="contoh: 1 Day, 3D2N"
                class="w-full rounded-lg border border-[#d9dee5] px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">
            @error('duration')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="rounded-lg border border-blue-200 bg-blue-50/50 p-3">
            <label for="duration_en" class="mb-1.5 block text-sm font-medium text-blue-950">Duration — English</label>
            <input id="duration_en" name="duration_en" value="{{ old('duration_en', $tour->duration_en) }}" maxlength="50"
                class="w-full rounded-lg border border-blue-200 bg-white px-3.5 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            @error('duration_en')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="md:col-span-2">
            <label for="short_description" class="mb-1.5 block text-sm font-medium text-[#1a2a3a]">Deskripsi singkat <span class="text-red-600">*</span></label>
            <textarea id="short_description" name="short_description" required maxlength="500" rows="2" class="w-full rounded-lg border border-[#d9dee5] px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">{{ old('short_description', $tour->short_description) }}</textarea>
            @error('short_description')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="md:col-span-2 rounded-lg border border-blue-200 bg-blue-50/50 p-3">
            <label for="short_description_en" class="mb-1.5 block text-sm font-medium text-blue-950">Short description — English</label>
            <textarea id="short_description_en" name="short_description_en" maxlength="500" rows="2" class="w-full rounded-lg border border-blue-200 bg-white px-3.5 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">{{ old('short_description_en', $tour->short_description_en) }}</textarea>
            @error('short_description_en')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="md:col-span-2">
            <label for="description" class="mb-1.5 block text-sm font-medium text-[#1a2a3a]">Deskripsi lengkap</label>
            <textarea id="description" name="description" rows="5" class="w-full rounded-lg border border-[#d9dee5] px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">{{ old('description', $tour->description) }}</textarea>
            @error('description')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="md:col-span-2 rounded-lg border border-blue-200 bg-blue-50/50 p-3">
            <label for="description_en" class="mb-1.5 block text-sm font-medium text-blue-950">Full description — English</label>
            <textarea id="description_en" name="description_en" rows="5" class="w-full rounded-lg border border-blue-200 bg-white px-3.5 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">{{ old('description_en', $tour->description_en) }}</textarea>
            @error('description_en')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="md:col-span-2">
            <label for="image_url" class="mb-1.5 block text-sm font-medium text-[#1a2a3a]">URL gambar utama <span class="text-red-600">*</span></label>
            <input id="image_url" name="image_url" type="url" value="{{ old('image_url', $tour->image_url) }}" required maxlength="500" placeholder="https://..."
                class="w-full rounded-lg border border-[#d9dee5] px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">
            @error('image_url')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="max_pax" class="mb-1.5 block text-sm font-medium text-[#1a2a3a]">Maksimum peserta <span class="text-red-600">*</span></label>
            <input id="max_pax" name="max_pax" type="number" min="1" max="127" step="1" value="{{ old('max_pax', $tour->max_pax) }}" required
                class="w-full rounded-lg border border-[#d9dee5] px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">
            @error('max_pax')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="badge" class="mb-1.5 block text-sm font-medium text-[#1a2a3a]">Badge</label>
            <input id="badge" name="badge" value="{{ old('badge', $tour->badge) }}" maxlength="50" placeholder="contoh: Best Seller"
                class="w-full rounded-lg border border-[#d9dee5] px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">
            @error('badge')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="rounded-lg border border-blue-200 bg-blue-50/50 p-3">
            <label for="badge_en" class="mb-1.5 block text-sm font-medium text-blue-950">Badge — English</label>
            <input id="badge_en" name="badge_en" value="{{ old('badge_en', $tour->badge_en) }}" maxlength="50"
                class="w-full rounded-lg border border-blue-200 bg-white px-3.5 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            @error('badge_en')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="md:col-span-2">
            <label for="includes" class="mb-1.5 block text-sm font-medium text-[#1a2a3a]">Termasuk <span class="text-red-600">*</span></label>
            <input id="includes" name="includes" value="{{ old('includes', $tour->includes) }}" required maxlength="500" placeholder="Pisahkan item dengan koma, contoh: Hotel, Makan, Guide"
                class="w-full rounded-lg border border-[#d9dee5] px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">
            @error('includes')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="md:col-span-2 rounded-lg border border-blue-200 bg-blue-50/50 p-3">
            <label for="includes_en" class="mb-1.5 block text-sm font-medium text-blue-950">Included facilities — English</label>
            <input id="includes_en" name="includes_en" value="{{ old('includes_en', $tour->includes_en) }}" maxlength="500" placeholder="Separate items with commas"
                class="w-full rounded-lg border border-blue-200 bg-white px-3.5 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            @error('includes_en')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="md:col-span-2">
            <label for="excludes" class="mb-1.5 block text-sm font-medium text-[#1a2a3a]">Tidak termasuk</label>
            <input id="excludes" name="excludes" value="{{ old('excludes', $tour->excludes) }}" maxlength="500" placeholder="Pisahkan item dengan koma"
                class="w-full rounded-lg border border-[#d9dee5] px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">
            @error('excludes')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="md:col-span-2 rounded-lg border border-blue-200 bg-blue-50/50 p-3">
            <label for="excludes_en" class="mb-1.5 block text-sm font-medium text-blue-950">Excluded facilities — English</label>
            <input id="excludes_en" name="excludes_en" value="{{ old('excludes_en', $tour->excludes_en) }}" maxlength="500" placeholder="Separate items with commas"
                class="w-full rounded-lg border border-blue-200 bg-white px-3.5 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            @error('excludes_en')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="rating" class="mb-1.5 block text-sm font-medium text-[#1a2a3a]">Rating tampilan (0–5) <span class="text-red-600">*</span></label>
            <input id="rating" name="rating" type="number" min="0" max="5" step="0.1" value="{{ old('rating', $tour->rating) }}" required
                class="w-full rounded-lg border border-[#d9dee5] px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">
            @error('rating')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="is_active" class="mb-1.5 block text-sm font-medium text-[#1a2a3a]">Status <span class="text-red-600">*</span></label>
            <select id="is_active" name="is_active" required class="w-full rounded-lg border border-[#d9dee5] bg-white px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">
                <option value="1" @selected((string) old('is_active', (int) $tour->is_active) === '1')>Aktif</option>
                <option value="0" @selected((string) old('is_active', (int) $tour->is_active) === '0')>Nonaktif</option>
            </select>
            @error('is_active')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <p class="mt-6 rounded-lg bg-amber-50 px-4 py-3 text-xs leading-5 text-amber-900">Harga tidak diubah di form ini. Tour baru disiapkan nonaktif; harga publik tetap dikelola terpisah per kategori WNI/WNA.</p>

    <div class="mt-6 flex flex-col-reverse gap-3 border-t border-[#edf0f3] pt-5 sm:flex-row sm:justify-end">
        <a href="{{ route('admin.tours.index') }}" class="rounded-lg border border-[#d9dee5] px-5 py-2.5 text-center text-sm font-medium text-[#1a2a3a] hover:bg-gray-50">Batal</a>
        <button type="submit" class="rounded-lg bg-[#1a2a3a] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#243c54]">{{ $submitLabel }}</button>
    </div>
</form>
