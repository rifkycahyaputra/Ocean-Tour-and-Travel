<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class TransportController extends Controller
{
    public function index(Request $request): View
    {
        $transports = Transport::query()
            ->when($request->filled('q'), function ($query) use ($request): void {
                $search = trim((string) $request->query('q'));
                $query->where(fn ($query) => $query->where('name', 'like', '%'.$search.'%')->orWhere('slug', 'like', '%'.$search.'%'));
            })
            ->when(in_array($request->query('category'), Transport::CATEGORIES, true), fn ($query) => $query->where('category', $request->query('category')))
            ->when(in_array($request->query('status'), ['active', 'inactive'], true), fn ($query) => $query->where('is_active', $request->query('status') === 'active'))
            ->orderBy('sort_order')->orderBy('id')->paginate(12)->withQueryString();

        return view('admin.transports.index', compact('transports'));
    }

    public function create(): View
    {
        return view('admin.transports.create', ['transport' => new Transport(['is_active' => false])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedData($request);
        $image = $validated['image']->store('transports', 'public');
        if (! is_string($image) || $image === '') {
            return back()->withInput()->withErrors(['image' => 'Gambar gagal disimpan. Silakan coba kembali.']);
        }

        try {
            $transport = Transport::create([...$validated, 'image' => $image]);
        } catch (Throwable $exception) {
            $this->cleanupImage($image, $exception);
            throw $exception;
        }

        return redirect()->route('admin.transports.edit', $transport)->with('status', 'Kendaraan berhasil ditambahkan.');
    }

    public function edit(Transport $transport): View
    {
        return view('admin.transports.edit', compact('transport'));
    }

    public function update(Request $request, Transport $transport): RedirectResponse
    {
        $validated = $this->validatedData($request, $transport);
        $newImage = isset($validated['image']) ? $validated['image']->store('transports', 'public') : null;
        if (isset($validated['image']) && (! is_string($newImage) || $newImage === '')) {
            return back()->withInput()->withErrors(['image' => 'Gambar gagal disimpan. Silakan coba kembali.']);
        }

        $oldImage = $transport->image;
        unset($validated['image']);
        if ($newImage !== null) {
            $validated['image'] = $newImage;
        }

        try {
            $transport->update($validated);
        } catch (Throwable $exception) {
            if ($newImage !== null) {
                $this->cleanupImage($newImage, $exception);
            }
            throw $exception;
        }

        if ($newImage !== null) {
            $this->deleteManagedImage($oldImage);
        }

        return redirect()->route('admin.transports.edit', $transport)->with('status', 'Data kendaraan berhasil diperbarui.');
    }

    public function updateStatus(Transport $transport): RedirectResponse
    {
        $transport->update(['is_active' => ! $transport->is_active]);

        return redirect()->route('admin.transports.index')->with('status', 'Status kendaraan berhasil diperbarui.');
    }

    public function destroy(Transport $transport): RedirectResponse
    {
        $image = $transport->image;
        $transport->delete();
        $this->deleteManagedImage($image);

        return redirect()->route('admin.transports.index')->with('status', 'Kendaraan berhasil dihapus.');
    }

    /** @return array<string, mixed> */
    private function validatedData(Request $request, ?Transport $transport = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'slug' => ['required', 'string', 'max:220', 'alpha_dash', Rule::unique('transports', 'slug')->ignore($transport?->id)],
            'category' => ['required', Rule::in(Transport::CATEGORIES)],
            'seat_capacity' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'price_per_day' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:9999999999.99'],
            'price_usd' => ['nullable', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999999.99'],
            'image' => [$transport ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'description.id' => ['nullable', 'string', 'max:3000'],
            'description.en' => ['nullable', 'string', 'max:3000'],
            'features.id' => ['nullable', 'string', 'max:3000'],
            'features.en' => ['nullable', 'string', 'max:3000'],
            'badge' => ['nullable', Rule::in(['vip', 'tour_group'])],
            'is_active' => ['required', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:4294967295'],
        ]);

        return $this->normalizeLocalizedFields($validated);
    }

    /** @param array<string, mixed> $validated
     * @return array<string, mixed>
     */
    private function normalizeLocalizedFields(array $validated): array
    {
        $validated['description'] ??= [];
        $validated['features'] ??= [];

        foreach (['id', 'en'] as $locale) {
            $validated['description'][$locale] = $validated['description'][$locale] ?? null;
            $validated['features'][$locale] = array_values(array_filter(array_map('trim', preg_split('/\R/', $validated['features'][$locale] ?? '') ?: []), fn (string $feature): bool => $feature !== ''));
        }

        return $validated;
    }

    private function deleteManagedImage(string $image): void
    {
        if (! str_starts_with($image, 'transports/') || basename($image) !== substr($image, strlen('transports/'))) {
            return;
        }

        try {
            Storage::disk('public')->delete($image);
        } catch (Throwable $exception) {
            Log::warning('Transport image could not be deleted after record update.', ['image' => $image, 'exception' => $exception]);
        }
    }

    private function cleanupImage(string $image, Throwable $exception): void
    {
        try {
            Storage::disk('public')->delete($image);
        } catch (Throwable $cleanupException) {
            Log::warning('New transport image cleanup failed.', ['image' => $image, 'exception' => $cleanupException]);
        }

        Log::error('Transport record persistence failed after image upload.', ['image' => $image, 'exception' => $exception]);
    }
}
