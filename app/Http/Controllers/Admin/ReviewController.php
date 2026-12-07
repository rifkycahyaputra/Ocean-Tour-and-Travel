<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Tour;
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
        ]);
        $search = trim($filters['q'] ?? '');

        $reviews = Review::query()
            ->select(['id', 'tour_id', 'customer_id', 'rating', 'comment', 'is_approved', 'created_at'])
            ->with([
                'tour:id,name,slug',
                'customer:id,name',
            ])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('comment', 'like', '%'.$search.'%')
                        ->orWhereHas('customer', fn (Builder $customerQuery) => $customerQuery->where('name', 'like', '%'.$search.'%'));
                });
            })
            ->when(isset($filters['tour_id']), fn (Builder $query) => $query->where('tour_id', $filters['tour_id']))
            ->when(isset($filters['rating']), fn (Builder $query) => $query->where('rating', $filters['rating']))
            ->when(isset($filters['status']), fn (Builder $query) => $query->where('is_approved', $filters['status'] === 'approved'))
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
            ],
        ]);
    }

    public function show(Review $review): View
    {
        $review->load([
            'tour:id,name,slug',
            'customer:id,name',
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
        $review->deleteOrFail();

        return redirect()
            ->route('admin.reviews.index')
            ->with('status', 'Review berhasil dihapus.');
    }
}
