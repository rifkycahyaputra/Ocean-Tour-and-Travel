<?php

use App\Models\Customer;
use App\Models\Review;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

function createDashboardRefinementTour(int $number, bool $active = true, ?string $createdAt = null): Tour
{
    return Tour::create([
        'name' => 'Dashboard Tour '.$number,
        'slug' => 'dashboard-tour-'.$number,
        'destination' => 'bali',
        'short_description' => 'Dashboard test tour '.$number,
        'image_url' => 'https://example.test/dashboard-tour-'.$number.'.jpg',
        'duration' => '1 Day',
        'price' => 120000,
        'includes' => 'Guide',
        'rating' => 4.5,
        'is_active' => $active,
        'created_at' => $createdAt ?? now(),
        'updated_at' => $createdAt ?? now(),
    ]);
}

function createDashboardRefinementReview(Tour $tour, int $number, int $rating, bool $approved, string $createdAt): Review
{
    $customer = Customer::create([
        'name' => 'Dashboard Reviewer '.$number,
        'email' => 'dashboard-reviewer-'.$number.'@example.test',
        'country' => 'Indonesia',
    ]);

    return $tour->reviews()->create([
        'customer_id' => $customer->id,
        'rating' => $rating,
        'comment' => 'Dashboard review comment '.$number,
        'is_approved' => $approved,
        'created_at' => $createdAt,
    ]);
}

it('shows database backed operational metrics and quick action routes', function (): void {
    $admin = User::factory()->create([
        'role' => User::ROLE_ADMIN,
        'created_at' => '2020-01-01 00:00:00',
        'updated_at' => '2020-01-01 00:00:00',
    ]);

    $activeTour = createDashboardRefinementTour(1, true);
    createDashboardRefinementTour(2, false);

    createDashboardRefinementReview($activeTour, 1, 5, true, '2026-11-10 10:00:00');
    createDashboardRefinementReview($activeTour, 2, 4, true, '2026-11-11 10:00:00');
    createDashboardRefinementReview($activeTour, 3, 5, true, '2026-11-12 10:00:00');
    createDashboardRefinementReview($activeTour, 4, 4, true, '2026-11-13 10:00:00');
    createDashboardRefinementReview($activeTour, 5, 1, false, '2026-11-14 10:00:00');
    createDashboardRefinementReview($activeTour, 6, 1, false, '2026-11-15 10:00:00');

    $response = $this->withSession(['detected_country' => 'ID', 'locale' => 'id'])
        ->actingAs($admin)
        ->get(route('admin.dashboard'));

    $response->assertOk()
        ->assertViewHas('totalTours', 2)
        ->assertViewHas('activeTours', 1)
        ->assertViewHas('inactiveTours', 1)
        ->assertViewHas('totalReviews', 6)
        ->assertViewHas('approvedReviews', 4)
        ->assertViewHas('pendingReviews', 2)
        ->assertViewHas('averageReviewRating', 4.5)
        ->assertSee('Ringkasan pengelolaan Ocean Tour.')
        ->assertSee('Tambah tour')
        ->assertSee('Kelola tour')
        ->assertSee('Kelola harga')
        ->assertSee('Kelola itinerary')
        ->assertSee('Kelola galeri')
        ->assertSee('Kelola review')
        ->assertSee(route('admin.tours.create'), false)
        ->assertSee(route('admin.tours.index'), false)
        ->assertSee(route('admin.reviews.index'), false)
        ->assertDontSee('Kelola pengguna')
        ->assertDontSee('Total Booking')
        ->assertDontSee('Revenue')
        ->assertDontSee('Conversion rate');
});

it('limits and orders recent tours and reviews to five with review relations eager loaded', function (): void {
    $admin = User::factory()->create([
        'role' => User::ROLE_ADMIN,
        'created_at' => '2020-01-01 00:00:00',
        'updated_at' => '2020-01-01 00:00:00',
    ]);
    $tour = null;

    for ($number = 1; $number <= 6; $number++) {
        $createdAt = now()->subDays(7 - $number)->format('Y-m-d H:i:s');
        $tour = createDashboardRefinementTour($number, $number % 2 === 0, $createdAt);
        createDashboardRefinementReview($tour, $number, ($number % 5) + 1, $number % 2 === 0, $createdAt);
    }

    DB::enableQueryLog();
    $response = $this->withSession(['detected_country' => 'ID'])
        ->actingAs($admin)
        ->get(route('admin.dashboard'));
    $selectQueries = collect(DB::getQueryLog())
        ->filter(fn (array $query): bool => str_starts_with(strtolower(ltrim($query['query'])), 'select'))
        ->count();
    DB::disableQueryLog();

    $response->assertOk()
        ->assertViewHas('recentTours', function ($tours): bool {
            return $tours->count() === 5
                && $tours->first()->name === 'Dashboard Tour 6'
                && $tours->last()->name === 'Dashboard Tour 2';
        })
        ->assertViewHas('recentReviews', function ($reviews): bool {
            return $reviews->count() === 5
                && $reviews->first()->customer->name === 'Dashboard Reviewer 6'
                && $reviews->first()->relationLoaded('customer')
                && $reviews->first()->relationLoaded('tour');
        })
        ->assertSee(route('admin.tours.edit', $tour), false)
        ->assertSee(route('admin.reviews.show', $tour->reviews()->latest('id')->first()), false);

    expect($selectQueries)->toBeLessThanOrEqual(8);
});

it('shows useful empty states when there are no tours or reviews and localizes dashboard copy', function (): void {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

    $this->withSession(['detected_country' => 'ID', 'locale' => 'id'])
        ->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Belum ada tour. Tambahkan tour pertama untuk memulai.')
        ->assertSee('Belum ada review.')
        ->assertDontSee('Pengguna terbaru');

    $this->withSession(['detected_country' => 'ID', 'locale' => 'en'])
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Ocean Tour management overview.')
        ->assertSee('Quick actions')
        ->assertSee('Recent tours')
        ->assertDontSee('Recent users')
        ->assertSee('Admin');
});
