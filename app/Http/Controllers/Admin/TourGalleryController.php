<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use App\Models\TourGallery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class TourGalleryController extends Controller
{
    private const MAX_GALLERY_IMAGES = 128;

    public function index(Tour $tour): View
    {
        return view('admin.tours.gallery.index', [
            'tour' => $tour,
            'galleries' => $tour->galleries()->orderBy('sort_order')->orderBy('id')->get(),
            'maximumImages' => self::MAX_GALLERY_IMAGES,
        ]);
    }

    public function store(Request $request, Tour $tour): RedirectResponse
    {
        $validated = $request->validate([
            'images' => ['required', 'array', 'min:1', 'max:10'],
            'images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'images.max' => 'Maksimal 10 gambar dapat diunggah dalam satu proses.',
            'images.*.image' => 'Setiap file harus berupa gambar yang valid.',
            'images.*.mimes' => 'Format gambar yang diterima: JPEG, JPG, PNG, atau WebP.',
            'images.*.max' => 'Ukuran setiap gambar maksimal 5 MB.',
        ]);

        $images = $validated['images'];
        if ($tour->galleries()->count() + count($images) > self::MAX_GALLERY_IMAGES) {
            return back()->withInput()->withErrors([
                'images' => 'Gallery ini sudah mencapai batas 128 gambar yang didukung kolom urutan database.',
            ]);
        }

        $directory = 'tour-gallery/'.$tour->getKey();
        $storedPaths = [];

        try {
            foreach ($images as $image) {
                $path = $image->store($directory, 'public');
                if (! is_string($path) || $path === '') {
                    throw new RuntimeException('Filesystem did not return a stored image path.');
                }

                $storedPaths[] = $path;
                $imageUrl = Storage::disk('public')->url($path);
                if (strlen($imageUrl) > 500) {
                    throw new RuntimeException('Generated public image URL exceeds the database column length.');
                }
            }

            DB::transaction(function () use ($tour, $storedPaths): void {
                $lockedTour = Tour::query()->lockForUpdate()->findOrFail($tour->getKey());
                $existingGalleries = $lockedTour->galleries()
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get();

                if ($existingGalleries->count() + count($storedPaths) > self::MAX_GALLERY_IMAGES) {
                    throw new RuntimeException('Gallery capacity limited by the existing sort_order column has been reached.');
                }

                foreach ($existingGalleries as $index => $gallery) {
                    if ($gallery->sort_order !== $index) {
                        $gallery->update(['sort_order' => $index]);
                    }
                }

                foreach ($storedPaths as $index => $path) {
                    $lockedTour->galleries()->create([
                        'image_url' => Storage::disk('public')->url($path),
                        'caption' => null,
                        'sort_order' => $existingGalleries->count() + $index,
                    ]);
                }
            });
        } catch (Throwable $exception) {
            $cleanupSucceeded = $this->deleteStoredFiles($storedPaths);

            Log::error('Tour gallery upload failed; newly stored files were cleaned up where possible.', [
                'tour_id' => $tour->getKey(),
                'file_count' => count($storedPaths),
                'cleanup_succeeded' => $cleanupSucceeded,
                'exception' => $exception,
            ]);

            $message = $cleanupSucceeded
                ? 'Upload gagal disimpan. File baru yang sempat tersimpan sudah dibersihkan.'
                : 'Upload gagal dan sebagian file sementara tidak dapat dibersihkan. Kegagalan sudah dicatat untuk tindak lanjut.';

            return back()->withInput()->withErrors(['images' => $message]);
        }

        return redirect()
            ->route('admin.tours.gallery.index', $tour)
            ->with('status', count($storedPaths).' gambar berhasil diunggah.');
    }

    public function updateOrder(Request $request, Tour $tour): RedirectResponse
    {
        $currentIds = $tour->galleries()->orderBy('sort_order')->orderBy('id')->pluck('id')->all();
        $validated = $request->validate([
            'image_ids' => ['required', 'array', 'size:'.count($currentIds)],
            'image_ids.*' => ['required', 'integer', 'distinct'],
        ]);

        $submittedIds = array_map('intval', $validated['image_ids']);
        if (count($currentIds) > self::MAX_GALLERY_IMAGES || count(array_diff($currentIds, $submittedIds)) > 0 || count(array_diff($submittedIds, $currentIds)) > 0) {
            throw ValidationException::withMessages([
                'image_ids' => 'Daftar gambar tidak sesuai dengan gallery tour ini. Muat ulang halaman dan coba lagi.',
            ]);
        }

        DB::transaction(function () use ($tour, $submittedIds): void {
            $lockedTour = Tour::query()->lockForUpdate()->findOrFail($tour->getKey());
            $lockedIds = $lockedTour->galleries()->pluck('id')->map(fn ($id): int => (int) $id)->all();

            if (count($lockedIds) !== count($submittedIds) || count(array_diff($lockedIds, $submittedIds)) > 0) {
                throw ValidationException::withMessages([
                    'image_ids' => 'Gallery berubah sejak halaman dibuka. Muat ulang halaman sebelum menyimpan urutan.',
                ]);
            }

            foreach ($submittedIds as $sortOrder => $galleryId) {
                $lockedTour->galleries()->whereKey($galleryId)->update(['sort_order' => $sortOrder]);
            }
        });

        return redirect()
            ->route('admin.tours.gallery.index', $tour)
            ->with('status', 'Urutan gallery berhasil disimpan.');
    }

    public function updateCaption(Request $request, Tour $tour, TourGallery $gallery): RedirectResponse
    {
        $gallery = $tour->galleries()->whereKey($gallery->getKey())->firstOrFail();
        $validated = $request->validate([
            'caption' => ['sometimes', 'nullable', 'string', 'max:200'],
            'caption_en' => ['sometimes', 'nullable', 'string', 'max:200'],
        ]);

        $gallery->update($validated);

        return redirect()
            ->route('admin.tours.gallery.index', $tour)
            ->with('status', 'Caption ID/EN berhasil diperbarui.');
    }

    public function destroy(Tour $tour, TourGallery $gallery): RedirectResponse
    {
        $gallery = $tour->galleries()->whereKey($gallery->getKey())->firstOrFail();
        $storagePath = $this->managedStoragePath($tour, $gallery);
        $isTourMainImage = $tour->image_url === $gallery->image_url;

        DB::transaction(function () use ($tour, $gallery): void {
            $lockedTour = Tour::query()->lockForUpdate()->findOrFail($tour->getKey());
            $deleted = $lockedTour->galleries()->whereKey($gallery->getKey())->delete();

            if ($deleted !== 1) {
                throw new RuntimeException('Gallery record was not deleted.');
            }

            $remainingGalleries = $lockedTour->galleries()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            foreach ($remainingGalleries as $index => $remainingGallery) {
                if ($remainingGallery->sort_order !== $index) {
                    $remainingGallery->update(['sort_order' => $index]);
                }
            }
        });

        if ($storagePath !== null && ! $isTourMainImage) {
            try {
                if (! Storage::disk('public')->delete($storagePath)) {
                    throw new RuntimeException('Filesystem did not confirm deletion of the managed gallery file.');
                }
            } catch (Throwable $exception) {
                Log::warning('Gallery record was deleted but its managed file could not be removed.', [
                    'tour_id' => $tour->getKey(),
                    'gallery_id' => $gallery->getKey(),
                    'storage_path' => $storagePath,
                    'exception' => $exception,
                ]);

                return redirect()
                    ->route('admin.tours.gallery.index', $tour)
                    ->with('warning', 'Record gallery sudah dihapus, tetapi file lokal belum terhapus. Kegagalan sudah dicatat.');
            }
        }

        if ($isTourMainImage) {
            return redirect()
                ->route('admin.tours.gallery.index', $tour)
                ->with('status', 'Record gallery dihapus. File dipertahankan karena masih digunakan sebagai gambar utama tour.');
        }

        return redirect()
            ->route('admin.tours.gallery.index', $tour)
            ->with('status', 'Gambar gallery berhasil dihapus.');
    }

    private function managedStoragePath(Tour $tour, TourGallery $gallery): ?string
    {
        $directory = 'tour-gallery/'.$tour->getKey();
        $urlPrefix = rtrim(Storage::disk('public')->url($directory), '/').'/';

        if (! str_starts_with($gallery->image_url, $urlPrefix)) {
            return null;
        }

        $fileName = rawurldecode(substr($gallery->image_url, strlen($urlPrefix)));
        if ($fileName === '' || basename($fileName) !== $fileName || str_contains($fileName, '..')) {
            return null;
        }

        return $directory.'/'.$fileName;
    }

    /**
     * @param  array<int, string>  $paths
     */
    private function deleteStoredFiles(array $paths): bool
    {
        $cleanupSucceeded = true;

        foreach ($paths as $path) {
            try {
                if (! Storage::disk('public')->delete($path)) {
                    $cleanupSucceeded = false;
                }
            } catch (Throwable) {
                $cleanupSucceeded = false;
            }
        }

        return $cleanupSucceeded;
    }
}
