<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomerReviewLink;
use App\Models\Tour;
use Illuminate\Http\RedirectResponse;

class CustomerReviewLinkController extends Controller
{
    public function store(Tour $tour): RedirectResponse
    {
        do {
            $token = rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');
            $tokenHash = hash('sha256', $token);
        } while (CustomerReviewLink::query()->where('token_hash', $tokenHash)->exists());

        CustomerReviewLink::query()->create(['tour_id' => $tour->id, 'token_hash' => $tokenHash]);

        return redirect()->route('admin.tours.index')
            ->with('reviewLinkUrl', route('customer-reviews.create', ['token' => $token]))
            ->with('reviewLinkTourName', $tour->name);
    }
}
