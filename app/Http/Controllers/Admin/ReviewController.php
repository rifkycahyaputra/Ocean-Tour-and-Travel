<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\ReviewMedia;
use App\Models\Tour;
use App\Services\ReviewMediaStorage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:150'],
            'tour_id' => ['nullable', 'integer', 'exists:tours,id'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'status' => ['nullable', 'in:approved,pending'],
            'media' => ['nullable', 'in:photos,videos,any'],
        ]);
        $search = trim($filters['q'] ?? '');
        $newReviewIds = Review::query()->whereNull('admin_seen_at')->orderBy('id')->limit(100)->pluck('id');
        $newReviewsCount = $newReviewIds->count();
        if ($newReviewIds->isNotEmpty()) {
            Review::query()->whereIn('id', $newReviewIds)->whereNull('admin_seen_at')->update(['admin_seen_at' => now()]);
        }

        $reviews = Review::query()
            ->select(['id', 'tour_id', 'customer_id', 'rating', 'comment', 'is_approved', 'created_at'])
            ->with([
                'tour:id,name,slug',
                'customer:id,name,country',
            ])
            ->withCount('media')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('comment', 'like', '%'.$search.'%')
                        ->orWhereHas('customer', fn (Builder $customerQuery) => $customerQuery
                            ->where('name', 'like', '%'.$search.'%')
                            ->orWhere('country', 'like', '%'.$search.'%'));
                });
            })
            ->when(isset($filters['tour_id']), fn (Builder $query) => $query->where('tour_id', $filters['tour_id']))
            ->when(isset($filters['rating']), fn (Builder $query) => $query->where('rating', $filters['rating']))
            ->when(isset($filters['status']), fn (Builder $query) => $query->where('is_approved', $filters['status'] === 'approved'))
            ->when(($filters['media'] ?? null) === 'photos', fn (Builder $query) => $query->whereHas('media', fn (Builder $media) => $media->where('type', 'image')))
            ->when(($filters['media'] ?? null) === 'videos', fn (Builder $query) => $query->whereHas('media', fn (Builder $media) => $media->where('type', 'video')))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.reviews.index', [
            'reviews' => $reviews,
            'tours' => Tour::query()->select(['id', 'name'])->orderBy('name')->get(),
            'filters' => [
                'q' => $search,
                'tour_id' => $filters['tour_id'] ?? '',
                'rating' => $filters['rating'] ?? '',
                'status' => $filters['status'] ?? '',
                'media' => $filters['media'] ?? '',
            ],
            'newReviewsCount' => $newReviewsCount,
        ]);
    }

    public function show(Review $review): View
    {
        $review->load([
            'tour:id,name,slug',
            'customer:id,name,country,email',
            'media',
            'customerReviewLink:id,tour_id,used_at',
        ]);

        return view('admin.reviews.show', ['review' => $review]);
    }

    public function updateApproval(Request $request, Review $review): RedirectResponse
    {
        $validated = $request->validate([
            'is_approved' => ['required', 'boolean'],
        ]);

        $review->forceFill(['is_approved' => (bool) $validated['is_approved']])->save();

        return redirect()
            ->route('admin.reviews.show', $review)
            ->with('status', $review->is_approved ? 'Review berhasil dipublikasikan.' : 'Review berhasil disembunyikan.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $media = $review->media()->get(['id', 'path', 'thumbnail_path']);
        if ($media->isNotEmpty()) {
            app(ReviewMediaStorage::class)->deleteStored($media->map(fn (ReviewMedia $item): array => [
                'path' => $item->path,
                'thumbnail_path' => $item->thumbnail_path,
            ])->all());
        }

        $review->deleteOrFail();

        return redirect()
            ->route('admin.reviews.index')
            ->with('status', 'Review berhasil dihapus.');
    }

    public function destroyMedia(Review $review, ReviewMedia $media): RedirectResponse
    {
        abort_unless($media->review_id === $review->id, 404);
        app(ReviewMediaStorage::class)->deleteStored([['path' => $media->path, 'thumbnail_path' => $media->thumbnail_path]]);
        $media->deleteOrFail();

        return redirect()->route('admin.reviews.show', $review)->with('status', 'Media review berhasil dihapus.');
    }
}
