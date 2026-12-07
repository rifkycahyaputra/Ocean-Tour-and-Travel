<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use App\Models\TourGallery;
use App\Models\TourItinerary;
use App\Models\TourPrice;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class TourController extends Controller
{
    // ============================================================
    // INDEX — Tour Listing dengan Filter, Sort, Pagination
    // ============================================================
    public function index(Request $request)
    {
        $filter = $request->input('filter', 'all');
        $sort = $request->input('sort', 'newest');
        $search = $request->input('search', '');
        $per_page = 9;

        // Whitelist filter
        $allowed_filters = ['all', 'bali', 'lombok', 'gili'];
        if (! in_array(strtolower($filter), $allowed_filters)) {
            $filter = 'all';
        }

        // Whitelist sort
        $category = $this->activeCategory();
        $locale = $this->activeLocale();

        // Query builder
        $query = Tour::query()->select('tours.*')->active()
            ->with(['prices' => fn ($query) => $query->where('category', $category)])
            ->withCount(['reviews' => fn ($q) => $q->approved()]);

        if ($filter !== 'all') {
            $query->destination($filter);
        }

        if ($search !== '') {
            $this->applyLocalizedSearch($query, $search, $locale);
        }

        $this->applySort($query, $sort, $category, $locale);

        $total_tours = $query->count();
        $tours = $query->paginate($per_page)->appends($request->query());
        $featuredTours = Tour::query()->active()
            ->whereIn('slug', [
                'bali-signature-temple-culture',
                'lombok-trekking-waterfall',
                'gili-snorkeling-island-hopping',
            ])
            ->with(['prices' => fn ($query) => $query->where('category', $category)])
            ->get()
            ->keyBy('slug');

        return view('tour', [
            'tours' => $tours,
            'total_tours' => $total_tours,
            'total_pages' => $tours->lastPage(),
            'current_page' => $tours->currentPage(),
            'current_filter' => $filter,
            'current_sort' => $sort,
            'customer_category' => $category,
            'featuredTours' => $featuredTours,
        ]);
    }

    // ============================================================
    // SHOW — Single Tour Detail
    // ============================================================
    public function show(string $locale, string $slug)
    {
        $category = $this->activeCategory();
        $locale = $this->activeLocale();
        $tour = Tour::active()
            ->with([
                'prices' => fn ($query) => $query->where('category', $category),
                'itineraries' => fn ($q) => $q->orderBy('day_number')->orderBy('id'),
                'galleries' => fn ($q) => $q->orderBy('sort_order')->orderBy('id')->limit(6),
                'reviews' => fn ($q) => $q->approved()
                    ->with('customer')
                    ->latest()
                    ->limit(5),
            ])
            ->withCount(['reviews' => fn ($q) => $q->approved()])
            ->withAvg(['reviews' => fn ($q) => $q->approved()], 'rating')
            ->where('slug', $slug)
            ->firstOrFail();

        $tour->setAttribute('safe_image_url', $this->safeImageUrl($tour->image_url));

        $itineraries = $tour->itineraries->each(function (TourItinerary $itinerary): void {
            $itinerary->setAttribute('safe_image_url', $this->safeImageUrl($itinerary->image_url));
        });

        $galleries = $tour->galleries
            ->each(function (TourGallery $gallery): void {
                $gallery->setAttribute('safe_image_url', $this->safeImageUrl($gallery->image_url));
            })
            ->filter(fn (TourGallery $gallery): bool => $gallery->safe_image_url !== null)
            ->values();

        $tour->setRelation('galleries', $galleries);

        $related_tours = Tour::active()->with([
            'prices' => fn ($query) => $query->where('category', $category),
            'galleries' => fn ($query) => $query->orderBy('sort_order')->orderBy('id')->limit(1),
        ])
            ->where('destination', $tour->destination)
            ->where('id', '!=', $tour->id)
            ->orderBy('rating', 'desc')
            ->limit(3)
            ->get();

        $related_tours->each(function (Tour $relatedTour): void {
            $relatedTour->setAttribute('safe_image_url', $this->safeImageUrl($relatedTour->image_url));
            $relatedTour->galleries->each(function (TourGallery $gallery): void {
                $gallery->setAttribute('safe_image_url', $this->safeImageUrl($gallery->image_url));
            });
        });

        return view('tour-detail', [
            'tour' => $tour,
            'itineraries' => $itineraries,
            'galleries' => $galleries,
            'reviews' => $tour->reviews,
            'related_tours' => $related_tours,
        ]);
    }

    private function safeImageUrl(?string $url): ?string
    {
        if ($url === null || $url === '' || preg_match('/[\r\n\x00-\x1F]/', $url) === 1) {
            return null;
        }

        if (str_starts_with($url, '/storage/') && ! str_starts_with($url, '//')) {
            return $url;
        }

        $parts = parse_url($url);

        if ($parts === false
            || ! isset($parts['scheme'], $parts['host'])
            || ! in_array(strtolower($parts['scheme']), ['http', 'https'], true)
            || isset($parts['user'])
            || isset($parts['pass'])
            || filter_var($url, FILTER_VALIDATE_URL) === false) {
            return null;
        }

        return $url;
    }

    // ============================================================
    // FILTER — AJAX endpoint untuk filter/search/sort
    // ============================================================
    public function filter(Request $request)
    {
        if (! $request->ajax()) {
            return redirect()->route('tours.index');
        }

        $filter = $request->input('filter', 'all');
        $sort = $request->input('sort', 'newest');
        $search = $request->input('search', '');
        $page = max(1, (int) $request->input('page', 1));
        $per_page = 9;

        $allowed_filters = ['all', 'bali', 'lombok', 'gili'];
        if (! in_array(strtolower($filter), $allowed_filters)) {
            $filter = 'all';
        }

        $category = $this->activeCategory();
        $locale = $this->activeLocale();

        $query = Tour::query()->select('tours.*')->active()
            ->with(['prices' => fn ($query) => $query->where('category', $category)])
            ->withCount(['reviews' => fn ($q) => $q->approved()]);

        if ($filter !== 'all') {
            $query->destination($filter);
        }
        if ($search !== '') {
            $this->applyLocalizedSearch($query, $search, $locale);
        }

        $this->applySort($query, $sort, $category, $locale);

        $total = $query->count();
        $tours = $query->paginate($per_page, ['*'], 'page', $page);

        // Render partial view sebagai HTML
        $html = view('partials.tour-card', ['tours' => $tours])->render();

        return response()->json([
            'html' => $html,
            'total' => $total,
            'current_page' => $tours->currentPage(),
            'last_page' => $tours->lastPage(),
            'has_more' => $tours->hasMorePages(),
        ]);
    }

    private function activeCategory(): string
    {
        return TourPrice::categoryForLocale($this->activeLocale());
    }

    private function activeLocale(): string
    {
        $locale = request()->route('locale');
        abort_unless(is_string($locale) && in_array($locale, ['id', 'en'], true), 404);

        return $locale;
    }

    private function applyLocalizedSearch(Builder $query, string $search, string $locale): void
    {
        $query->where(function (Builder $query) use ($search, $locale): void {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('short_description', 'like', "%{$search}%")
                ->orWhere('destination', 'like', "%{$search}%");

            if ($locale === 'en') {
                $query->orWhere('name_en', 'like', "%{$search}%")
                    ->orWhere('short_description_en', 'like', "%{$search}%");
            }
        });
    }

    private function applySort(Builder $query, string $sort, string $category, string $locale): void
    {
        if ($sort === 'price_asc' || $sort === 'price_desc') {
            $priceColumn = $locale === 'en' ? 'amount_usd' : 'amount';
            $query->leftJoin('tour_prices as active_price', function ($join) use ($category): void {
                $join->on('active_price.tour_id', '=', 'tours.id')->where('active_price.category', '=', $category);
            });
            $query->orderByRaw("CASE WHEN active_price.{$priceColumn} IS NULL THEN 1 ELSE 0 END")
                ->orderBy("active_price.{$priceColumn}", $sort === 'price_asc' ? 'asc' : 'desc')
                ->orderBy('tours.id');

            return;
        }

        $sortMap = [
            'newest' => ['tours.created_at', 'desc'],
            'rating' => ['tours.rating', 'desc'],
        ];
        [$column, $direction] = $sortMap[$sort] ?? $sortMap['newest'];
        $query->orderBy($column, $direction);
    }
}
