<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Tour;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $tourMetrics = DB::table('tours')
            ->selectRaw('COUNT(*) AS total, SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) AS active')
            ->first();
        $reviewMetrics = DB::table('reviews')
            ->selectRaw('COUNT(*) AS total, SUM(CASE WHEN is_approved = 1 THEN 1 ELSE 0 END) AS approved, SUM(CASE WHEN is_approved = 0 THEN 1 ELSE 0 END) AS pending, AVG(CASE WHEN is_approved = 1 THEN rating ELSE NULL END) AS average_approved_rating')
            ->first();

        $locale = app()->getLocale();

        return view('admin.dashboard', [
            'currentDate' => now()->locale($locale)->translatedFormat('l, d F Y'),
            'totalTours' => (int) $tourMetrics->total,
            'activeTours' => (int) $tourMetrics->active,
            'inactiveTours' => (int) $tourMetrics->total - (int) $tourMetrics->active,
            'totalReviews' => (int) $reviewMetrics->total,
            'approvedReviews' => (int) $reviewMetrics->approved,
            'pendingReviews' => (int) $reviewMetrics->pending,
            'newCustomerReviewsCount' => Review::query()->whereNull('admin_seen_at')->count(),
            'averageReviewRating' => $reviewMetrics->average_approved_rating,
            'recentTours' => Tour::query()
                ->select(['id', 'name', 'slug', 'destination', 'is_active', 'created_at'])
                ->latest('created_at')
                ->latest('id')
                ->limit(5)
                ->get(),
            'recentReviews' => Review::query()
                ->select(['id', 'tour_id', 'customer_id', 'rating', 'comment', 'is_approved', 'created_at'])
                ->with(['tour:id,name,slug', 'customer:id,name'])
                ->latest('created_at')
                ->latest('id')
                ->limit(5)
                ->get(),
        ]);
    }
}
