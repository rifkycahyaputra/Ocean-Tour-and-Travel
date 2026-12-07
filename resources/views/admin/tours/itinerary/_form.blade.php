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

    <div class="space-y-5">
        <div>
            <label for="day_number" class="mb-1.5 block text-sm font-medium text-[#1a2a3a]">Hari perjalanan</label>
            <input id="day_number" name="day_number" type="number" min="1" max="127" step="1" required value="{{ old('day_number', $itinerary->day_number) }}"
                class="w-full rounded-lg border border-[#d9dee5] px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">
            @error('day_number')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="title" class="mb-1.5 block text-sm font-medium text-[#1a2a3a]">Judul aktivitas</label>
            <input id="title" name="title" type="text" maxlength="200" required value="{{ old('title', $itinerary->title) }}"
                class="w-full rounded-lg border border-[#d9dee5] px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">
            @error('title')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="description" class="mb-1.5 block text-sm font-medium text-[#1a2a3a]">Deskripsi <span class="font-normal text-[#1a2a3a]/45">(opsional)</span></label>
            <textarea id="description" name="description" rows="5" class="w-full rounded-lg border border-[#d9dee5] px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">{{ old('description', $itinerary->description) }}</textarea>
            @error('description')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <fieldset class="space-y-5 rounded-lg border border-blue-200 bg-blue-50/50 p-4">
            <legend class="px-2 text-sm font-semibold text-blue-950">English content</legend>
            <div>
                <label for="title_en" class="mb-1.5 block text-sm font-medium text-blue-950">Activity title — English</label>
                <input id="title_en" name="title_en" type="text" maxlength="200" value="{{ old('title_en', $itinerary->title_en) }}"
                    class="w-full rounded-lg border border-blue-200 bg-white px-3.5 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                @error('title_en')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="description_en" class="mb-1.5 block text-sm font-medium text-blue-950">Description — English <span class="font-normal text-blue-900/50">(optional)</span></label>
                <textarea id="description_en" name="description_en" rows="5" class="w-full rounded-lg border border-blue-200 bg-white px-3.5 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">{{ old('description_en', $itinerary->description_en) }}</textarea>
                @error('description_en')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
        </fieldset>
    </div>

    <div class="mt-6 flex flex-col-reverse justify-end gap-3 sm:flex-row">
        <a href="{{ route('admin.tours.itinerary.index', $tour) }}" class="rounded-lg border border-[#d9dee5] px-5 py-2.5 text-center text-sm font-medium text-[#1a2a3a] hover:bg-gray-50">Batal</a>
        <button type="submit" class="rounded-lg bg-[#1a2a3a] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#243c54]">{{ $submitLabel }}</button>
    </div>
</form>
